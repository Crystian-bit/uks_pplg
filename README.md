# Sistem Informasi Unit Kesehatan Sekolah (UKS)

Aplikasi web berbasis **Laravel 12** dan **MySQL** untuk mengelola data kunjungan siswa, stok obat/perlengkapan P3K, serta pencatatan pemberian obat di Unit Kesehatan Sekolah (UKS).

## Fitur Utama
- **Dashboard Statistik:** Ringkasan kunjungan harian/bulanan, grafik kategori obat, daftar obat paling sering digunakan, dan kalender real-time.
- **CRUD Data Siswa:** Manajemen data siswa beserta pencarian dan filter berdasarkan kelas serta jenis kelamin.
- **CRUD Data Obat & P3K:** Manajemen stok obat, indikator stok menipis, tanggal kadaluarsa, upload foto obat, pencarian, dan filter.
- **CRUD Data Kunjungan:** Pencatatan kunjungan siswa yang terintegrasi otomatis dengan pengurangan/pengembalian stok obat.
- **Autentikasi & Multi-Role:** Login/Logout dengan pembagian hak akses **Admin** dan **User (Petugas UKS)**.
- **Rekap & Export Laporan:** Filter laporan berdasarkan rentang tanggal serta export ke format **PDF** dan **Excel**.

## Teknologi yang Digunakan
- PHP 8.3 & Laravel 12
- MySQL
- Bootstrap 5 & Bootstrap Icons
- Barryvdh Laravel DomPDF

## Cara Instalasi
1. Clone repository ini:
   ```bash
   git clone [https://github.com/USERNAME_ANDA/uks-pplg.git](https://github.com/USERNAME_ANDA/uks-pplg.git)
   cd uks-pplg