<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PembeliSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Pembeli Pertama',
                'username' => 'pembeli1',
                'email' => 'pembeli1@ikanmajene.test',
                'no_whatsapp' => '081234567805',
            ],
            [
                'nama' => 'Pembeli Kedua',
                'username' => 'pembeli2',
                'email' => 'pembeli2@ikanmajene.test',
                'no_whatsapp' => '081234567806',
            ],
        ];

        foreach ($users as $user) {
            Pengguna::updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, [
                    'password' => Hash::make('password123'),
                    'role' => 'pembeli',
                    'status_akun' => 'aktif',
                ])
            );
        }
    }
}
