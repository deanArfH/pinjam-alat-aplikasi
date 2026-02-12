<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Alat;
use Illuminate\Support\Facades\Auth;
use Filament\Facades\Filament;

// Simulate Admin User Login
$admin = User::where('email', 'admin123@gmail.com')->first();
Auth::login($admin);
echo "Logged in as: " . $admin->email . " (Roles: " . $admin->getRoleNames()->implode(',') . ")\n";

// Check Panel Access
$panel = Filament::getPanel('admin');
$access = $admin->canAccessPanel($panel);
echo "Can Access Admin Panel? " . ($access ? "YES" : "NO") . "\n";

// Check Policy Access
$alat = new Alat();
$policyCheck = $admin->can('viewAny', Alat::class);
echo "Can ViewAny Alat using Policy? " . ($policyCheck ? "YES" : "NO") . "\n";
echo "Specific Policy Check result: " . (Gate::forUser($admin)->allows('viewAny', Alat::class) ? "YES" : "NO") . "\n";

echo "Check Log file for detailed debug info.\n";
