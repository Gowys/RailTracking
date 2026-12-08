# Website RailTrack

Folder ini berisi aplikasi web Laravel: halaman lacak kiriman, peta rute kereta, direktori stasiun, login/profil, dan panel admin.

Untuk panduan alur pengguna beserta screenshot halaman, buka [Panduan Pengguna](../../docs/user-guide.md).

## Struktur dan alur kode

```text
app/Http/Controllers/   Menerima request dan mengatur alur halaman
app/Http/Middleware/    Memeriksa login dan hak akses admin
app/Models/             User, Shipment, Train, Station (akses data lewat Eloquent)
app/Console/Commands/   Perintah untuk memberi hak admin pada akun
routes/web.php          URL halaman, panel admin, dan endpoint peta/GPS
routes/auth.php         URL login, daftar, reset kata sandi
resources/views/        Tampilan Blade: home, tracking, shipment, admin, auth
public/assets/css/      Style antarmuka RailTrack
resources/js/           JavaScript aplikasi dan integrasi Vite
database/migrations/    Pembuatan/penyesuaian tabel aplikasi
config/database.php     Koneksi MySQL/MariaDB
config/services.php     Pengaturan feed GPS
tests/Feature/          Pemeriksaan alur login, admin, resi, stasiun, dan kereta
```

Alur pencarian resi dimulai di `routes/web.php` (`POST /home`), diteruskan ke `HomeController::store`, lalu ke `ShipmentController::show` dan tampilan `resources/views/shipment-tracking.blade.php`. Pencarian nomor KA memakai `TrainController`; daftar stasiun untuk peta diminta dari endpoint Laravel. Model Eloquent membaca data dari MySQL.

Untuk gambaran request/data lengkap, bagian deploy gratis, setup XAMPP, menjalankan atau menghentikan aplikasi, membuat admin, konfigurasi GPS, dan pemecahan masalah, buka [README utama proyek](../../README.md).

## Menjalankan lokal

Pastikan MySQL XAMPP sudah aktif, lalu jalankan dari folder ini:

```powershell
composer install
php artisan migrate
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Tekan **Ctrl + C** di terminal untuk menghentikan server.

## Pemeriksaan

```powershell
php artisan test
npm run build
```
