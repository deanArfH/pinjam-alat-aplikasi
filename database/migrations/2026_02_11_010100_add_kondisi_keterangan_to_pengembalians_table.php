<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->enum('kondisi_barang', ['baik', 'rusak', 'hilang'])->nullable()->after('total_denda');
            $table->text('keterangan')->nullable()->after('kondisi_barang');
        });
    }

    public function down(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->dropColumn(['kondisi_barang', 'keterangan']);
        });
    }
};
