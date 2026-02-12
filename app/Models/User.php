<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, \Spatie\Permission\Traits\HasRoles;

    public function canAccessPanel(Panel $panel): bool
    {
        \Illuminate\Support\Facades\Log::info('canAccessPanel check', [
            'user' => $this->email,
            'role' => $this->getRoleNames(),
            'panel' => $panel->getId(),
            'request_url' => request()->url(),
        ]);

        if ($panel->getId() === 'admin') {
            $hasAccess = $this->hasRole(['super_admin', 'petugas']);
            \Illuminate\Support\Facades\Log::info('Admin Panel Access: ' . ($hasAccess ? 'YES' : 'NO'));
            return $hasAccess;
        }

        if ($panel->getId() === 'peminjam') {
            $hasAccess = $this->hasRole(['peminjam', 'super_admin']);
            \Illuminate\Support\Facades\Log::info('Peminjam Panel Access: ' . ($hasAccess ? 'YES' : 'NO'));
            return $hasAccess;
        }

        if ($panel->getId() === 'petugas') {
            $hasAccess = $this->hasRole(['petugas', 'super_admin']);
            \Illuminate\Support\Facades\Log::info('Petugas Panel Access: ' . ($hasAccess ? 'YES' : 'NO'));
            return $hasAccess;
        }

        return false;
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verified_at' => 'datetime',
        ];
    }
}
