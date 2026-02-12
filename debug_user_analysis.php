<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "--- Debugging User Creation & Login ---\n";

// 1. Inspect the LAST created user
$lastUser = \App\Models\User::latest('id')->first();
if ($lastUser) {
    echo "Last Created User: " . $lastUser->email . " (ID: " . $lastUser->id . ")\n";
    echo "Password Hash in DB: " . $lastUser->password . "\n";
    
    // Check if it looks like a hash
    $isHash = strlen($lastUser->password) === 60 || str_starts_with($lastUser->password, '$2y$');
    echo "Is Valid Hash Format? " . ($isHash ? "YES" : "NO") . "\n";
    
    // define the password the user likely used (we can't know for sure, but we can test 'password')
    if (\Illuminate\Support\Facades\Hash::check('password', $lastUser->password)) {
        echo "Check with 'password': MATCHES\n";
    } else {
        echo "Check with 'password': DOES NOT MATCH\n";
    }
} else {
    echo "No users found.\n";
}

echo "\n--- Simulation: Standard Model Create ---\n";
// 2. Simulate what Filament does (roughly)
$testEmail = 'debug_' . time() . '@example.com';
$testPass = 'password';

echo "Creating user $testEmail with password '$testPass'...\n";

// Scenario A: Just passing the string (relying on Cast)
$userA = new \App\Models\User();
$userA->name = 'Debug User A';
$userA->email = $testEmail;
$userA->password = $testPass; // Plain text assignment
$userA->save();

echo "User A Created. DB Password: " . $userA->password . "\n";
if (\Illuminate\Support\Facades\Hash::check($testPass, $userA->password)) {
    echo "User A Login Check: SUCCESS (Model Cast is working)\n";
} else {
    echo "User A Login Check: FAILED (Model Cast is NOT hashing or double hashing)\n";
}

// Cleanup
$userA->delete();
