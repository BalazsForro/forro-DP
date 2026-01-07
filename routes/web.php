<?php

use App\Enums\RoleEnum;
use App\Livewire\Dashboard as livewireDashboard;
use App\Livewire\User\Login as livewireLogin;
use App\Livewire\User\Register as livewireRegister;
use Illuminate\Support\Facades\Route;

#Route::redirect('/', '/login');

Route::get('/login', livewireLogin::class)->name('login');

Route::get('/register', livewireRegister::class)->name('register');

Route::middleware(['auth'])
    ->group(function () {

        Route::get('/dashboard', livewireDashboard::class)->name('dashboard');

        Route::middleware([RoleEnum::ADMIN->getMiddleware()])
            ->group(function () {
                Route::get('/dashboard', livewireDashboard::class)->name('dashboard');
            });

        Route::middleware([RoleEnum::USER->getMiddleware()])
            ->group(function () {
                Route::get('/dashboard', livewireDashboard::class)->name('dashboard');
            });
    });
