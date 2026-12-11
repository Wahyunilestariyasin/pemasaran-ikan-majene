
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ikan', function (Blueprint $table) {
            $table->foreign('id_pengelola')
                ->references('id_pengguna')
                ->on('pengguna')
                ->restrictOnDelete();

            $table->foreign('id_nelayan')
                ->references('id_nelayan')
                ->on('nelayan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ikan', function (Blueprint $table) {
            $table->dropForeign(['id_pengelola']);
            $table->dropForeign(['id_nelayan']);
        });
    }
};
