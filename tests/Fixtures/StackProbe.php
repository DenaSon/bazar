<?php

namespace Tests\Fixtures;

use Livewire\Component;

class StackProbe extends Component
{
    public int $count = 0;

    public function increment(): void
    {
        $this->count++;
    }

    public function render(): string
    {
        return <<<'BLADE'
            <div>
                <span>{{ $count }}</span>
                <x-button label="Increment" wire:click="increment" class="btn-primary" />
                <div x-data="{ visible: true }" x-show="visible">Alpine fixture</div>
            </div>
            BLADE;
    }
}
