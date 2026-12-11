<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ikan', function (Blueprint $table) {
            $table->renameColumn('id', 'id_ikan');

            $table->unsignedBigInteger('id_pengelola');
            $table->unsignedBigInteger('id_nelayan');

            $table->string('nama_ikan', 100);
            $table->string('jenis_ikan', 100);
            $table->decimal('harga_per_kg', 12, 2);
            $table->decimal('stok', 10, 2)->default(0);

            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ikan', function (Blueprint $table) {
            $table->dropColumn([
                'id_pengelola',
                'id_nelayan',
                'nama_ikan',
                'jenis_ikan',
                'harga_per_kg',
                'stok',
                'foto',
                'deskripsi',
            ]);

            $table->renameColumn('id_ikan', 'id');
        });
    }
};