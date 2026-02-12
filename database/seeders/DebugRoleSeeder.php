<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class DebugRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $users = User::all();
        $this->command->info("Found {$users->count()} users.");

        foreach ($users as $user) {
            $roles = $user->getRoleNames();
            $this->command->info("User: {$user->email} | Roles: " . $roles->implode(', '));
            
            // Force assign super_admin to the first user or specific email
            if ($user->id == 1 || $user->email == 'admin123@gmail.com') {
                $user->assignRole('super_admin');
                $this->command->info("-> Re-assigned super_admin to {$user->email}");
            }
            
            if ($user->email == 'Peminjam123@gmail.com') {
                 $user->assignRole('peminjam');
                 $this->command->info("-> Assigned peminjam role to {$user->email}");
            }
        }
    }
}
