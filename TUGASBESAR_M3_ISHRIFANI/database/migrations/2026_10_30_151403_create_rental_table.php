<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rental', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('kode_alat', 20);
            $table->string('nama_alat', 100);
            $table->enum('kategori', ['Raket', 'Bola', 'Rompi', 'Lainnya']);
            $table->enum('kondisi', ['Baik', 'Cukup/Layak', 'Perlu Perbaikan', 'Rusak'])->default('Baik');
            $table->enum('satuan_tarif', ['per jam', 'per sesi', 'per hari'])->default('per jam');
            $table->integer('stok')->default(1);
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental');
    }
};
