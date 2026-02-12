<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Siswa;
use Illuminate\Auth\Access\HandlesAuthorization;

class SiswaPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function view(AuthUser $authUser, Siswa $siswa): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function update(AuthUser $authUser, Siswa $siswa): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function delete(AuthUser $authUser, Siswa $siswa): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function restore(AuthUser $authUser, Siswa $siswa): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function forceDelete(AuthUser $authUser, Siswa $siswa): bool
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

    public function replicate(AuthUser $authUser, Siswa $siswa): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }
}