<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AssignSuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if ($user) {
            $user->assignRole('super_admin');
            $this->command->info('Assigned super_admin role to user: ' . $user->email);
        } else {
            $this->command->warn('No user found to assign role.');
        }

        // Also ensure permissions exist
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
