
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrasi_otps', function (Blueprint $table) {
            $table->id();

            // Data calon pengguna
            $table->string('nama', 100);
            $table->string('username', 50);
            $table->string('email', 100);
            $table->string('no_whatsapp', 20);

            // Data khusus pendaftaran pengelola
            $table->string('nama_titik_kumpul', 150)->nullable();
            $table->text('lokasi')->nullable();

            // Jenis akun dan password yang sudah di-hash
            $table->enum('role', ['pembeli', 'pengelola']);
            $table->string('password');

            // Informasi OTP
            $table->string('otp_hash');
            $table->timestamp('otp_expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->unsignedTinyInteger('resend_count')->default(0);
            $table->timestamp('last_sent_at')->nullable();

            $table->timestamps();

            // Index untuk pencarian data pendaftaran
            $table->index('email');
            $table->index('username');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrasi_otps');
    }
};
