<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/debug-access', function () {
    $user = Auth::user();
    
    if (!$user) {
        return 'Not logged in. Please login first at /petugas/login';
    }
    
    $roles = $user->getRoleNames();
    
    $checkPetugas = $user->hasRole(['petugas', 'super_admin']);
    
    return [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'roles' => $roles,
        'has_petugas_or_super_admin' => $checkPetugas,
        'panel_check_simulation' => ($checkPetugas ? 'ALLOWED' : 'FORBIDDEN'),
    ];
});

Route::get('/petugas/laporan/print', [App\Http\Controllers\LaporanController::class, 'print'])
    ->name('petugas.laporan.print')
    ->middleware('auth');

