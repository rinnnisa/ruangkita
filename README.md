# RuangKita — Sistem Reservasi & Peminjaman Ruangan

Aplikasi web dan REST API berbasis **Laravel 12** untuk mengelola peminjaman ruangan diskusi, rapat, dan kegiatan akademik secara terpusat.

## Identitas Pengembang
- **Nama:** Arinnisa' Mahdiyyah
- **NRP:** 3125600079
- **Program Studi:** D4 Teknik Informatika — Politeknik Elektronika Negeri Surabaya (PENS)
- **Mata Kuliah:** Pemrograman Framework (Final Projek UAS)

## Arsitektur Database (5 Tabel Utama + Transaksi)
1. `users` — Menyimpan data akun pengguna (1 akun Administrator sistem dan akun Pengguna/Peminjam yang dapat mendaftar mandiri).
2. `rooms` — Master data ruangan beserta lokasi, kapasitas maksimal, dan status ketersediaan (`is_active`).
3. `facilities` — Master data fasilitas penunjang ruangan (Proyektor, AC, Whiteboard, Wi-Fi, Sound System, dll.).
4. `room_facility` — Tabel pivot relasi *many-to-many* antara ruangan dan fasilitas.
5. `bookings` — **Tabel transaksi** peminjaman ruangan yang mencatat tanggal (`booking_date`), jam mulai–selesai (`start_time`, `end_time`), keperluan (`purpose`), pengecekan bentrok jadwal otomatis, serta alur persetujuan status (`pending`, `approved`, `rejected`, `cancelled`).

## Fitur Utama
- **Autentikasi & Otorisasi Role:**
  - Registrasi mandiri bagi pengguna umum (dosen, mahasiswa, atau staf) dengan role otomatis terkunci sebagai peminjam biasa.
  - Login berbasis session serta proteksi `AdminMiddleware` pada grup rute `/admin/*` sehingga hanya Administrator tunggal yang dapat mengelola master data dan menyetujui reservasi.
- **Dashboard & Katalog Interaktif:**
  - **Pengguna / Peminjam:** Pencarian dan filter ruangan *ready* berdasarkan nama/lokasi, kapasitas minimal, dan fasilitas, pengajuan reservasi, serta pemantauan status reservasi secara real-time.
  - **Administrator:** Ringkasan statistik, kelola data ruangan & fasilitas (CRUD), serta persetujuan atau penolakan pengajuan reservasi masuk.
- **REST API (JSON & API Resource):**
  - Menyediakan endpoint JSON terstruktur menggunakan Laravel Sanctum dan Eloquent API Resource untuk pengujian maupun integrasi klien eksternal.

## Cara Instalasi & Menjalankan Secara Lokal
1. Clone repository dan masuk ke direktori proyek:
   ```bash
   git clone [https://github.com/rinnnisa/ruangkita.git](https://github.com/rinnnisa/ruangkita.git)
   cd ruangkita