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
    Schema::create('mutasi_stok', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_barang')
              ->constrained('barang', 'id')
              ->restrictOnDelete();
        $table->enum('jenis_mutasi', ['Masuk', 'Keluar']);
        $table->integer('jumlah');
        $table->date('tanggal');
        $table->text('keperluan')->nullable();
        $table->foreignId('user_id')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_stok');
    }
};
