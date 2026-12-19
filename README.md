# Sistem Informasi Pemasaran Ikan Pesisir Majene

Aplikasi web berbasis Laravel untuk memasarkan ikan hasil tangkapan nelayan pesisir Majene. Pengunjung dapat melihat katalog ikan, pembeli dapat memesan, pengelola titik kumpul mengelola stok dan pesanan, dan admin mengelola akun pengguna.

## Fitur per peran

| Peran | Menu navbar | Kemampuan utama |
|---|---|---|
| Pengunjung (guest) | Beranda, Katalog, Tentang Sistem, Login, Daftar | Melihat informasi ikan; pemesanan mengharuskan login |
| Pembeli | Dashboard, Katalog, Pesanan Saya, Riwayat Pesanan, Profil | Memesan ikan (minimal 0,5 kg, kelipatan 0,5), membatalkan pesanan, melihat kontak pengelola setelah pesanan dikonfirmasi |
| Pengelola (petugas) | Dashboard, Data Ikan, Data Nelayan, Pesanan, Profil | Kelola data ikan dan nelayan, konfirmasi atau tolak pesanan masuk |
| Admin | Dashboard, Kelola Pengguna, Profil | Menyetujui, menolak, menonaktifkan, dan menghapus akun pengguna |

Catatan perilaku:
- Beranda (`/`) hanya untuk guest. Pengguna yang sudah login diarahkan ke dashboard sesuai perannya.
- Katalog pengunjung (`/katalog`) hanya menampilkan informasi. Katalog pembeli (`/pembeli/katalog`) menyediakan form pesan langsung.
- Akun pengelola baru berstatus menunggu persetujuan sampai disetujui admin.
- Pengelola punya batas waktu 1 jam untuk mengonfirmasi pesanan.
- Pesanan Saya berisi pesanan berjalan (Menunggu Konfirmasi, Dikonfirmasi). Riwayat Pesanan berisi pesanan yang berakhir (Selesai, Ditolak, Dibatalkan, Kedaluwarsa, Gagal).

## Struktur penting

```
app/Http/Controllers/
  HomeController.php         beranda guest
  IkanController.php         katalog pengunjung dan detail ikan
  Concerns/MengambilKatalog  query katalog bersama
  Pembeli/ Pengelola/ Admin/ controller per peran
app/Http/Middleware/EnsureRole.php   pembatas akses per peran
app/Services/PesananService.php      logika pesanan dan stok
resources/views/
  partials/navbar.blade.php  navbar sticky, menu berbeda per peran
  layouts/guest.blade.php    layout halaman guest
  roles/layout.blade.php     layout halaman setelah login
  roles/{pembeli,pengelola,admin}/   halaman per peran
routes/web.php
```

## Menjalankan di lokal

Prasyarat: PHP sesuai kebutuhan Laravel 13, Composer, Node.js + npm, dan database (MySQL/MariaDB atau SQLite).

```bash
composer install
cp .env.example .env
php artisan key:generate
# atur koneksi database di .env, lalu:
php artisan migrate
php artisan storage:link   # agar foto ikan dapat diakses
npm install
npm run build
php artisan optimize:clear
php artisan serve
```

Buka http://127.0.0.1:8000.

Admin http://127.0.0.1:8000/panel-ikan-majene-x7k92
Foto ikan disimpan di `storage/app/public`, sehingga `php artisan storage:link` wajib dijalankan.

## Pemecahan masalah

- Tampilan tidak berubah setelah mengubah CSS: jalankan ulang `npm run dev` atau `npm run build`, lalu `php artisan view:clear`.
- Membuka `/` langsung masuk dashboard: sesi login lama masih tersimpan. Logout atau hapus cookie sesi.
- Foto ikan tidak muncul: jalankan `php artisan storage:link`.

