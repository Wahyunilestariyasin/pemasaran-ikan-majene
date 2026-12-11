<?php
namespace Database\Seeders;
use App\Models\Ikan; use App\Models\Nelayan; use App\Models\Pengguna; use Illuminate\Database\Seeder;
class IkanSeeder extends Seeder { public function run(): void { $p=Pengguna::where('role','pengelola')->first(); if(!$p)return; $n=Nelayan::where('id_pengelola',$p->id_pengguna)->first(); if(!$n)return; $rows=[['Cakalang','Ikan Laut',32000,25],['Tongkol','Ikan Laut',28000,18],['Layang','Ikan Laut',22000,30]]; foreach($rows as [$nama,$jenis,$harga,$stok]) Ikan::firstOrCreate(['id_pengelola'=>$p->id_pengguna,'nama_ikan'=>$nama],['id_nelayan'=>$n->id_nelayan,'jenis_ikan'=>$jenis,'harga_per_kg'=>$harga,'stok'=>$stok,'deskripsi'=>'Contoh informasi ikan untuk kebutuhan demonstrasi.']); } }
