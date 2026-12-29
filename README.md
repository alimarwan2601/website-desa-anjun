# Website Resmi Desa Anjun

Starter project website Pemerintah Desa Anjun menggunakan Laravel 13, Blade, dan MySQL. Struktur dibuat agar dapat dikembangkan bersama melalui GitHub.

## Fitur yang tersedia

### Website publik
- Beranda dengan sambutan kepala desa, statistik ringkas, sejarah, wilayah, potensi desa, dan berita terbaru.
- Form pengaduan masyarakat dengan nomor tiket, kategori, dan lampiran.
- Daftar berita dan halaman detail berita.
- Navigasi desktop dan navigasi bawah mobile (Beranda, Pengaduan, Berita). Tidak ada menu Belanja.

### Dashboard admin
- Login administrator.
- Ringkasan jumlah berita, pengaduan, dan potensi.
- CRUD berita (judul, ringkasan, isi, foto, tanggal, publikasi).
- Pengelolaan pengaduan (lihat detail, ubah status, catatan admin, hapus).
- CRUD potensi desa.
- Pengelolaan profil, sambutan, visi-misi, statistik, dan informasi SOTK.

## Persyaratan
- PHP 8.3 atau lebih baru dengan ekstensi PDO MySQL, Mbstring, OpenSSL, Fileinfo, Tokenizer, XML, Ctype, dan cURL.
- Composer 2.
- MySQL 8 atau MariaDB yang kompatibel.
- Laragon direkomendasikan untuk Windows.

> Catatan versi: `composer.json` menggunakan `laravel/framework ^13.0`. Pastikan versi PHP dan paket tersedia di lingkungan lokal saat menjalankan `composer install`.

## Instalasi dengan Laragon

1. Ekstrak folder project ke `C:\laragon\www\website-desa-anjun`.
2. Jalankan Laragon, lalu Start All.
3. Buka Terminal Laragon pada folder project.
4. Buat database MySQL bernama `website_desa_anjun` melalui HeidiSQL/phpMyAdmin.
5. Jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

6. Pastikan konfigurasi database pada `.env` sesuai:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=website_desa_anjun
DB_USERNAME=root
DB_PASSWORD=
```

7. Jalankan migrasi dan data awal:

```bash
php artisan migrate --seed
php artisan storage:link
```

8. Jalankan website:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` atau gunakan virtual host Laragon jika sudah dikonfigurasi.

## Login admin awal

- URL: `http://127.0.0.1:8000/admin/login`
- Email: `admin@anjun.desa.id`
- Password: `password`

**WAJIB** ganti password awal sebelum website dipublikasikan. Untuk mengganti sementara melalui terminal: `php artisan tinker`, lalu jalankan `App\Models\User::where('email','admin@anjun.desa.id')->first()->update(['password'=>'PasswordBaruYangKuat123!']);`. Akun ini hanya untuk pengembangan lokal. Jangan gunakan kredensial default pada server produksi.

## Alur kerja GitHub berdua

Satu orang menjadi pemilik repository dan membuat branch `main`. Contoh pembagian:

- Ali: `feature-public-pages` (beranda, pengaduan publik, berita publik, CSS responsif).
- Syauki: `feature-admin-panel` (dashboard admin, CRUD, validasi, pengelolaan data).

Sebelum mulai bekerja:

```bash
git clone URL_REPOSITORY
cd website-desa-anjun
composer install
copy .env.example .env
php artisan key:generate
```

Buat branch masing-masing:

```bash
git checkout -b feature-public-pages
# atau
git checkout -b feature-admin-panel
```

Commit dan push:

```bash
git add .
git commit -m "feat: build public pages"
git push -u origin feature-public-pages
```

Buat Pull Request ke `main`, lakukan review, lalu merge. Jangan commit file `.env`, folder `vendor`, atau data database lokal.

## Data awal yang perlu diverifikasi

Data berikut di-seed dari dokumen Profil Desa Anjun yang diberikan untuk pengembangan awal:
- Luas wilayah: sekitar 97 Ha.
- Jumlah penduduk profil 2025: 4.816 jiwa (2.451 laki-laki dan 2.365 perempuan).
- Email yang tercantum: `desaanjun00@gmail.com`.
- Sejarah, visi, dan misi desa.
- Dua kedusunan: Dusun I dan Dusun II.

Sebelum tayang, konfirmasi ulang seluruh data kepada pemerintah desa. Nama kepala desa, struktur SOTK, data penduduk terbaru, batas wilayah, lokasi wisata, dan status operasional destinasi harus divalidasi. Beberapa konten potensi pada seeder sengaja diberi keterangan konfirmasi agar tidak dianggap sebagai informasi resmi final.

## Keamanan dan hal yang perlu diselesaikan sebelum produksi

1. Ganti password admin default dan buat akun resmi milik pemerintah desa.
2. Pastikan alur tindak lanjut pengaduan disepakati dengan perangkat desa.
3. Lampiran pengaduan disimpan di disk privat; implementasikan endpoint unduh khusus admin sebelum fitur lampiran dipakai di produksi.
4. Terapkan HTTPS, backup database dan file, serta pembatasan akses admin.
5. Jangan publikasikan NIK, nomor KK, alamat personal, atau data individu warga. Tampilkan statistik agregat yang telah disetujui desa.
6. Tambahkan verifikasi/anti-spam dan kebijakan privasi untuk formulir pengaduan sebelum website online.
7. Domain `anjun@desa.id` pada dokumen perlu dikonfirmasi format dan status aktifnya oleh operator desa. Jangan menganggapnya alamat domain yang sudah terdaftar.
8. Cloudflare berfungsi sebagai DNS/proxy/CDN dan lapisan keamanan; Laravel tetap membutuhkan hosting PHP + MySQL. Arahkan DNS ke hosting yang dipilih setelah mendapat akses resmi domain.

## Catatan desain

Desain memakai tipografi Manrope dan DM Sans, palet hijau yang tenang, komposisi editorial, dan navigasi mobile tiga menu. Foto asli desa sebaiknya ditambahkan setelah dokumentasi dan izin publikasi diperoleh. Placeholder visual sengaja digunakan agar tidak memakai foto yang salah atau tidak terverifikasi.
