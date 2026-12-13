<?php

namespace App\Livewire\Forms;

use App\Enums\AttributeType;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Location;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Form;

class TaxonomyForm extends Form
{
    public array $name = [];

    public string $slug = '';

    public string $parentId = '';

    public string $type = 'text';

    public array $options = [];

    public bool $isActive = true;

    public bool $isRequired = false;

    public function initialize(): void
    {
        $this->reset();
        $this->name = array_fill_keys(array_keys(config('app.supported_locales')), '');
    }

    public function load(Category|CategoryAttribute|Location $record): void
    {
        $this->initialize();
        $this->name = array_replace($this->name, $record->getTranslations('name'));
        $this->isActive = $record->is_active;

        if ($record instanceof CategoryAttribute) {
            $this->slug = $record->key;
            $this->parentId = (string) $record->category_id;
            $this->type = $record->type->value;
            $this->options = $record->options ?? [];
            $this->isRequired = $record->is_required;
        } else {
            $this->slug = $record->slug;
            $this->parentId = (string) ($record->parent_id ?? '');
        }
    }

    public function persist(string $section, ?int $id): void
    {
        Gate::authorize('manage-taxonomy');
        $record = $id === null ? null : match ($section) {
            'categories' => Category::query()->findOrFail($id),
            'locations' => Location::query()->findOrFail($id),
            'attributes' => CategoryAttribute::query()->findOrFail($id),
            default => abort(404),
        };
        // Identifiers, parents and attribute types are immutable once created.
        if ($record !== null) {
            if ($record instanceof CategoryAttribute) {
                $this->slug = $record->key;
                $this->parentId = (string) $record->category_id;
                $this->type = $record->type->value;
            } else {
                $this->slug = $record->slug;
                $this->parentId = (string) ($record->parent_id ?? '');
            }
        }

        $locales = implode(',', array_keys(config('app.supported_locales')));
        $table = match ($section) {
            'categories' => 'categories',
            'locations' => 'locations',
            'attributes' => 'category_attributes',
            default => abort(404),
        };
        $unique = Rule::unique($table, $section === 'attributes' ? 'key' : 'slug')->ignore($id);
        if ($section === 'attributes') {
            $unique->where('category_id', $this->parentId);
        }

        $rules = [
            'name' => ['required', 'array:'.$locales, 'required_array_keys:'.$locales],
            'name.*' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $unique],
            'isActive' => ['boolean'],
            'parentId' => $section === 'attributes'
                ? ['required', 'integer', Rule::exists('categories', 'id')]
                : ['nullable', 'integer', Rule::exists($table, 'id')],
        ];

        if ($section === 'attributes') {
            $rules['type'] = ['required', Rule::enum(AttributeType::class)];
            $rules['isRequired'] = ['boolean'];
            if ($this->type === AttributeType::Select->value) {
                $rules += [
                    'options' => ['required', 'array', 'list', 'min:2', 'max:30'],
                    'options.*' => ['required', 'array:key,name', 'required_array_keys:key,name'],
                    'options.*.key' => ['required', 'string', 'max:60', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'distinct:strict'],
                    'options.*.name' => ['required', 'array:'.$locales, 'required_array_keys:'.$locales],
                    'options.*.name.*' => ['required', 'string', 'max:120'],
                ];
            }
        }
        $this->validate($rules);

        try {
            DB::transaction(function () use ($section, $record): void {
                // Listing submission locks its category before reading attribute definitions.
                // Match that order when changing the attribute catalog.
                if ($section === 'attributes') {
                    Category::query()->lockForUpdate()->findOrFail((int) $this->parentId);
                }

                $target = $record === null ? match ($section) {
                    'categories' => new Category,
                    'locations' => new Location,
                    'attributes' => new CategoryAttribute,
                } : match ($section) {
                    'categories' => Category::query()->lockForUpdate()->findOrFail($record->id),
                    'locations' => Location::query()->lockForUpdate()->findOrFail($record->id),
                    'attributes' => CategoryAttribute::query()->lockForUpdate()->findOrFail($record->id),
                };
                $before = $target->getRawOriginal();
                if ($record === null) {
                    if ($target instanceof CategoryAttribute) {
                        $category = Category::query()->findOrFail((int) $this->parentId);
                        if (! $category->isAvailable()) {
                            throw ValidationException::withMessages(['form.parentId' => __('taxonomy.invalid_parent')]);
                        }
                        $target->fill([
                            'category_id' => $category->id,
                            'key' => $this->slug,
                            'type' => $this->type,
                        ]);
                    } else {
                        $depth = 0;
                        if ($this->parentId !== '') {
                            $parent = $target->newQuery()->findOrFail((int) $this->parentId);
                            if (! $parent->isAvailable() || $parent->depth >= $target::MAX_DEPTH) {
                                throw ValidationException::withMessages(['form.parentId' => __('taxonomy.invalid_parent')]);
                            }
                            $depth = $parent->depth + 1;
                        }
                        $target->fill([
                            'slug' => $this->slug,
                            'parent_id' => $this->parentId === '' ? null : (int) $this->parentId,
                            'depth' => $depth,
                        ]);
                    }
                }
                $target->setTranslations('name', $this->name);
                $target->is_active = $this->isActive;
                if ($target instanceof CategoryAttribute) {
                    if ($target->exists && $target->type === AttributeType::Select
                        && $target->listingValues()->whereNotIn('value', array_column($this->options, 'key'))->lockForUpdate()->first() !== null) {
                        throw ValidationException::withMessages(['form.options' => __('listing.referenced_option')]);
                    }
                    $target->is_required = $this->isRequired;
                    $target->options = $this->type === AttributeType::Select->value ? $this->options : null;
                }
                $target->save();

                activity('taxonomy')
                    ->performedOn($target)
                    ->event($record === null ? 'created' : 'updated')
                    ->withProperties(['before' => $before, 'after' => $target->getAttributes()])
                    ->log('taxonomy.'.($record === null ? 'created' : 'updated'));
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['form.slug' => __('validation.unique', ['attribute' => __('taxonomy.slug')])]);
        }
    }
}
