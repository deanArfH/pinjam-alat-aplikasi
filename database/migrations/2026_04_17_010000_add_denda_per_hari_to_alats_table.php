<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->decimal('denda_per_hari', 12, 2)->nullable()->after('harga_satuan')
                ->comment('Tarif denda keterlambatan per hari khusus alat ini. Null = pakai tarif global.');
        });
    }

    public function down(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->dropColumn('denda_per_hari');
        });
    }
};
