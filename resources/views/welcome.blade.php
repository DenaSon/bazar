@extends('layouts.app')

@section('content')
    <section class="mx-auto flex min-h-[50vh] max-w-3xl flex-col justify-center">
        <x-card class="border border-base-300">
            <x-header :title="__('ui.home_title')" use-h1 size="text-3xl sm:text-4xl" class="!mb-4" />
            <p class="text-lg text-base-content">{{ __('ui.home_description') }}</p>
        </x-card>
    </section>
@endsection
