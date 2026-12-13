<div class="mx-auto max-w-6xl space-y-5">
    <x-header :title="__('taxonomy.admin')" :subtitle="__('taxonomy.subtitle')" use-h1 class="!mb-4" />

    <nav aria-label="{{ __('taxonomy.sections') }}" class="grid grid-cols-1 gap-2 sm:grid-cols-3">
        @foreach (['categories' => 'o-rectangle-stack', 'attributes' => 'o-adjustments-horizontal', 'locations' => 'o-map-pin'] as $item => $icon)
            <x-button :label="__('taxonomy.'.$item)" :icon="$icon"
                wire:click="switchSection('{{ $item }}')" :aria-pressed="$section === $item ? 'true' : 'false'"
                :class="$section === $item ? 'btn-primary min-h-11 rounded-xl' : 'btn-outline min-h-11 rounded-xl'" />
        @endforeach
    </nav>

    @if ($editing)
        <x-card id="taxonomy-editor" class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-7" wire:key="taxonomy-editor-{{ $section }}-{{ $editingId ?? 'new' }}">
            <h2 class="mb-5 text-xl font-bold">{{ $editingId === null ? __('taxonomy.create') : __('taxonomy.edit') }}</h2>
            <x-form wire:submit="save" no-separator>
                <x-errors :title="__('taxonomy.validation_error')" role="alert" />
                <x-input :label="__('taxonomy.slug')" :aria-label="__('taxonomy.slug')" :hint="__('taxonomy.slug_hint')" wire:model="form.slug" dir="ltr" :readonly="$editingId !== null" required />

                @if ($editingId === null)
                    <x-input :label="__('taxonomy.parent_search')" :hint="__('taxonomy.parent_search_hint')" wire:model.live.debounce.300ms="parentSearch" icon="o-magnifying-glass" />
                    <x-select :label="$section === 'attributes' ? __('taxonomy.category') : __('taxonomy.parent')"
                        :options="$parents" wire:model="form.parentId"
                        :placeholder="$section === 'attributes' ? __('taxonomy.choose_category') : __('taxonomy.root')"
                        :required="$section === 'attributes'" />
                @else
                    <p class="text-sm text-base-content/75">{{ __('taxonomy.immutable_hint') }}</p>
                @endif

                <fieldset class="rounded-xl border border-base-300 p-4">
                    <legend class="px-2 font-semibold">{{ __('taxonomy.translations') }}</legend>
                    <div class="grid gap-4 lg:grid-cols-3">
                        @foreach (config('app.supported_locales') as $locale => $language)
                            <x-input :label="$language['label']" :aria-label="__('taxonomy.name').' — '.$language['label']"
                                wire:model="form.name.{{ $locale }}" :dir="$language['direction']" required />
                        @endforeach
                    </div>
                </fieldset>

                @if ($section === 'attributes')
                    <x-select :label="__('taxonomy.type')" :options="$types" wire:model.live="form.type" :disabled="$editingId !== null" />
                    <x-checkbox :label="__('taxonomy.required')" wire:model="form.isRequired" />
                    @if ($form->type === 'select')
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="font-bold">{{ __('taxonomy.options') }}</h3>
                                <x-button :label="__('taxonomy.add_option')" icon="o-plus" wire:click="addOption" class="btn-outline min-h-11" />
                            </div>
                            @foreach ($form->options as $index => $option)
                                <div wire:key="option-{{ $index }}" class="space-y-3 rounded-xl border border-base-300 p-4">
                                    <x-input :label="__('taxonomy.option_key')" wire:model="form.options.{{ $index }}.key" dir="ltr" required />
                                    <div class="grid gap-3 lg:grid-cols-3">
                                        @foreach (config('app.supported_locales') as $locale => $language)
                                            <x-input :label="$language['label']" wire:model="form.options.{{ $index }}.name.{{ $locale }}" :dir="$language['direction']" required />
                                        @endforeach
                                    </div>
                                    <x-button :label="__('taxonomy.remove_option')" wire:click="removeOption({{ $index }})" class="btn-ghost min-h-11 text-error" />
                                </div>
                            @endforeach
                            @error('form.options')
                                <p class="text-sm text-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                @endif

                <x-checkbox :label="__('taxonomy.active')" :hint="__('taxonomy.active_hint')" wire:model="form.isActive" />
                <x-slot:actions>
                    <x-button :label="__('taxonomy.cancel')" wire:click="cancel" class="btn-ghost min-h-11" />
                    <x-button type="submit" :label="__('account.save')" spinner="save" class="btn-primary min-h-11 rounded-xl" />
                </x-slot:actions>
            </x-form>
        </x-card>
    @endif

    <x-card id="taxonomy-records" class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-7">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-bold">{{ __('taxonomy.'.$section) }}</h2>
            <x-button :label="__('taxonomy.create')" icon="o-plus" wire:click="create" class="btn-primary min-h-11 rounded-xl" />
        </div>
        <x-input :label="__('taxonomy.search')" wire:model.live.debounce.300ms="search" icon="o-magnifying-glass" />

        <div class="mt-4 space-y-3" wire:loading.class="opacity-60" wire:target="search,switchSection">
            @forelse ($records as $record)
                <div wire:key="taxonomy-{{ $section }}-{{ $record->id }}" class="flex min-w-0 flex-col gap-3 rounded-xl border border-base-300 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="break-words font-bold">{{ $record->name }}</h3>
                            <x-badge :value="$record->is_active ? __('taxonomy.active') : __('taxonomy.inactive')" :class="$record->is_active ? 'badge-success badge-soft' : 'badge-ghost'" />
                            @if ($record->is_active && ! $record->isAvailable())
                                <x-badge :value="__('taxonomy.blocked')" class="badge-warning badge-soft h-auto whitespace-normal" />
                            @endif
                        </div>
                        <p class="break-all text-sm text-base-content/75"><bdi>{{ $section === 'attributes' ? $record->key : $record->slug }}</bdi></p>
                        @if ($section === 'attributes')
                            <p class="break-words text-sm">{{ $record->category?->name }} · {{ __('taxonomy.type_'.$record->type->value) }}</p>
                        @else
                            <p class="break-words text-sm">{{ $section === 'locations' ? __('taxonomy.location_level_'.$record->depth) : __('taxonomy.level', ['level' => $record->depth + 1]) }} · {{ $record->parent?->name ?? __('taxonomy.root') }}</p>
                        @endif
                    </div>
                    <x-button :label="__('taxonomy.edit')" icon="o-pencil-square" wire:click="edit({{ $record->id }})" class="btn-outline min-h-11 shrink-0 rounded-xl" />
                </div>
            @empty
                <div class="rounded-xl bg-base-200 p-6 text-center">
                    <x-icon name="o-rectangle-stack" class="mx-auto mb-2 size-8 text-primary" aria-hidden="true" />
                    <p>{{ __('taxonomy.empty') }}</p>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $records->links() }}</div>
    </x-card>
</div>
