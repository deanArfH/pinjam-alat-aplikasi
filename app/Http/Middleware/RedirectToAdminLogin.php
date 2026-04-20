<?php

namespace App\Http\Middleware;

use Filament\Http\Middleware\Authenticate as FilamentAuthenticate;

class RedirectToAdminLogin extends FilamentAuthenticate
{
    /**
     * Redirect unauthenticated users to the admin panel login page
     * instead of the current panel's login page.
     */
    protected function redirectTo($request): ?string
    {
        return route('filament.admin.auth.login');
    }
}
