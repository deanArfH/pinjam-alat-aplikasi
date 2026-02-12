<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Pengembalian;
use Illuminate\Auth\Access\HandlesAuthorization;

class PengembalianPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function view(AuthUser $authUser, Pengembalian $pengembalian): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function update(AuthUser $authUser, Pengembalian $pengembalian): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function delete(AuthUser $authUser, Pengembalian $pengembalian): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function restore(AuthUser $authUser, Pengembalian $pengembalian): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function forceDelete(AuthUser $authUser, Pengembalian $pengembalian): bool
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

    public function replicate(AuthUser $authUser, Pengembalian $pengembalian): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }
}