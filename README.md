# ClassTime — Laravel

Aplikasi jadwal pelajaran dan CBT sesuai dokumen dan referensi desain. Memuat login NIS/email, dashboard, jadwal per hari, detail pelajaran, kalender bulanan, profil, ujian pilihan ganda dan hasil otomatis, serta ringkasan admin dan tambah/hapus jadwal.

## Cara Menjalankan

PHP 8.2+, Composer, dan ekstensi SQLite diperlukan.

1. Ekstrak ZIP dan buka terminal di folder `classtime-laravel`.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Jalankan `php artisan key:generate`.
5. Buat file kosong `database/database.sqlite`.
6. Jalankan `php artisan migrate --seed`.
7. Jalankan `php artisan serve`, lalu buka alamat yang ditampilkan.

## Akun Demo

- Admin: email `admin@smkwikrama.sch.id`
- Password: `password`

Akun dan jadwal contoh dibuat oleh seeder. Ganti password demo sebelum digunakan sungguhan. Font memakai DM Sans (perlu internet); layout dan ikon utama tersedia secara lokal.

## Catatan Cakupan

Spesifikasi menyebut CRUD pengguna, kelas, guru, mapel, dan absensi. ZIP ini mencakup halaman siswa, alur ujian, serta CRUD jadwal admin; CRUD master data dan absensi perlu dikembangkan sebagai tahap berikutnya.
