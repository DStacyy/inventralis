<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('wajib_ganti_password')->default(false)->after('role');
            $table->timestamp('terakhir_lihat_barang_at')->nullable()->after('wajib_ganti_password');
            $table->timestamp('terakhir_lihat_mutasi_at')->nullable()->after('terakhir_lihat_barang_at');
        });

        Schema::table('barang', function (Blueprint $table) {
            $table->foreignId('diubah_oleh')->nullable()->after('satuan')->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('mutasi_stok', function (Blueprint $table) {
            $table->foreignId('diubah_oleh')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('permintaan_reset_password', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('catatan', 255)->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_reset_password');

        Schema::table('mutasi_stok', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diubah_oleh');
            $table->dropTimestamps();
        });

        Schema::table('barang', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diubah_oleh');
            $table->dropTimestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'wajib_ganti_password',
                'terakhir_lihat_barang_at',
                'terakhir_lihat_mutasi_at',
            ]);
        });
    }
};
