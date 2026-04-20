<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->decimal('persen_rusak', 5, 2)->nullable()->after('denda_per_hari')
                ->comment('Persen denda kerusakan khusus alat ini. Null = pakai tarif global.');
            $table->decimal('persen_hilang', 5, 2)->nullable()->after('persen_rusak')
                ->comment('Persen denda kehilangan khusus alat ini. Null = pakai tarif global.');
        });
    }

    public function down(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->dropColumn(['persen_rusak', 'persen_hilang']);
        });
    }
};
