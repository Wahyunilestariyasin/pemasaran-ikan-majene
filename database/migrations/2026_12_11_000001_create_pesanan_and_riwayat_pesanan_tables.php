<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->foreignId('id_ikan')->constrained('ikan', 'id_ikan')->restrictOnDelete();
            $table->decimal('jumlah_kg', 10, 2);
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('total_harga', 14, 2);
            $table->dateTime('tanggal_pesanan');
            $table->string('status_pesanan', 30)->index();
            $table->dateTime('batas_konfirmasi')->index();
            $table->index(['id_pengguna', 'tanggal_pesanan']);
            $table->index(['id_ikan', 'status_pesanan']);
        });

        Schema::create('riwayat_pesanan', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $table->foreignId('diubah_oleh')->nullable()->constrained('pengguna', 'id_pengguna')->nullOnDelete();
            $table->dateTime('tanggal_perubahan');
            $table->string('status_lama', 30)->nullable();
            $table->string('status_baru', 30);
            $table->text('keterangan')->nullable();
            $table->index(['id_pesanan', 'tanggal_perubahan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pesanan');
        Schema::dropIfExists('pesanan');
    }
};
