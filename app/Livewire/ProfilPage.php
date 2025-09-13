<?php

namespace App\Livewire;

use App\Models\Profile;
use Livewire\Component;

class ProfilPage extends Component
{
    public ?Profile $profile = null;

    public function mount(): void
    {
        $this->profile = Profile::first();
    }

    public function render()
    {
        return view('livewire.profil-page')
            ->layout('layouts.app'); // Connect to app.blade.php
    }
}
