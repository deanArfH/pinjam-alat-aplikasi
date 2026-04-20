<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login;

class CustomLogin extends Login
{
    // With separate auth guards per panel, the default Filament Login
    // handles everything correctly: authentication, session management,
    // and redirection. No custom logic needed.
}
