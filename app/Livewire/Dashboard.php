<?php

namespace App\Livewire;

use Livewire\Component;

class Dashboard extends Component
{

    public function mount(): void
    {
        $user = auth()->user();

        $user->assignRole('Admin');
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
