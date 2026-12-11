# Catatan sinkronisasi SRS dan implementasi

1. `no_whatsapp` pembeli wajib disimpan karena dipakai Pengelola untuk koordinasi transaksi setelah status Dikonfirmasi.
2. Nilai status akun di database: `menunggu_persetujuan`, `aktif`, `nonaktif`, `ditolak`. Label antarmuka ditampilkan dengan spasi dan kapitalisasi.
3. Implementasi riwayat saat ini menggunakan satu listener `SimpanRiwayatPesanan`; pengembalian stok tetap ditangani dalam `PesananService`. Sesuaikan uraian Observer Pattern di SRS agar tidak menyebut listener yang belum dibuat.
4. Logout mengarahkan pengguna ke beranda publik.
5. Backup harian merupakan prosedur operasional deployment dan perlu dijalankan/diatur pada server.
