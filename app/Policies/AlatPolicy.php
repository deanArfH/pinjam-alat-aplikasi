<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Alat;
use Illuminate\Auth\Access\HandlesAuthorization;

class AlatPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        $hasRole = $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
        \Illuminate\Support\Facades\Log::info('AlatPolicy viewAny check', [
            'user' => $authUser->email,
            'roles' => $authUser->getRoleNames(),
            'result' => $hasRole ? 'ALLOWED' : 'DENIED'
        ]);
        return $hasRole;
    }

    public function view(AuthUser $authUser, Alat $alat): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function update(AuthUser $authUser, Alat $alat): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function delete(AuthUser $authUser, Alat $alat): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function restore(AuthUser $authUser, Alat $alat): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function forceDelete(AuthUser $authUser, Alat $alat): bool
    {
        return $authUser->hasRole(['super_admin']);
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin']);
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function replicate(AuthUser $authUser, Alat $alat): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }
}