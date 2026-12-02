# Sistem Rekam Medis Klinik

Aplikasi web untuk mengelola rekam medis pasien di klinik pratama: data pasien, data obat, pencatatan pemeriksaan oleh dokter, dan laporan rekam medis dalam bentuk PDF. Dibangun dengan **PHP native + MySQL** dan dijalankan di **XAMPP**.

> Capstone project semasa kuliah (Desember 2024). Versi portofolio ini memakai **data dummy**: semua nama pasien, dokter, nomor telepon, dan alamat adalah fiktif.

![Dashboard](screenshots/02-dashboard.jpg)

## Masalah

- Rekam medis pasien di klinik kecil sering masih dicatat di kertas atau di file terpisah, sehingga riwayat pemeriksaan sulit dicari.
- Petugas pendaftaran, dokter, dan admin memakai catatan yang berbeda-beda.
- Rekap kunjungan dan laporan rekam medis per pasien harus disusun manual.

## Solusi

Satu aplikasi web dengan login dan beberapa modul:

| Modul | Fungsi |
|---|---|
| **Login** | Autentikasi user dengan password ter-hash |
| **Dashboard** | Grafik jumlah kunjungan pasien per bulan (Chart.js) |
| **User** | Kelola akun (Administrator, Petugas, Dokter), termasuk foto profil dan ganti password |
| **Pasien** | CRUD data pasien, ID pasien dibuat otomatis |
| **Obat** | CRUD data obat dan kegunaannya |
| **Rekam Medis** | Catat pemeriksaan: nomor RM otomatis, keluhan, dokter, diagnosa, dan obat |
| **Riwayat Perekaman** | Daftar pasien beserta umur, dan cetak laporan rekam medis per pasien ke **PDF** (Dompdf) |

## Fitur utama

- Nomor rekam medis dan ID pasien dibuat otomatis.
- Pencarian, pengurutan, dan pagination tabel (DataTables).
- Upload foto profil user dengan validasi ekstensi dan ukuran file (maks. 1 MB).
- Laporan rekam medis per pasien yang bisa diunduh sebagai PDF.
- Mode terang/gelap (Bootstrap color modes).

## Teknologi

PHP 8 · MySQL / MariaDB · Bootstrap 5 · Chart.js · DataTables · Dompdf (via Composer) · XAMPP

## Screenshot

| Login | Data Rekam Medis |
|---|---|
| ![Login](screenshots/01-login.jpg) | ![Rekam Medis](screenshots/03-rekam-medis.jpg) |
| **Tambah Rekam Medis** | **Data Pasien** |
| ![Tambah Rekam Medis](screenshots/04-tambah-rekam-medis.jpg) | ![Pasien](screenshots/05-data-pasien.jpg) |
| **Laporan Rekam Medis** | |
| ![Laporan](screenshots/06-laporan.jpg) | |

## Struktur

```
config.php              koneksi database dan fungsi upload gambar
index.php               halaman awal
otentikasi/             login, logout, ganti password
asset/template/         header, navbar, sidebar, footer, dashboard
asset/user/             modul user
pasien/                 modul pasien
obat/                   modul obat
rekamedis/              modul rekam medis
riwayat-perekaman/      daftar pasien dan laporan PDF
database/db_rekamedis.sql   struktur tabel dan data dummy
```

## Cara menjalankan

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8), lalu jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Clone repo ini ke folder `htdocs` dengan nama folder `rekamedis-web`:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/YudArynto/sistem-rekam-medis-klinik.git rekamedis-web
   ```
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu import file `database/db_rekamedis.sql`.
4. Install library PDF (Dompdf) dengan [Composer](https://getcomposer.org/):
   ```bash
   cd C:\xampp\htdocs\rekamedis-web
   composer install
   ```
5. Buka `http://localhost/rekamedis-web/otentikasi/index_otentikasi.php`.

Akun demo (password semua akun: `12345`):

| Username | Peran |
|---|---|
| `admin` | Administrator |
| `petugas` | Petugas |
| `dokter` | Dokter |

Jika nama folder atau password MySQL berbeda, sesuaikan `$main_url` dan pengaturan koneksi di `config.php`.

## Catatan pengembangan

Untuk versi portofolio, proses login diperbarui agar memakai prepared statement dan `password_verify()`, sehingga cocok dengan password ter-hash yang dibuat oleh modul User. Pengembangan berikutnya yang direncanakan: pembatasan akses halaman per peran (admin, petugas, dokter) dan prepared statement di seluruh modul.
