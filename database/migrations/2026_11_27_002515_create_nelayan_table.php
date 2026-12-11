
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nelayan', function (Blueprint $table) {
            $table->id('id_nelayan');

            $table->unsignedBigInteger('id_pengelola');
            $table->string('nama_nelayan', 100);
            $table->text('alamat');
            $table->string('no_kontak', 20);

            $table->timestamps();

            $table->foreign('id_pengelola')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nelayan');
    }
};
