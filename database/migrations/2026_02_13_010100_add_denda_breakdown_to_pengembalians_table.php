<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->decimal('denda_keterlambatan', 12, 2)->default(0)->after('total_denda');
            $table->decimal('denda_kerusakan', 12, 2)->default(0)->after('denda_keterlambatan');
        });
    }

    public function down(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->dropColumn(['denda_keterlambatan', 'denda_kerusakan']);
        });
    }
};
