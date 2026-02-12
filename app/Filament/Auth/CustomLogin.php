<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Validation\ValidationException;

class CustomLogin extends Login
{
    public function mount(): void
    {
        if (Filament::auth()->check()) {
            $user = Filament::auth()->user();

            if ($user->hasRole('super_admin')) {
                redirect()->to(Filament::getPanel('admin')->getUrl());
            } elseif ($user->hasRole('petugas')) {
                redirect()->to(Filament::getPanel('petugas')->getUrl());
            } elseif ($user->hasRole('peminjam')) {
                redirect()->to(Filament::getPanel('peminjam')->getUrl());
            } else {
                redirect()->intended(Filament::getUrl());
            }
        }

        $this->form->fill();
    }

    protected function getRedirectUrl(): string
    {
        $user = Filament::auth()->user();

        if (! $user) {
            return parent::getRedirectUrl();
        }

        if ($user->hasRole('super_admin')) {
            return Filament::getPanel('admin')->getUrl();
        }

        if ($user->hasRole('petugas')) {
            return Filament::getPanel('petugas')->getUrl();
        }

        if ($user->hasRole('peminjam')) {
            return Filament::getPanel('peminjam')->getUrl();
        }

        return parent::getRedirectUrl();
    }
}
