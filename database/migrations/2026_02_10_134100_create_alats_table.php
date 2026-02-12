<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
            $table->string('nama_alat');
            $table->integer('stok')->default(0);
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->enum('kondisi_awal', ['baik', 'rusak ringan', 'rusak berat'])->default('baik');
            $table->text('spesifikasi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
