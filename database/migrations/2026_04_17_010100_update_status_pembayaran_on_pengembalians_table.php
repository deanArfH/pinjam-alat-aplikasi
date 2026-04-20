<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Change enum to string to support new status 'pending_konfirmasi'
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->string('status_pembayaran', 30)->default('belum_bayar')->change();
        });
    }

    public function down(): void
    {
        // Revert any pending_konfirmasi back to belum_bayar first
        DB::table('pengembalians')
            ->where('status_pembayaran', 'pending_konfirmasi')
            ->update(['status_pembayaran' => 'belum_bayar']);

        Schema::table('pengembalians', function (Blueprint $table) {
            $table->enum('status_pembayaran', ['belum_bayar', 'lunas'])->default('belum_bayar')->change();
        });
    }
};
