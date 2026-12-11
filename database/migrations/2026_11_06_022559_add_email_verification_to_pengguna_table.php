
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable();
            $table->string('email_otp')->nullable();
            $table->timestamp('email_otp_expires_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn([
                'email_verified_at',
                'email_otp',
                'email_otp_expires_at',
            ]);
        });
    }
};
