<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class LocaleSwitcher extends Component
{
    public string $locale = '';

    #[Locked]
    public string $returnTo = '/';

    public function mount(): void
    {
        $this->locale = app()->getLocale();
        $uri = request()->getRequestUri();

        if (str_starts_with($uri, '/') && ! str_starts_with($uri, '//') && ! str_contains($uri, '\\')) {
            $this->returnTo = $uri;
        }
    }

    public function changeLocale(): void
    {
        $this->validate(['locale' => ['required', Rule::in(array_keys(config('app.supported_locales')))]]);

        session()->put('locale', $this->locale);

        $user = Auth::user();

        if ($user instanceof User) {
            $user->forceFill(['locale' => $this->locale])->save();
        }

        app()->setLocale($this->locale);
        $this->redirect($this->returnTo);
    }

    public function render(): View
    {
        return view('livewire.locale-switcher', [
            'locales' => collect(config('app.supported_locales'))->map(
                fn (array $locale, string $key): array => ['id' => $key, 'name' => $locale['label']]
            )->values()->all(),
        ]);
    }
}
