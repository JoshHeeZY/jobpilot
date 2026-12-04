<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('My CV')]
class MyCv extends Component
{
    public string $cvText = '';

    public bool $saved = false;

    public function mount(): void
    {
        $this->cvText = (string) auth()->user()->cv_text;
    }

    public function save(): void
    {
        $this->validate(['cvText' => ['nullable', 'string', 'max:30000']]);

        auth()->user()->update(['cv_text' => trim($this->cvText) ?: null]);

        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.my-cv');
    }
}
