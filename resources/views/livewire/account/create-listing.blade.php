<div class="mx-auto max-w-3xl space-y-5">
    <x-header :title="__('listing.create')" :subtitle="__('listing.subtitle')" use-h1 class="!mb-4" />

    @if ($submittedId !== null)
        <x-card id="listing-submitted" class="account-surface border border-base-300 !rounded-[1.5rem] !p-6 sm:!p-10">
            <div class="space-y-4 text-center" role="status">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-success/10 text-success">
                    <x-icon name="o-check-circle" class="size-10" aria-hidden="true" />
                </span>
                <h2 class="text-xl font-bold">{{ __('listing.submitted') }}</h2>
                <x-badge :value="__('listing.pending')" class="badge-warning badge-soft h-auto whitespace-normal py-1" />
                <p class="text-base-content/80">{{ __('listing.submitted_hint') }}</p>
                <p class="text-sm">{{ __('listing.reference', ['id' => $submittedId]) }}</p>
                <div class="flex flex-wrap justify-center gap-2">
                    @if ($canManageSubmitted)
                        <x-button :label="__('listing.manage_images')" :link="route('listings.images', $submittedId)" icon="o-photo" class="btn-primary min-h-11 rounded-xl" />
                    @endif
                    <x-button :label="__('account.dashboard')" :link="route('dashboard')" class="btn-primary min-h-11 rounded-xl" />
                    <x-button :label="__('listing.create_another')" :link="route('listings.create')" class="btn-outline min-h-11 rounded-xl" no-wire-navigate />
                </div>
            </div>
        </x-card>
    @else
        <x-card id="listing-editor" class="account-surface border border-base-300 !rounded-[1.5rem] !p-4 sm:!p-8">
            <ol class="steps mb-6 w-full text-xs sm:text-sm" aria-label="{{ __('listing.progress') }}">
                @foreach (['selection', 'details', 'images', 'preview'] as $index => $section)
                    <li @class(['step', 'step-primary' => $step >= $index + 1])
                        @if ($step === $index + 1) aria-current="step" @endif>
                        {{ __('listing.step_'.$section) }}
                    </li>
                @endforeach
            </ol>

            <x-form wire:submit="{{ $step === 4 ? 'submit' : 'next' }}" no-separator>
                <x-errors :title="__('listing.validation_error')" role="alert" />

                @if ($step === 1)
                    <div class="space-y-4" wire:key="listing-step-selection">
                        <h2 class="text-xl font-bold">{{ __('listing.step_selection') }}</h2>
                        @if (empty($categories) || empty($provinces))
                            <x-alert icon="o-information-circle" class="alert-info" :title="__('listing.catalog_notice')" />
                        @endif
                        <x-input :label="__('listing.category_search')" :aria-label="__('listing.category_search')" wire:model.live.debounce.300ms="categorySearch" maxlength="80" icon="o-magnifying-glass" />
                        <x-select :label="__('listing.category')" :aria-label="__('listing.category')" :options="$categories" wire:model.live="form.category_id" :placeholder="__('listing.choose')" />
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-select :label="__('listing.province')" :aria-label="__('listing.province')" :options="$provinces" wire:model.live="form.province_id" :placeholder="__('listing.choose')" />
                            <div wire:key="listing-city-{{ $form->province_id }}">
                                <x-select :label="__('listing.city')" :aria-label="__('listing.city')" :options="$cities" wire:model.live="form.city_id" :placeholder="__('listing.choose')" :disabled="$province === null" />
                            </div>
                        </div>
                        <div wire:key="listing-area-{{ $form->city_id }}">
                            <x-select :label="__('listing.area')" :aria-label="__('listing.area')" :options="$areas" wire:model="form.area_id" :placeholder="__('listing.optional')" :disabled="$city === null || empty($areas)" />
                        </div>
                    </div>
                @elseif ($step === 2)
                    <div class="space-y-5" wire:key="listing-step-details">
                        <h2 class="text-xl font-bold">{{ __('listing.step_details') }}</h2>
                        <x-input :label="__('listing.title')" :aria-label="__('listing.title')" wire:model="form.title" maxlength="160" />
                        <x-textarea :label="__('listing.description')" :aria-label="__('listing.description')" wire:model="form.description" rows="5" maxlength="5000" />
                        <div class="space-y-4 rounded-2xl border border-base-300 p-4">
                            <h3 class="font-bold">{{ __('listing.price') }}</h3>
                            <x-select :label="__('listing.price_type')" :aria-label="__('listing.price_type')" :options="[
                                ['id' => 'fixed', 'name' => __('listing.fixed')],
                                ['id' => 'negotiable', 'name' => __('listing.negotiable')],
                            ]" wire:model.live="form.price_type" />
                            <div class="grid gap-3 sm:grid-cols-2">
                                <x-input :label="__('listing.price')" :aria-label="__('listing.price')" wire:model="form.price" dir="ltr" inputmode="decimal" maxlength="15" :hint="__('listing.price_hint')" />
                                <x-select :label="__('listing.currency')" :aria-label="__('listing.currency')" :options="$currencies" wire:model="form.currency" :placeholder="__('listing.choose')" />
                            </div>
                        </div>
                        @if ($definitions->isNotEmpty())
                            <div class="space-y-4 rounded-2xl border border-base-300 p-4">
                                <h3 class="font-bold">{{ __('listing.attributes') }}</h3>
                                @foreach ($definitions as $definition)
                                    <div wire:key="listing-attribute-{{ $definition->id }}">
                                        @php($fieldLabel = $definition->name.($definition->is_required ? ' *' : ''))
                                        @if ($definition->type === \App\Enums\AttributeType::Select)
                                            <x-select :label="$fieldLabel" :aria-label="$definition->name" :options="collect($definition->options ?? [])->map(fn ($option) => [
                                                'id' => $option['key'],
                                                'name' => $option['name'][app()->getLocale()] ?? $option['name']['en'] ?? $option['key'],
                                            ])->all()" wire:model="form.attribute_values.{{ $definition->id }}" :placeholder="__('listing.choose')" />
                                        @else
                                            <x-input :label="$fieldLabel" :aria-label="$definition->name" wire:model="form.attribute_values.{{ $definition->id }}" :inputmode="$definition->type === \App\Enums\AttributeType::Number ? 'decimal' : 'text'" maxlength="500" />
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <div class="space-y-4 rounded-2xl border border-base-300 p-4">
                            <h3 class="font-bold">{{ __('listing.contact') }}</h3>
                            <p class="text-sm text-base-content/75">{{ __('listing.contact_hint') }}</p>
                            <x-input :label="__('listing.phone')" :aria-label="__('listing.phone')" wire:model="form.contact_phone" dir="ltr" inputmode="tel" placeholder="+93700123456" maxlength="16" />
                            <x-checkbox :label="__('listing.show_phone')" wire:model="form.show_phone" />
                            <x-input :label="__('listing.contact_url')" :aria-label="__('listing.contact_url')" wire:model="form.contact_url" dir="ltr" inputmode="url" placeholder="https://t.me/username" maxlength="2048" />
                            <x-checkbox :label="__('listing.show_contact_url')" wire:model="form.show_contact_url" />
                        </div>
                    </div>
                @elseif ($step === 3)
                    <div class="space-y-4" wire:key="listing-step-images">
                        <h2 class="text-xl font-bold">{{ __('listing.step_images') }}</h2>
                        <p class="text-sm leading-relaxed text-base-content/75">{{ __('listing.images_hint', ['count' => \App\Actions\Listings\ListingImages::maxCount(), 'size' => \App\Actions\Listings\ListingImages::maxKilobytes()]) }}</p>
                        <x-file :label="__('listing.choose_images')" :aria-label="__('listing.choose_images')" wire:model="uploads" accept="image/jpeg,image/png,image/webp" multiple wire:loading.attr="disabled" wire:target="uploads,addImages,next,back" />
                        <x-button :label="__('listing.add_images')" icon="o-plus" wire:click="addImages" spinner="uploads,addImages,next,back" class="btn-outline min-h-11 rounded-xl" />
                        @error('images') <p class="text-sm text-error" role="alert">{{ $message }}</p> @enderror
                        @include('livewire.account.partials.staged-images', ['editableImages' => true])
                    </div>
                @else
                    <div class="space-y-5" wire:key="listing-step-preview">
                        <h2 class="text-xl font-bold">{{ __('listing.step_preview') }}</h2>
                        <div class="space-y-4 rounded-2xl border border-base-300 bg-base-200 p-4 sm:p-6">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge :value="$category?->name ?? __('listing.choose')" class="badge-primary badge-soft h-auto whitespace-normal py-1" />
                                <span class="text-sm text-base-content/75">{{ $province?->name }} / {{ $city?->name }} @if($area) / {{ $area->name }} @endif</span>
                            </div>
                            <h3 class="break-words text-xl font-extrabold">{{ $form->title }}</h3>
                            <p class="whitespace-pre-wrap break-words leading-loose">{{ $form->description }}</p>
                            <p class="font-bold text-primary">
                                @if (filled($form->price))
                                    <bdi>{{ $form->price }} {{ $form->currency }}</bdi>
                                @endif
                                <span class="text-sm">{{ __('listing.'.$form->price_type) }}</span>
                            </p>
                            @foreach ($definitions as $definition)
                                @if (is_string($form->attribute_values[$definition->id] ?? null) && filled($form->attribute_values[$definition->id]))
                                    @php($value = $form->attribute_values[$definition->id])
                                    @if ($definition->type === \App\Enums\AttributeType::Select)
                                        @php($option = collect($definition->options ?? [])->firstWhere('key', $value))
                                        @php($value = $option['name'][app()->getLocale()] ?? $option['name']['en'] ?? $value)
                                    @endif
                                    <p class="break-words text-sm">{{ $definition->name }}: {{ $value }}</p>
                                @endif
                            @endforeach
                            <div class="space-y-2 border-t border-base-300 pt-3">
                                <h4 class="font-bold">{{ __('listing.contact') }}</h4>
                                @if ($form->show_phone)
                                    <p class="break-all text-sm"><bdi>{{ $form->contact_phone }}</bdi></p>
                                @endif
                                @if ($form->show_contact_url)
                                    <p class="break-all text-sm"><bdi>{{ $form->contact_url }}</bdi></p>
                                @endif
                            </div>
                        </div>
                        @include('livewire.account.partials.staged-images', ['editableImages' => false])
                        <x-alert icon="o-information-circle" class="alert-info" :title="__('listing.review_notice')" />
                    </div>
                @endif

                <x-slot:actions>
                    <div class="flex w-full flex-wrap justify-between gap-2">
                        @if ($step > 1)
                            <x-button :label="__('listing.back')" wire:click="back" class="btn-outline min-h-11 rounded-xl" wire:loading.attr="disabled" wire:target="uploads,addImages,next,back" />
                        @else
                            <x-button :label="__('taxonomy.cancel')" :link="route('dashboard')" class="btn-ghost min-h-11 rounded-xl" />
                        @endif
                        <x-button type="submit" :label="$step === 4 ? __('listing.submit') : __('listing.next')" :spinner="$step === 4 ? 'submit' : ($step === 3 ? 'uploads,addImages,next,back' : 'next')" class="btn-primary min-h-11 rounded-xl" />
                    </div>
                </x-slot:actions>
            </x-form>
        </x-card>
    @endif
</div>
