<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    public ?string $email = null;
    public ?string $password = null;
    public ?string $password_confirmation = null;
    public ?string $name = null;
    public ?User $user = null;

    public function mount(): void
    {
        $this->email = 'asd@asd.com';
        $this->password = 'asd123asd';
        $this->password_confirmation = 'asd123asd';

        $this->name = 'asd';
    }
    public function register(): void
    {
        $this->validate([
            'name'     => 'required|min:2|max:50',
            'password' => 'required|confirmed:password_confirmation|min:8',
            'email'    => 'required|email|unique:users',
        ]);

        $this->user = User::create([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => Hash::make($this->password),
        ]);

        Auth::login($this->user);

        $this->redirect(route('dashboard'));
    }


    public function render(): View
    {
        return view('livewire.user.register');
    }
}
