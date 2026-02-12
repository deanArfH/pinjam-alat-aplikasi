<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Kategori;
use Illuminate\Auth\Access\HandlesAuthorization;

class KategoriPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function view(AuthUser $authUser, Kategori $kategori): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas', 'peminjam']);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function update(AuthUser $authUser, Kategori $kategori): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function delete(AuthUser $authUser, Kategori $kategori): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function restore(AuthUser $authUser, Kategori $kategori): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function forceDelete(AuthUser $authUser, Kategori $kategori): bool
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

    public function replicate(AuthUser $authUser, Kategori $kategori): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->hasRole(['super_admin', 'petugas']);
    }
}