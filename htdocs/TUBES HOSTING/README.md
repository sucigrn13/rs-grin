# RS Grin Medika — Sistem Antrian & Rekam Medis

Aplikasi web berbasis PHP native (mysqli) untuk manajemen antrian, rekam medis, dan surat keterangan di sebuah rumah sakit fiktif "RS Grin Medika". Dibuat untuk tugas praktikum Pemrograman Web.

## Fitur

- **Multi-role**: Admin, Dokter, Pasien (autentikasi via session & cookie "remember me")
- **Admin**: kelola data pasien, dokter, dan video edukasi (CRUD penuh)
- **Dokter**: kelola antrian harian, periksa pasien, catat rekam medis, terbitkan surat (rujukan / sakit / sehat)
- **Pasien**: ambil nomor antrian, lihat riwayat periksa, unduh/cetak surat, tonton video edukasi
- **Cetak surat** dalam format siap print/PDF

## Teknologi

- PHP native + MySQLi
- MySQL/MariaDB
- HTML, CSS custom, sedikit JavaScript
- XAMPP untuk pengembangan lokal

## Instalasi Lokal (XAMPP)

1. Salin folder `app/` ke `htdocs/`
2. Buat database baru di phpMyAdmin, lalu import `app/schema.sql`
3. Sesuaikan koneksi database di `app/config/database.php`
4. Buka `http://localhost/app/index/index.php`
5. Daftar akun baru lewat halaman register untuk mulai memakai sistem

## Struktur Folder

```
app/
├── admin/     -> Halaman & aksi khusus admin
├── auth/      -> Login, register, logout
├── dokter/    -> Halaman & aksi khusus dokter
├── pasien/    -> Halaman & aksi khusus pasien
├── surat/     -> Cetak surat (rujukan/sakit/sehat)
├── assets/    -> CSS
├── config/    -> Koneksi database
└── schema.sql -> Struktur database
```
