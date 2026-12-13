<?php

namespace App\Livewire\Admin;

use App\Enums\AttributeType;
use App\Livewire\Forms\TaxonomyForm;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Location;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

#[Layout('layouts.panel')]
class Taxonomy extends Component
{
    use Toast, WithPagination;

    public TaxonomyForm $form;

    #[Locked]
    public string $section = 'categories';

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public bool $editing = false;

    public string $search = '';

    public string $parentSearch = '';

    public string $languageTab = 'fa_AF';

    public function boot(): void
    {
        Gate::authorize('manage-taxonomy');
    }

    public function mount(): void
    {
        $this->form->initialize();
    }

    public function switchSection(string $section): void
    {
        abort_unless(in_array($section, ['categories', 'attributes', 'locations'], true), 404);
        $this->section = $section;
        $this->search = '';
        $this->cancel();
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->cancel();
        $this->editing = true;
    }

    public function edit(int $id): void
    {
        $record = match ($this->section) {
            'categories' => Category::query()->findOrFail($id),
            'attributes' => CategoryAttribute::query()->findOrFail($id),
            'locations' => Location::query()->findOrFail($id),
            default => abort(404),
        };
        $this->cancel();
        $this->editingId = $id;
        $this->editing = true;
        $this->form->load($record);
    }

    public function cancel(): void
    {
        $this->editingId = null;
        $this->editing = false;
        $this->parentSearch = '';
        $this->languageTab = 'fa_AF';
        $this->form->initialize();
        $this->resetValidation();
    }

    public function addOption(): void
    {
        abort_unless($this->editing && $this->section === 'attributes', 403);
        if (count($this->form->options) >= 30) {
            throw ValidationException::withMessages(['form.options' => __('taxonomy.option_limit')]);
        }
        $this->form->options[] = [
            'key' => '',
            'name' => array_fill_keys(array_keys(config('app.supported_locales')), ''),
        ];
    }

    public function removeOption(int $index): void
    {
        abort_unless($this->editing && $this->section === 'attributes', 403);
        unset($this->form->options[$index]);
        $this->form->options = array_values($this->form->options);
    }

    public function save(): void
    {
        abort_unless($this->editing, 403);
        $this->form->persist($this->section, $this->editingId);
        $this->cancel();
        $this->resetPage();
        $this->success(__('taxonomy.saved'));
    }

    public function render(): View
    {
        $query = match ($this->section) {
            'categories' => Category::query()->with('parent'),
            'attributes' => CategoryAttribute::query()->with('category'),
            'locations' => Location::query()->with('parent'),
            default => abort(404),
        };
        $term = mb_substr(trim($this->search), 0, 100);
        if ($term !== '') {
            $column = $this->section === 'attributes' ? 'key' : 'slug';
            $query->where(function ($builder) use ($term, $column) {
                $builder->where($column, 'like', '%'.$term.'%');
                foreach (array_keys(config('app.supported_locales')) as $locale) {
                    $builder->orWhere('name->'.$locale, 'like', '%'.$term.'%');
                }
            });
        }

        $parents = [];
        if ($this->editing && $this->editingId === null) {
            $parentQuery = $this->section === 'locations' ? Location::query() : Category::query();
            $parentQuery->where('is_active', true);
            if ($this->section !== 'attributes') {
                $parentQuery->where('depth', '<', $this->section === 'locations' ? Location::MAX_DEPTH : Category::MAX_DEPTH);
            }
            $term = mb_substr(trim($this->parentSearch), 0, 100);
            if ($term !== '') {
                $parentQuery->where(function ($builder) use ($term) {
                    $builder->where('slug', 'like', '%'.$term.'%');
                    foreach (array_keys(config('app.supported_locales')) as $locale) {
                        $builder->orWhere('name->'.$locale, 'like', '%'.$term.'%');
                    }
                });
            }
            $parents = $parentQuery->orderBy('slug')->limit(50)->get()
                ->map(fn ($parent): array => ['id' => (string) $parent->id, 'name' => $parent->name.' ('.$parent->slug.')'])
                ->all();
        }

        return view('livewire.admin.taxonomy', [
            'records' => $query->orderBy('id')->paginate(15),
            'parents' => $parents,
            'types' => array_map(fn (AttributeType $type): array => ['id' => $type->value, 'name' => __('taxonomy.type_'.$type->value)], AttributeType::cases()),
        ]);
    }
}
