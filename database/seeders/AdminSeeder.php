<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Administrator Utama',
                'username' => 'admin',
                'email' => 'admin@ikanmajene.test',
                'no_whatsapp' => '081234567801',
            ],
            [
                'nama' => 'Administrator Kedua',
                'username' => 'admin2',
                'email' => 'admin2@ikanmajene.test',
                'no_whatsapp' => '081234567802',
            ],
        ];

        foreach ($users as $user) {
            Pengguna::updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, [
                    'password' => Hash::make('password123'),
                    'role' => 'admin',
                    'status_akun' => 'aktif',
                ])
            );
        }
    }
}