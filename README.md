# RailTrack

RailTrack adalah aplikasi lokal untuk melihat informasi kiriman dan rute kereta. Pelanggan bisa memasukkan nomor resi/BTT atau nomor KA. Pengelola dapat masuk ke panel admin untuk melihat data dan memperbarui status kereta.

Panduan ini ditulis untuk menjalankan proyek di Windows dengan XAMPP. Frontend Laravel bisa dipakai sendiri; backend .NET dijalankan terpisah untuk kebutuhan API data.

Baru pertama kali memakai aplikasi? Lihat [Panduan Pengguna bergambar](docs/user-guide.md) untuk alur pelanggan dan admin.

## Gambaran arsitektur

```text
Pelanggan / Admin
       |
       v
Browser -- halaman + fetch peta --> Laravel (Blade, route, controller)
                                        |                 |
                                        v                 v
                                  MySQL / MariaDB     Feed GPS opsional
                                  (data aplikasi)     (HTTP dari server)

Swagger / klien API --> ASP.NET Core --> MySQL / MariaDB
                         (API data terpisah)
```

Halaman web membaca dan mengubah data lewat Laravel dan model Eloquent. Halaman rute meminta daftar stasiun dari endpoint Laravel `/api/train/route/{nomorKA}`. Pemeriksaan lokasi juga lewat Laravel; bila feed GPS sudah dikonfigurasi, Laravel yang menghubunginya agar token GPS tidak dikirim ke browser.

Backend .NET adalah Web API terpisah dengan dokumentasi Swagger. Ia menyediakan API CRUD untuk data kereta, stasiun, dan susunan rangkaian, dan menggunakan database yang sama secara bawaan. Website Laravel tidak memerlukan backend .NET ini untuk menampilkan halaman utama.

### Peta folder penting

```text
rail-tracking/
├── README.md
├── frontend/rail-tracking-frontend/       # website Laravel
│   ├── app/Http/Controllers/              # logika halaman dan endpoint web
│   ├── app/Http/Middleware/               # pemeriksaan akses, termasuk admin
│   ├── app/Models/                        # User, Shipment, Train, Station
│   ├── app/Console/Commands/              # perintah pengelolaan akun admin
│   ├── routes/web.php                     # URL halaman, admin, dan endpoint peta
│   ├── routes/auth.php                    # URL login, daftar, dan autentikasi
│   ├── resources/views/                   # template Blade untuk customer/admin
│   ├── public/assets/css/                 # stylesheet UI RailTrack
│   ├── resources/js/                      # JavaScript/Vite
│   ├── database/migrations/               # perubahan struktur database Laravel
│   ├── database/laravel.sql               # dump SQL lama; periksa sebelum impor
│   ├── config/database.php                # koneksi database Laravel
│   └── config/services.php                # konfigurasi feed GPS
└── backend/rail-tracking-backend/         # API ASP.NET Core 8
    ├── Controllers/                       # endpoint Train/Station/Stamformation
    ├── Data/                              # Entity Framework DbContext
    ├── Models/                            # bentuk data API
    ├── Filters/                           # pemeriksaan kunci untuk operasi tulis
    ├── Migrations/                        # migrasi Entity Framework
    └── Properties/launchSettings.json     # profil lokal, termasuk port 5069
```

### Contoh alur kode

Saat pelanggan mengirim nomor dari form beranda, Laravel memeriksa apakah itu resi atau nomor KA, lalu mengarahkan ke halaman yang sesuai:

```text
routes/web.php
  POST /home -> HomeController::store
      -> resi ditemukan -> ShipmentController::show -> shipment-tracking.blade.php
      -> KA ditemukan   -> TrainController::showTracking -> tracking.blade.php
```

Bagian yang menangani pencarian ada di `routes/web.php` dan `app/Http/Controllers/HomeController.php`:

```php
Route::post('/home', [HomeController::class, 'store']);

if (Shipment::where('TransactionNumber', $trackingCode)->exists()) {
    return redirect()->route('shipment.show', $trackingCode);
}
```

Untuk mencari implementasi, mulai dari URL di `routes/`, ikuti controller yang menerima request, lalu lihat model untuk query database dan file Blade di `resources/views/` untuk tampilan.

### Isi proyek

| Bagian | Lokasi | Kegunaan |
| --- | --- | --- |
| Website | `frontend/rail-tracking-frontend` | Halaman pelanggan, login, profil, peta rute, direktori stasiun, dan panel admin |
| API | `backend/rail-tracking-backend` | API ASP.NET Core untuk data kereta, stasiun, dan susunan rangkaian |
| Database | MySQL/XAMPP | Menyimpan akun, data kereta, stasiun, dan kiriman |

## Yang perlu dipasang

- XAMPP dengan Apache dan MySQL/MariaDB.
- PHP 8.2 atau lebih baru, Composer, dan ekstensi PHP yang dibutuhkan Laravel.
- Node.js dan npm untuk mengompilasi aset frontend.
- .NET SDK 8 hanya jika ingin menjalankan API .NET.

Di XAMPP Control Panel, nyalakan **MySQL**. Apache diperlukan kalau ingin membuka phpMyAdmin. Laravel sendiri dijalankan dengan `php artisan serve`, tidak harus melalui Apache.

## Menyiapkan database

Konfigurasi Laravel ada di `frontend/rail-tracking-frontend/.env`. Proyek ini menggunakan database MySQL bernama `laravel` dengan konfigurasi bawaan berikut:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

Kalau database-mu memakai nama atau kata sandi lain, ubah nilai tersebut agar sesuai dengan pengaturan MySQL lokal. Jangan menyalin isi `.env` ke Git atau membagikan kunci dan kata sandinya.

Untuk instalasi baru:

1. Buka `http://localhost/phpmyadmin`.
2. Buat database bernama `laravel` dengan collation `utf8mb4_unicode_ci` (atau gunakan nama database yang kamu pilih dan sesuaikan `.env`).
3. Dari folder frontend, jalankan migrasi:

```powershell
cd .\frontend\rail-tracking-frontend
php artisan migrate
```

Migrasi membuat tabel aplikasi yang belum ada. Jika database sudah berisi tabel dari file SQL atau aplikasi lama, buat salinan/backup terlebih dahulu. Periksa struktur tabel sebelum mengimpor dump lain: impor berulang dapat menggandakan atau menimpa data, dan tabel lama mungkin tidak memiliki kolom yang dipakai versi aplikasi ini.

Salinan proyek lama dapat memiliki dump `frontend/rail-tracking-frontend/database/laravel.sql`. Dump itu perlu diperiksa dan dibersihkan sebelum dipakai karena berisi data akun. Untuk database baru, mulai dari database kosong dan jalankan migrasi Laravel. Dump lama tersebut sengaja tidak disertakan dalam salinan repository baru.

## Menjalankan website

Buka PowerShell pertama di folder proyek, lalu:

```powershell
cd .\frontend\rail-tracking-frontend
composer install
Copy-Item .env.example .env   # hanya jika file .env belum ada
php artisan key:generate      # hanya untuk instalasi baru yang belum punya APP_KEY
php artisan migrate
npm install
npm run build
php artisan serve
```

Buka alamat yang ditampilkan Laravel, biasanya:

```text
http://127.0.0.1:8000
```

Untuk pengembangan tampilan dengan Vite, buka PowerShell kedua di folder frontend dan jalankan `npm run dev`. Biarkan terminal itu tetap terbuka selama mengembangkan. Untuk penggunaan biasa, langkah `npm run build` sudah cukup dan Vite tidak perlu berjalan terus.

Splash kereta tampil saat pertama membuka beranda dalam satu tab browser. Setelah dilewati atau selesai, splash tidak mengulang di tab yang sama.

## Menjalankan API .NET (opsional)

Buka PowerShell lain dari folder utama proyek:

```powershell
dotnet run --project .\backend\rail-tracking-backend --launch-profile http
```

Dokumentasi Swagger tersedia di `http://localhost:5069`. API memakai database `laravel` secara bawaan; samakan pengaturan `ConnectionStrings:DefaultConnection` di `backend/rail-tracking-backend/appsettings.json` dengan database lokal.

Endpoint baca API meliputi:

- `GET /api/Train` dan `GET /api/Train/{nomor}`
- `GET /api/Station` dan `GET /api/Station/{kode}`
- `GET /api/Stamformation` dan `GET /api/Stamformation/{id}`

Endpoint `POST`, `PUT`, dan `DELETE` memerlukan kunci admin API. Atur `ApiSecurity:WriteKey` melalui konfigurasi rahasia/environment (misalnya `ApiSecurity__WriteKey`), jangan kosongkan pada server yang dapat diakses orang lain dan jangan taruh kuncinya di browser.

## Cara memakai

### Pelanggan

1. Buka halaman utama dan masukkan nomor resi/BTT atau nomor kereta.
2. Untuk resi yang ditemukan, halaman menampilkan asal, tujuan, status kereta terkait, dan nomor KA jika tersedia.
3. Untuk nomor KA, halaman menampilkan rute dan stasiun yang terdaftar.
4. Buka menu **Stasiun** untuk mencari stasiun dalam data aplikasi.
5. Daftar akun atau masuk hanya diperlukan untuk halaman profil. Pelanggan biasa tidak mendapat akses ke panel admin.

### Admin

1. Buat akun lewat halaman daftar, atau gunakan akun yang sudah ada.
2. Dari folder frontend, beri akun tersebut hak admin berdasarkan email:

```powershell
php artisan railtrack:make-admin nama@email.com
```

3. Keluar lalu masuk kembali. Menu **Admin** akan mengarah ke `/admin`.
4. Panel menyediakan ringkasan serta halaman data kereta, stasiun, dan kiriman. Status dan koordinat kereta dapat diperbarui dari halaman data kereta.

Pendaftaran baru tidak otomatis memberi hak admin. Jangan memakai akun admin bersama-sama atau menyimpan kata sandinya di README.

## Data lokasi dan batasan GPS

Peta rute dibuat dari stasiun dan koordinat yang tersimpan di database. Garis yang menghubungkan stasiun menunjukkan urutan rute, bukan geometri rel yang presisi.

Posisi kereta real-time hanya tersedia jika feed GPS resmi telah disediakan dan dikonfigurasi. Dokumentasi endpoint GPS asli KAI/KALOG belum tersedia di proyek ini. Tanpa feed, halaman menyebut GPS belum tersedia atau menampilkan koordinat tersimpan dengan label bukan live. Mode demo, bila sengaja diaktifkan, adalah simulasi dan bukan lokasi operasional.

Konfigurasi feed berada di `.env` Laravel:

```dotenv
RAIL_GPS_LOCATION_URL=
RAIL_GPS_TOKEN=
RAIL_GPS_API_KEY=
RAIL_GPS_API_KEY_HEADER=X-API-Key
RAIL_GPS_DEMO=false
```

URL feed perlu memakai placeholder `{trainNumber}` dan cocok dengan format response penyedia. Minta dokumentasi, mekanisme akses, dan izin penggunaan data kepada pemilik feed sebelum mengaktifkannya.

## Menutup dan menjalankan ulang

Untuk menghentikan proses, tekan **Ctrl + C** di terminal yang menjalankannya:

- Terminal `php artisan serve` menghentikan website Laravel.
- Terminal `dotnet run` menghentikan API .NET.
- Terminal `npm run dev` menghentikan server aset Vite.

XAMPP MySQL dapat dihentikan dari tombol **Stop** di XAMPP Control Panel setelah aplikasi tidak lagi dipakai.

Jalankan kembali perintah dari bagian yang sesuai di atas. Jika alamat sudah dipakai proses lain, tutup terminal lama atau cek proses yang menggunakan port `8000` (Laravel), `5069` (.NET), atau port Vite yang dicetak di terminal.

## Pemeriksaan proyek

Jalankan dari folder frontend:

```powershell
php artisan test
php artisan view:cache
php artisan view:clear
npm run build
```

## Jika ada masalah

- **Tidak bisa terhubung ke MySQL:** pastikan MySQL XAMPP berstatus aktif dan nama database/user/password pada `.env` benar.
- **Perubahan konfigurasi tidak terbaca:** jalankan `php artisan optimize:clear` dari folder frontend.
- **Halaman gagal dibuka:** pastikan terminal Laravel masih berjalan dan buka URL yang tertulis di terminal.
- **Gagal login ke admin:** akun harus sudah terdaftar dan diberi hak dengan perintah `railtrack:make-admin`.
- **Rute atau stasiun kosong:** periksa apakah data terkait ada di tabel `trains` dan `stations`, dan kode stasiun di rute cocok dengan `StationCode`.
- **Lokasi tidak bergerak:** pastikan feed resmi tersedia. Koordinat tersimpan dan mode demo bukan GPS live.

## Catatan keamanan

`.env`, API key, token feed, kata sandi, dan data GPS operasional bersifat rahasia. Jangan masukkan nilai aslinya ke README, commit, screenshot, atau laporan publik. Untuk penggunaan di luar komputer lokal, atur HTTPS, kredensial database yang kuat, kunci API, logging, dan akses jaringan terlebih dahulu.

## Mengirim proyek ke repository GitHub lain

Folder kerja ini hasil clone dari `Gowys/rail-tracking`. Karena dump SQL lama berisi akun dan hash kata sandi serta sudah ada di riwayat Git, cara aman untuk repo baru adalah menyalin file proyek ke folder baru lalu membuat repository Git baru di sana. Cara ini tidak mengubah `origin` atau branch pada folder kerja saat ini, dan tidak membawa riwayat lama.

1. Buat repository kosong di GitHub, tanpa README, license, atau `.gitignore` yang dibuat otomatis.
2. Buka PowerShell dari folder utama proyek yang sedang kamu pakai. Salin file ke folder sejajar, tanpa `.git`, dependency, build lokal, database dump, dan file rahasia:

```powershell
$source = (Get-Location).Path
$destination = Join-Path (Split-Path $source -Parent) 'rail-tracking-publikasi'
if (Test-Path -LiteralPath $destination) { throw 'Folder tujuan sudah ada. Pilih nama folder lain.' }
New-Item -ItemType Directory -Path $destination | Out-Null
robocopy $source $destination /E /XD .git node_modules vendor bin obj /XF .env .env.testing .env.backup .env.production laravel.sql *.sqlite *.log
if ($LASTEXITCODE -ge 8) { throw 'Penyalinan file belum berhasil. Periksa pesan robocopy.' }
Set-Location $destination
```

3. Buat repository lokal baru, periksa isi yang akan dikirim, lalu commit:

```powershell
git init -b main
git add -A
git status --short
git diff --cached --stat
git diff --cached
git commit -m "Tambahkan proyek RailTrack"
```

Pastikan `.env`, database lokal, dump SQL, `bin/`, `obj/`, `vendor/`, dan `node_modules/` tidak muncul sebagai file untuk dikirim. `.gitignore` di root dan frontend membantu mengecualikan file lokal; tetap periksa daftar sebelum commit. Jangan unggah token, data akun, hash kata sandi, atau data GPS operasional.

4. Hubungkan repository baru dan push:

```powershell
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git remote -v
git push -u origin main
```

Ganti `USERNAME/NAMA-REPO` dengan alamat repository baru. Karena kamu bekerja di folder salinan, remote `origin` pada clone lama tidak berubah. Jika Git meminta identitas commit, atur `git config user.name` dan `git config user.email` terlebih dahulu. Lihat juga [panduan GitHub](https://docs.github.com/en/get-started/git-basics/managing-remote-repositories).
