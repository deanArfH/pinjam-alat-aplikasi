<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::policy(\App\Models\User::class, \App\Policies\UserPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Alat::class, \App\Policies\AlatPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Kategori::class, \App\Policies\KategoriPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Peminjaman::class, \App\Policies\PeminjamanPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Pengembalian::class, \App\Policies\PengembalianPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Kelas::class, \App\Policies\KelasPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Major::class, \App\Policies\MajorPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Siswa::class, \App\Policies\SiswaPolicy::class);
    }
}
