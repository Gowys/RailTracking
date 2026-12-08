# Panduan Pengguna RailTrack

Panduan ini menunjukkan alur yang biasa dilakukan pelanggan dan admin. Gambar di bawah adalah screenshot dari aplikasi, dengan data demo fiktif. Nomor `DEMO-BDO-CMK-001`, `KA111`, dan akun yang tampak pada gambar hanya dipakai untuk dokumentasi; data itu tidak otomatis ada di database-mu.

## Untuk pelanggan

Pelanggan dapat mencari kiriman dan rute kereta tanpa login. Login dipakai jika ingin membuka dan mengelola profil akun.

### 1. Cari nomor resi atau BTT

Buka halaman utama. Masukkan nomor resi/BTT yang diberikan pengirim, kemudian tekan **Lacak**. Nomor KA juga dapat dimasukkan langsung untuk membuka halaman rutenya.

![Beranda dan kolom pencarian RailTrack](user-guide/images/01-beranda-pelanggan.png)

### 2. Baca informasi kiriman

Halaman hasil menampilkan asal, tujuan, status kereta yang tercatat, serta nomor kereta jika sudah dihubungkan ke kiriman. Pilih **Lihat rute** untuk melihat perjalanan kereta terkait.

Riwayat pemindaian per tahap dan perkiraan waktu tiba hanya dapat ditampilkan jika sumber datanya tersedia. Screenshot ini memakai kiriman demo.

![Informasi kiriman dan status kereta](user-guide/images/02-hasil-lacak-resi.png)

### 3. Lihat rute kereta

Pada halaman rute, peta dan daftar stasiun menunjukkan urutan stasiun yang tercatat. Tombol **Perbarui** meminta data rute dan lokasi kembali. Jika feed GPS belum disediakan, halaman akan menyatakan lokasi belum tersedia; garis pada peta adalah penghubung titik stasiun, bukan bentuk jalur rel.

![Peta rute dan daftar stasiun kereta](user-guide/images/03-rute-kereta.png)

### 4. Cari stasiun

Buka menu **Stasiun**, lalu cari dengan nama atau kode stasiun.

![Direktori stasiun dengan pencarian](user-guide/images/04-daftar-stasiun.png)

### 5. Masuk dan buka profil

Tekan **Masuk** di navigasi. Form yang sama digunakan semua akun; fitur yang muncul setelah masuk mengikuti peran akun. Pelanggan yang belum memiliki akun dapat memilih **Buat akun**.

![Form masuk RailTrack](user-guide/images/05-login-akun.png)

Setelah masuk sebagai pelanggan, buka **Profil** dari navigasi untuk mengubah nama/email, memperbarui kata sandi, atau menghapus akun. Screenshot profil menggunakan akun demo.

![Halaman profil pelanggan](user-guide/images/06-profil-pelanggan.png)

## Untuk admin

Akun admin adalah akun terdaftar yang sudah diberi hak akses admin oleh pengelola proyek. Akun baru tidak otomatis menjadi admin. Jika akunmu belum punya hak admin, minta pengelola menjalankan perintah `php artisan railtrack:make-admin nama@email.com` dari folder frontend.

### 1. Masuk ke panel

Gunakan halaman **Masuk** yang sama seperti pelanggan. Setelah login, akun admin mendapatkan menu **Admin** dan dapat membuka `/admin`.

![Form masuk yang digunakan admin dan pelanggan](user-guide/images/05-login-akun.png)

### 2. Periksa ringkasan operasional

Dashboard merangkum jumlah kereta, stasiun, kiriman, dan status yang tercatat. Bagian ini membantu admin memilih data yang perlu diperiksa.

![Dashboard admin RailTrack](user-guide/images/08-dashboard-admin.png)

### 3. Perbarui status kereta

Buka menu **Kereta**, pilih status yang sesuai, lalu tekan **Simpan perubahan**. Halaman ini juga menerima koordinat yang sudah diverifikasi. Koordinat yang diisi admin adalah catatan manual dan tidak ditampilkan sebagai GPS live.

![Form data dan status kereta untuk admin](user-guide/images/09-data-kereta-admin.png)

### 4. Lihat data stasiun

Menu **Stasiun** menampilkan kode, nama, dan koordinat stasiun. Gunakan pencarian di kanan atas untuk mempersempit daftar.

![Daftar stasiun pada panel admin](user-guide/images/10-data-stasiun-admin.png)

### 5. Cari kiriman

Menu **Kiriman** menampilkan resi/BTT, asal, tujuan, kereta terkait, dan tanggal pencatatan. Gunakan kolom pencarian untuk menemukan resi atau nomor KA.

![Daftar kiriman pada panel admin](user-guide/images/11-data-kiriman-admin.png)

### 6. Keluar

Pilih **Keluar** pada bagian atas panel atau di bagian bawah navigasi samping saat pekerjaan selesai.

## Catatan

- Screenshot dibuat menggunakan data dan akun demo fiktif pada database sementara. Akun dan nomor contoh pada gambar tidak bisa dipakai untuk login ke database lokalmu.
- Nomor resi, data stasiun, dan rute yang dapat ditemukan bergantung pada isi database aplikasi.
- Informasi status berasal dari data yang tersedia. GPS live baru berfungsi jika pemilik feed memberikan API resmi dan integrasinya dikonfigurasi.
- Jika tampilan atau akses berbeda, minta admin proyek memeriksa data, peran akun, serta status server lokal.
