# Sistem PPDB Online - Versi Final

Sistem Penerimaan Peserta Didik Baru Online yang sudah diperbaiki dan siap digunakan.

## Fitur Utama:
- Pendaftaran online untuk calon siswa
- Login untuk pendaftar dan admin
- Dashboard admin untuk mengelola data pendaftar
- Verifikasi dan update status pendaftar
- Cetak kartu pendaftaran
- Manajemen pengumuman
- Manajemen tahun ajaran
- Manajemen admin (superadmin)

## Cara Instalasi:

1. **Jalankan XAMPP**
   - Start Apache dan MySQL melalui XAMPP Control Panel

2. **Letakkan file**
   - Copy semua file ke folder `htdocs/ppdb2/`

3. **Inisialisasi Database**
   ```bash
   php init_db.php
   ```
   Atau jalankan file init_db.php melalui browser

4. **Akses Sistem**
   - Buka browser dan akses: http://localhost/ppdb2/

## Login Default:
- **Admin**: 
  - Username: `superadmin`
  - Password: `superadmin`

## Struktur Database:
- admin: Manajemen user admin
- tahun_ajaran: Tahun ajaran aktif
- pendaftar: Data pendaftar
- pengumuman: Pengumuman untuk publik

## Perbaikan yang Dilakukan:
1. Semua file PHP sudah diperbaiki syntax-nya
2. Koneksi database yang aman dan robust
3. Penanganan error yang baik
4. Prepared statements untuk semua query
5. Validasi input
6. Upload file yang aman
7. Session management yang benar
8. Struktur database yang konsisten
9. File yang tidak perlu telah dihapus
10. Navigasi admin yang jelas dan konsisten

## File Penting:
- `config.php` - Konfigurasi database
- `setup.sql` - Struktur database
- `init_db.php` - Inisialisasi database
- `login.php` - Halaman login pendaftar
- `login_admin.php` - Halaman login admin khusus
- `pendaftaran.php` - Form pendaftaran
- `dashboard_admin.php` - Dashboard admin
- `data_pendaftar.php` - Manajemen pendaftar
- `dashboard_pendaftar.php` - Dashboard pendaftar

## Catatan:
- Pastikan folder `uploads/foto/` dan `uploads/ijazah/` memiliki permission write
- Gunakan PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi