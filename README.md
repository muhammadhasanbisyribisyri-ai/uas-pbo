<<<<<<< HEAD
# Kopsyah Talun Institut Attanwir
Aplikasi Manajemen Simpanan dan Pembiayaan Koperasi Syariah Berbasis Web (PHP 8 OOP + MVC, tanpa framework).

## Instalasi (Laragon)
1. Salin folder `koperasi_syariah_attanwir` ke `C:\laragon\www\`.
2. Start Apache & MySQL di Laragon.
3. Buka phpMyAdmin -> Import `database/attanwir.sql` (otomatis membuat `attanwir_db`).
4. Cek `config/config.php` (default Laragon: user `root`, password kosong).
5. Pastikan `mod_rewrite` aktif (default Laragon sudah aktif).
6. Buka `http://localhost/koperasi_syariah_attanwir/`

Akun demo (data dummy): `admin` / `password` dan `petugas` / `password`. **Ganti sebelum dipakai nyata.**

## Arsitektur
- `public/index.php` : front controller (autoload, session, router).
- `config/routes.php` : daftar rute + opsi `public` / `roles`.
- `app/core` : Database (PDO singleton), Router (auth, role, CSRF), Controller & Model (abstract base), Auth, CSRF.
- `app/models` : akses data (prepared statements). `app/controllers` : alur request. `resources/views` : tampilan.

## Status tahap
- [x] 1-5 Arsitektur, database, PDO, core MVC & routing, login/logout
- [x] 6 Dashboard · 7 CRUD Anggota · 8 Simpanan · 9 Pembiayaan · 10 Angsuran · 11 Laporan · 12 Manajemen Pengguna
- [ ] 8 Simpanan · 9 Pembiayaan · 10 Angsuran · 11 Laporan · Manajemen Pengguna

## Hak akses
| Fitur | Admin | Petugas |
|---|---|---|
| Dashboard, Anggota (lihat/tambah/edit), Simpanan, Pembiayaan (lihat/ajukan), Angsuran, Laporan | ya | ya |
| Hapus anggota, setujui/tolak pembiayaan, Manajemen Pengguna | ya | tidak |

## Backup database
Klik dua kali `database/backup_db.bat` (Laragon harus menyala). File `.sql` tersimpan di `database/backup/`.
Pulihkan dengan Load SQL file di HeidiSQL. Simpan salinan backup di tempat yang aman, jangan di-upload sembarangan (berisi data anggota).

## Catatan
- Seluruh data bawaan adalah DUMMY. Jangan memakai data anggota asli tanpa persetujuan resmi koperasi.
- Akad, margin/ujrah, dan kebijakan lain (`config/config.php`) harus dikonfirmasi ke pihak koperasi.
- Ganti password akun demo (`admin`, `petugas`) sebelum dipakai.
- Set `debug` menjadi `false` di `config/config.php` saat produksi.
=======
# uas-pbo
>>>>>>> 3e18c9df38ad446c7ec2be966404c516c97bfc56
