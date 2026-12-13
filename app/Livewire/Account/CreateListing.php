<?php

namespace App\Livewire\Account;

use App\Actions\Listings\ListingImages;
use App\Actions\Listings\SubmitListing;
use App\Livewire\Forms\ListingForm;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Location;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.panel')]
class CreateListing extends Component
{
    use WithFileUploads;

    public ListingForm $form;

    public array $uploads = [];

    #[Locked]
    public array $images = [];

    #[Locked]
    public int $step = 1;

    #[Locked]
    public string $submissionKey = '';

    #[Locked]
    public ?int $submittedId = null;

    #[Locked]
    public int $actorId;

    public string $categorySearch = '';

    public function boot(): void
    {
        Gate::authorize('create', Listing::class);
    }

    public function mount(): void
    {
        $this->actorId = $this->actor()->id;
        $this->submissionKey = (string) Str::uuid();
    }

    public function updated(string $property): void
    {
        if ($property === 'form.category_id') {
            $this->form->attribute_values = [];
        }

        if ($property === 'form.province_id') {
            $this->form->city_id = '';
            $this->form->area_id = '';
        }

        if ($property === 'form.city_id') {
            $this->form->area_id = '';
        }
    }

    public function next(): void
    {
        $this->authorizeActor();
        abort_unless($this->submittedId === null && $this->step < 4, 403);

        $submission = app(SubmitListing::class);
        try {
            $selection = $submission->selection($this->form->all());
        } catch (ValidationException $exception) {
            $this->step = 1;

            throw $exception;
        }

        if ($this->step >= 2) {
            $submission->details($this->form->all(), $selection['category']);
        }

        if ($this->step === 3) {
            $this->addImages();
            app(ListingImages::class)->validateFiles($this->images);
        }

        $this->resetValidation();
        $this->step++;
    }

    public function addImages(): void
    {
        $this->authorizeActor();
        abort_unless($this->step === 3 && $this->submittedId === null, 403);
        app(ListingImages::class)->validateFiles($this->uploads, count($this->images));
        $this->images = array_values([...$this->images, ...$this->uploads]);
        $this->uploads = [];
        $this->resetValidation('images');
    }

    public function removeImage(int $index): void
    {
        $this->authorizeActor();
        abort_unless($this->step === 3 && $this->submittedId === null && isset($this->images[$index]), 403);
        array_splice($this->images, $index, 1);
        $this->resetValidation('images');
    }

    public function moveImage(int $index, int $direction): void
    {
        $this->authorizeActor();
        abort_unless($this->step === 3 && $this->submittedId === null && in_array($direction, [-1, 1], true) && isset($this->images[$index]), 403);
        $target = $index + $direction;
        if (isset($this->images[$target])) {
            [$this->images[$index], $this->images[$target]] = [$this->images[$target], $this->images[$index]];
        }
    }

    public function back(): void
    {
        $this->authorizeActor();
        abort_unless($this->submittedId === null && $this->step > 1, 403);

        $this->resetValidation();
        $this->step--;
    }

    public function submit(): void
    {
        $actor = $this->authorizeActor();
        abort_unless($this->step === 4, 403);

        if ($this->submittedId !== null) {
            return;
        }

        $key = 'listing-submit:'.$actor->id;
        if (RateLimiter::tooManyAttempts($key, 10)) {
            throw ValidationException::withMessages(['form.title' => __('listing.throttled')]);
        }
        RateLimiter::hit($key, 60);

        try {
            $listing = app(SubmitListing::class)->execute($actor, $this->form->all(), $this->submissionKey, $this->images);
        } catch (ValidationException $exception) {
            $this->step = array_key_exists('images', $exception->errors()) ? 3 : 2;
            foreach (['category_id', 'province_id', 'city_id', 'area_id'] as $field) {
                if (array_key_exists('form.'.$field, $exception->errors())) {
                    $this->step = 1;
                    break;
                }
            }

            throw $exception;
        }

        $this->submittedId = $listing->id;
        $this->form->reset();
        $this->images = [];
        $this->uploads = [];
        $this->resetValidation();
    }

    public function render(): View
    {
        $actor = $this->authorizeActor();
        $submitted = $this->submittedId === null ? null : Listing::query()->ownedBy($actor)->find($this->submittedId);

        $category = $this->selectedCategory();
        $province = $this->selectedLocation($this->form->province_id, 0, null);
        $city = $province === null ? null : $this->selectedLocation($this->form->city_id, 1, $province->id);
        $area = $city === null ? null : $this->selectedLocation($this->form->area_id, 2, $city->id);

        return view('livewire.account.create-listing', [
            'canManageSubmitted' => $submitted !== null && Gate::forUser($actor)->allows('view', $submitted) && Gate::forUser($actor)->allows('update', $submitted),
            'categories' => $this->step === 1 ? $this->categoryOptions($category) : [],
            'provinces' => $this->step === 1 ? $this->locationOptions(0, null) : [],
            'cities' => $this->step === 1 && $province !== null ? $this->locationOptions(1, $province->id) : [],
            'areas' => $this->step === 1 && $city !== null ? $this->locationOptions(2, $city->id) : [],
            'category' => $category,
            'province' => $province,
            'city' => $city,
            'area' => $area,
            'definitions' => $this->step > 1 && $category !== null ? app(SubmitListing::class)->attributes($category) : collect(),
            'currencies' => array_map(fn (string $code): array => ['id' => $code, 'name' => $code], config('listings.currencies', [])),
        ]);
    }

    private function actor(): User
    {
        $actor = Auth::user();
        abort_unless($actor instanceof User, 403);

        return $actor;
    }

    private function authorizeActor(): User
    {
        $actor = $this->actor();
        abort_unless($actor->id === $this->actorId, 403);
        Gate::forUser($actor)->authorize('create', Listing::class);

        return $actor;
    }

    private function validId(string $id): bool
    {
        return $id !== '' && strlen($id) <= 18 && ctype_digit($id) && (int) $id > 0;
    }

    private function selectedCategory(): ?Category
    {
        if (! $this->validId($this->form->category_id)) {
            return null;
        }
        $category = Category::query()->find((int) $this->form->category_id);

        return $category !== null && $category->isAvailable() ? $category : null;
    }

    private function selectedLocation(string $id, int $depth, ?int $parentId): ?Location
    {
        if (! $this->validId($id)) {
            return null;
        }

        $location = Location::query()->where('depth', $depth)->where('parent_id', $parentId)->find((int) $id);

        return $location !== null && $location->isAvailable() ? $location : null;
    }

    /** @return list<array{id: string, name: string}> */
    private function categoryOptions(?Category $selected): array
    {
        $query = Category::query()->where('is_active', true);
        $term = mb_substr(trim($this->categorySearch), 0, 80);
        if ($term !== '') {
            $query->where(function ($builder) use ($term): void {
                $builder->where('slug', 'like', '%'.$term.'%');
                foreach (array_keys(config('app.supported_locales')) as $locale) {
                    $builder->orWhere('name->'.$locale, 'like', '%'.$term.'%');
                }
            });
        }

        $options = $query->orderBy('slug')->limit(100)->get()->filter(fn (Category $record): bool => $record->isAvailable());
        if ($selected !== null && ! $options->contains('id', $selected->id)) {
            $options->prepend($selected);
        }

        return $options->map(fn (Category $record): array => [
            'id' => (string) $record->id,
            'name' => $record->name.' ('.$record->slug.')',
        ])->values()->all();
    }

    /** @return list<array{id: string, name: string}> */
    private function locationOptions(int $depth, ?int $parentId): array
    {
        return Location::query()->where('depth', $depth)->where('parent_id', $parentId)
            ->where('is_active', true)->orderBy('slug')->limit(500)->get()
            ->map(fn (Location $record): array => ['id' => (string) $record->id, 'name' => $record->name])
            ->values()->all();
    }
}
