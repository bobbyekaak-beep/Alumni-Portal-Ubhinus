# Alumni-Portal-Ubhinus
Alumni Portal UBHINUS adalah aplikasi web berbasis Laravel untuk mengelola data alumni. Fiturnya mencakup CRUD alumni, pencarian, unggah foto, verifikasi data oleh petugas, autentikasi manual (login, register, logout), dan pembatasan akses berdasarkan role (admin, petugas, alumni) dengan middleware.
<div align="center">

# Alumni Portal UBHINUS

**Platform pengelolaan dan direktori alumni berbasis web untuk UBHINUS**

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?logo=vite&logoColor=white)](https://vite.dev)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)

</div>

---

## Tentang Proyek

**Alumni Portal UBHINUS** adalah aplikasi web untuk menampilkan direktori alumni dan mendukung pengelolaan data alumni secara terpusat. Aplikasi menyediakan halaman publik, autentikasi pengguna, pembatasan akses berdasarkan peran (*Role-Based Access Control/RBAC*), pengelolaan data alumni, verifikasi data, serta pengelolaan peran pengguna.

Proyek ini dikembangkan sebagai **Capstone Project 1** menggunakan Laravel 12. Antarmuka dibangun dengan Blade dan aset frontend dikelola menggunakan Vite serta Tailwind CSS.

## Fitur Utama

### 1. Halaman publik
- Halaman beranda yang menampilkan ringkasan data alumni dan informasi kampus.
- Direktori alumni dengan pencarian berdasarkan nama, NIM, atau program studi.
- Penyaringan direktori berdasarkan program studi dan tahun angkatan.
- Halaman profil alumni.
- Data yang belum terverifikasi tidak ditampilkan pada direktori publik.

### 2. Autentikasi
- Registrasi akun baru.
- Login dengan email dan kata sandi.
- Logout dan pengelolaan sesi autentikasi.
- Kata sandi disimpan dalam bentuk hash.
- Akun yang mendaftar melalui formulir registrasi diberi peran `alumni` secara otomatis.
- Pembatasan percobaan login melalui middleware `throttle`.

### 3. Dashboard staf
- Ringkasan jumlah data alumni, data terverifikasi, dan data yang menunggu verifikasi.
- Ringkasan perubahan data alumni dalam enam bulan terakhir.
- Halaman pengelolaan data alumni.

### 4. Pengelolaan data alumni (CRUD)
- Menambahkan, melihat, dan memperbarui data alumni.
- Menghapus data alumni oleh administrator.
- Memverifikasi data alumni.
- Mengunggah foto alumni dengan validasi tipe dan ukuran berkas.
- Mencari dan menyaring data berdasarkan kata kunci atau status.
- Validasi NIM unik, email, nomor telepon, program studi, tahun angkatan, dan status.
- Data alumni menggunakan NIM sebagai kunci untuk URL profil.

### 5. Pengelolaan pengguna dan hak akses
- Administrator dapat melihat daftar pengguna dan mengubah peran pengguna.
- Middleware `role` memeriksa hak akses untuk rute yang dilindungi.
- Administrator tidak dapat mengubah perannya sendiri melalui halaman pengelolaan pengguna.
- Pengguna tanpa hak akses akan ditolak dari area staf.

## Peran dan Hak Akses

| Fitur | Admin | Petugas | Alumni |
|---|:---:|:---:|:---:|
| Melihat beranda dan direktori publik | Ya | Ya | Ya |
| Melihat profil alumni terverifikasi | Ya | Ya | Ya |
| Mengakses dashboard staf | Ya | Ya | Tidak |
| Menambah dan mengubah data alumni | Ya | Ya | Tidak |
| Memverifikasi data alumni | Ya | Ya | Tidak |
| Menghapus data alumni | Ya | Tidak | Tidak |
| Melihat dan mengubah peran pengguna | Ya | Tidak | Tidak |

Hak akses diterapkan pada rute melalui middleware autentikasi dan middleware `role`, bukan hanya dengan menyembunyikan elemen antarmuka.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2+ dan Laravel 12 |
| Tampilan | Blade templates |
| Frontend tooling | Vite 7 dan Tailwind CSS 4 |
| Database bawaan konfigurasi proyek | SQLite |
| Autentikasi dan sesi | Laravel Authentication dan session |
| Pengujian | PHPUnit melalui Laravel test runner |

> Konfigurasi database dapat disesuaikan melalui berkas `.env`. Jangan memasukkan `.env` yang berisi konfigurasi lokal atau rahasia ke repository.

## Struktur Direktori

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AlumniController.php      # Direktori, detail, CRUD, dan verifikasi alumni
│   │   ├── AuthController.php       # Registrasi, login, dan logout
│   │   ├── DashboardController.php  # Ringkasan dashboard staf
│   │   ├── PageController.php       # Data untuk halaman beranda
│   │   └── UserController.php       # Pengelolaan pengguna dan peran
│   └── Middleware/
│       └── CheckRole.php            # Pemeriksaan peran pengguna
├── Models/
│   ├── Alumni.php                   # Model data alumni dan query direktori
│   └── User.php                     # Model pengguna dan pemeriksaan peran

database/
├── migrations/                      # Skema tabel users dan alumni serta tabel Laravel
├── seeders/DatabaseSeeder.php       # Data contoh dan akun demo lokal
└── factories/                       # Factory untuk kebutuhan pengujian

resources/
├── views/
│   ├── auth/                        # Form login dan registrasi
│   ├── kelola/                      # Form dan daftar pengelolaan alumni
│   ├── pengguna/                    # Pengelolaan pengguna dan peran
│   ├── partials/                    # Komponen navigasi, footer, logo, dan notifikasi
│   ├── layouts/                     # Layout utama
│   ├── dashboard.blade.php          # Dashboard staf
│   ├── direktori.blade.php          # Direktori publik
│   ├── profil.blade.php             # Profil alumni
│   └── home.blade.php               # Beranda
├── css/                             # Sumber CSS
└── js/                              # Sumber JavaScript

public/
├── css/ dan js/                     # Aset publik
├── images/                          # Gambar kampus dan aset visual
└── foto/                            # Lokasi foto alumni yang diunggah

routes/web.php                       # Definisi endpoint web
bootstrap/app.php                   # Registrasi middleware role
 tests/                              # Pengujian fitur dan unit
```

## Persyaratan

- PHP **8.2 atau lebih baru**.
- Composer.
- Node.js dan npm jika ingin membangun aset frontend.
- Ekstensi PHP yang dibutuhkan Laravel, termasuk `pdo_sqlite`, `mbstring`, dan `fileinfo` jika menggunakan SQLite.
- Git untuk mengambil dan mengelola kode sumber.

Pada Windows, PHP dapat disediakan melalui Laragon atau XAMPP. Pastikan perintah `php`, `composer`, `node`, dan `npm` dapat dijalankan dari terminal sesuai kebutuhan.

## Instalasi dan Menjalankan Proyek

### 1. Ambil kode sumber

```bash
git clone https://github.com/bobbyekaak-beep/Alumni-Portal-Ubhinus.git
cd Alumni-Portal-Ubhinus
```

Jika nama repository di GitHub berbeda kapitalisasi atau kamu sudah memiliki folder proyek, gunakan URL dan nama folder yang sesuai.

### 2. Pasang dependensi PHP

```bash
composer install
```

### 3. Siapkan konfigurasi lingkungan

Salin `.env.example` menjadi `.env`.

Windows Command Prompt:

```bat
copy .env.example .env
```

PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Siapkan SQLite

Pastikan ekstensi `pdo_sqlite` aktif. Jika berkas database belum ada, buat berkas kosong `database/database.sqlite`.

Windows PowerShell:

```powershell
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
```

Linux/macOS:

```bash
touch database/database.sqlite
```

Di `.env`, gunakan koneksi SQLite dan driver lokal yang sesuai untuk instalasi baru. Konfigurasi yang tidak membutuhkan tabel sesi database adalah:

```dotenv
DB_CONNECTION=sqlite
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Jika kamu mengubah nilai konfigurasi, jalankan `php artisan config:clear` setelahnya.

### 5. Jalankan migrasi dan data contoh

```bash
php artisan migrate --seed
```

Perintah `--seed` membuat data alumni contoh dan tiga akun demo lokal melalui `DatabaseSeeder`. Jangan gunakan kredensial demo untuk deployment publik atau produksi.

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Buka alamat yang ditampilkan di terminal, biasanya `http://127.0.0.1:8000`.

### 7. (Opsional) Jalankan aset frontend

Untuk pengembangan frontend:

```bash
npm install
npm run dev
```

Untuk membangun aset produksi:

```bash
npm run build
```

## Akun Demo Lokal

Akun berikut ditetapkan oleh `DatabaseSeeder` untuk pengujian lokal setelah menjalankan `php artisan migrate --seed`.

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@ubhinus.test` | `admin123` |
| Petugas | `petugas@ubhinus.test` | `petugas123` |
| Alumni | `alumni@ubhinus.test` | `alumni123` |

**Peringatan keamanan:** akun dan kata sandi ini hanya untuk lingkungan pengembangan lokal. Jangan gunakan data atau kata sandi demo pada server produksi. Jika repository bersifat publik, pastikan akun demo tidak memiliki akses ke layanan atau data nyata.

## Endpoint Utama

| Metode | Endpoint | Kegunaan | Akses |
|---|---|---|---|
| GET | `/` | Beranda | Publik |
| GET | `/tentang` | Arah ke bagian tentang di beranda | Publik |
| GET | `/informasi` | Arah ke bagian informasi di beranda | Publik |
| GET | `/kontak` | Arah ke bagian kontak di beranda | Publik |
| GET | `/direktori-alumni` | Direktori, pencarian, dan filter alumni | Publik |
| GET | `/direktori-alumni/{alumni}` | Profil alumni berdasarkan NIM | Publik, dengan aturan verifikasi |
| GET/POST | `/login` | Form dan proses login | Tamu |
| GET/POST | `/register` | Form dan proses registrasi | Tamu |
| POST | `/logout` | Keluar dari akun | Pengguna login |
| GET | `/dashboard` | Dashboard staf | Admin, petugas |
| GET | `/kelola/alumni` | Daftar pengelolaan alumni | Admin, petugas |
| GET/POST | `/kelola/alumni/tambah` dan `/kelola/alumni` | Form dan proses penambahan alumni | Admin, petugas |
| GET/PUT | `/kelola/alumni/{alumni}/edit` dan `/kelola/alumni/{alumni}` | Form dan proses pembaruan alumni | Admin, petugas |
| PATCH | `/kelola/alumni/{alumni}/verifikasi` | Verifikasi data alumni | Admin, petugas |
| DELETE | `/kelola/alumni/{alumni}` | Menghapus data alumni | Admin |
| GET | `/kelola/pengguna` | Daftar pengguna dan peran | Admin |
| PATCH | `/kelola/pengguna/{user}` | Mengubah peran pengguna | Admin |

## Pengujian

Jalankan pengujian otomatis dengan:

```bash
php artisan test
```

Pengujian fitur mencakup halaman publik, registrasi dan login, pembatasan akses berdasarkan peran, operasi CRUD alumni, validasi masukan, unggah foto, verifikasi data, pencarian/filter direktori, serta escaping keluaran HTML.

## Keamanan dan Pengelolaan Data

- `.env` berisi konfigurasi lokal dan kemungkinan rahasia; jangan commit berkas tersebut.
- Database SQLite lokal, foto unggahan yang berisi data pribadi, sesi, cache, log, dan hasil build lokal sebaiknya tidak dimasukkan ke repository.
- Gunakan `.env.example` hanya sebagai templat konfigurasi tanpa nilai rahasia.
- Akun demo dan data seeder ditujukan untuk pengembangan/pengujian, bukan data produksi.
- Sebelum deployment, tinjau validasi, otorisasi, konfigurasi debug, pengelolaan kata sandi, backup, dan kebijakan privasi data alumni.

## Status Proyek

Proyek ini merupakan aplikasi akademik yang mencakup alur dasar direktori alumni, autentikasi, CRUD, verifikasi, dan RBAC. README ini mendokumentasikan struktur serta perilaku yang terlihat pada kode sumber; fitur yang belum ada di kode tidak dianggap tersedia.
