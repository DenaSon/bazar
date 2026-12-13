@extends('layouts.app')

@section('content')
    <main class="mx-auto flex min-h-screen max-w-3xl flex-col items-start justify-center gap-4 px-6 py-12">
        <h1 class="text-4xl font-bold">{{ __('ui.home_title') }}</h1>
        <p class="text-lg text-base-content/70">{{ __('ui.home_description') }}</p>
    </main>
@endsection
