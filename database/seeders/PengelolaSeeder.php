<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PengelolaSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Pengelola Pertama',
                'username' => 'pengelola1',
                'email' => 'pengelola1@ikanmajene.test',
                'no_whatsapp' => '081234567803',
                'nama_titik_kumpul' => 'Tempat Pelelangan Ikan Majene',
                'lokasi' => 'Banggae, Kabupaten Majene',
            ],
            [
                'nama' => 'Pengelola Kedua',
                'username' => 'pengelola2',
                'email' => 'pengelola2@ikanmajene.test',
                'no_whatsapp' => '081234567804',
                'nama_titik_kumpul' => 'Pelabuhan Perikanan Majene',
                'lokasi' => 'Pamboang, Kabupaten Majene',
            ],
        ];

        foreach ($users as $user) {
            Pengguna::updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, [
                    'password' => Hash::make('password123'),
                    'role' => 'pengelola',
                    'status_akun' => 'aktif',
                ])
            );
        }
    }
}
