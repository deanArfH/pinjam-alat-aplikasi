<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

Route::get('/', function () {
    return redirect('/admin/login');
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
    ->middleware('auth:petugas');

Route::get('/petugas/laporan/word', [App\Http\Controllers\LaporanController::class, 'exportWord'])
    ->name('petugas.laporan.word')
    ->middleware('auth:petugas');

Route::get('/admin/laporan-denda/print', [App\Http\Controllers\LaporanController::class, 'printDenda'])
    ->name('admin.laporan-denda.print')
    ->middleware('auth:admin');

Route::get('/admin/laporan-denda/word', [App\Http\Controllers\LaporanController::class, 'exportDendaWord'])
    ->name('admin.laporan-denda.word')
    ->middleware('auth:admin');

Route::get('/admin/laporan/print', [App\Http\Controllers\LaporanController::class, 'printKeseluruhan'])
    ->name('admin.laporan.print')
    ->middleware('auth:admin');

Route::get('/admin/laporan/word', [App\Http\Controllers\LaporanController::class, 'exportKeseluruhanWord'])
    ->name('admin.laporan.word')
    ->middleware('auth:admin');

