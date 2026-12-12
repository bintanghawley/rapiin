# Rapiin — Cleaning Service Web App

Aplikasi web **Rapiin** (Jasa Bersih Cleaning Service Online) yang dibuat sebagai project **UKL (Ujian Kenaikan Level) Kelas 10**. Disimpan di repository ini sebagai arsip dan dokumentasi portofolio.

## Fitur Utama

- **Halaman Publik:** Beranda, Tentang Kami, Syarat & Ketentuan, serta halaman Ulasan pelanggan.
- **Katalog Layanan (8 Layanan):** General Cleaning, Hydro Cleaning, AC, Deep Cleaning, Wet Vacuum, Kristalisasi Marmer, Fogging Disinfektan, dan Cuci Mobil.
- **Autentikasi:** Registrasi dan Login dengan pembagian peran (**Admin**, **Karyawan**, dan **Pelanggan**).
- **Pemesanan Layanan:** Pemilihan beberapa layanan sekaligus, perhitungan total harga otomatis, pilihan cabang kota, dan upload bukti pembayaran.
- **Panel Manajemen (CRUD):**
  - **Admin:** Kelola data pengguna, layanan, cabang kota, dan pesanan.
  - **Karyawan:** Kelola status pesanan pelanggan.
  - **Pelanggan:** Lihat profil dan detail riwayat pesanan.

## Teknologi yang Digunakan

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP Native
- **Database:** MySQL / MariaDB

## Struktur Folder

```text
rapiin/
├── crud/        # Koneksi database, profil, dan panel CRUD (Admin, Karyawan, Pelanggan)
├── database/    # File SQL dump (rapiin.sql)
├── form/        # Halaman login dan register
├── home_page/   # Beranda, tentang kami, syarat & ketentuan, ulasan
├── order/       # Form pemesanan dan upload bukti pembayaran
└── service/     # Halaman detail masing-masing layanan
```

## Cara Menjalankan di Lokal

1. Pastikan **XAMPP** atau **Laragon** sudah terpasang, lalu jalankan **Apache** dan **MySQL**.
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database baru bernama `rapiin`.
3. Import file `database/rapiin.sql` ke database `rapiin`.
4. Pindahkan folder `rapiin` ke `htdocs` (jika menggunakan XAMPP), lalu buka di browser:
   ```text
   http://localhost/rapiin/home_page/home.php
   ```
   *(Konfigurasi default database di `crud/connection.php`: host `localhost`, user `root`, password kosong, database `rapiin`.)*

## Akun Demo (Bawaan Database)

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@gmail.com` | `admin123` |
| Karyawan | `raffiputra1910@gmail.com` | `raffi1910` |
| Pelanggan | `zzh@gmail.com` | `123` |
