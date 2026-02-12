<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Peminjaman;
use Illuminate\Auth\Access\HandlesAuthorization;

class PeminjamanPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function view(AuthUser $authUser, Peminjaman $peminjaman): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function update(AuthUser $authUser, Peminjaman $peminjaman): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function delete(AuthUser $authUser, Peminjaman $peminjaman): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function restore(AuthUser $authUser, Peminjaman $peminjaman): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function forceDelete(AuthUser $authUser, Peminjaman $peminjaman): bool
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

    public function replicate(AuthUser $authUser, Peminjaman $peminjaman): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }
}