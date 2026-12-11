<?php
namespace Database\Seeders;
use App\Models\Nelayan; use App\Models\Pengguna; use Illuminate\Database\Seeder;
class NelayanSeeder extends Seeder { public function run(): void { $p=Pengguna::where('role','pengelola')->first(); if(!$p)return; Nelayan::firstOrCreate(['id_pengelola'=>$p->id_pengguna,'nama_nelayan'=>'Nelayan Contoh'],['alamat'=>'Pesisir Majene','no_kontak'=>'081234567890']); } }
