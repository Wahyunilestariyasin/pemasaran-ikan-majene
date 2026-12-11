<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $columns = array_values(array_filter(
            ['email_otp', 'email_otp_expires_at', 'email_verified_at'],
            fn (string $column) => Schema::hasColumn('pengguna', $column)
        ));

        if ($columns !== []) {
            Schema::table('pengguna', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }

    public function down(): void
    {
        $columns = [];
        if (! Schema::hasColumn('pengguna', 'email_verified_at')) $columns['email_verified_at'] = fn (Blueprint $table) => $table->timestamp('email_verified_at')->nullable();
        if (! Schema::hasColumn('pengguna', 'email_otp')) $columns['email_otp'] = fn (Blueprint $table) => $table->string('email_otp')->nullable();
        if (! Schema::hasColumn('pengguna', 'email_otp_expires_at')) $columns['email_otp_expires_at'] = fn (Blueprint $table) => $table->timestamp('email_otp_expires_at')->nullable();

        if ($columns !== []) {
            Schema::table('pengguna', function (Blueprint $table) use ($columns): void {
                foreach ($columns as $add) $add($table);
            });
        }
    }
};
