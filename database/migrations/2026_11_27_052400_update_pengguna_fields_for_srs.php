
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->renameColumn('nomor_whatsapp', 'no_whatsapp');

            $table->string('no_telepon', 20)->nullable();
            $table->string('nama_titik_kumpul')->nullable();
            $table->text('lokasi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->renameColumn('no_whatsapp', 'nomor_whatsapp');

            $table->dropColumn([
                'no_telepon',
                'nama_titik_kumpul',
                'lokasi',
            ]);
        });
    }
};
