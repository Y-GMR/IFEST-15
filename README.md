# Platform Web IFEST #15

## Stack

| Layer | Tech | Versi & Catatan |
| :--- | :--- | :--- |
| Backend | Laravel / PHP | Laravel `^12.0` (`12.75.0` terpasang), PHP `^8.2` (teruji di `8.3`) |
| Frontend | Blade, Tailwind CSS, Alpine.js | Tailwind `3.4`, Vite `7.3`, Chart.js (overview admin), Quill (pengumuman) |
| Data Export | Maatwebsite Excel / PhpSpreadsheet | `^3.1` (`3.1.70` terpasang; membutuhkan `ext-gd` dan `ext-zip`) |
| Basis Data | MySQL (produksi) / SQLite (lokal) | Skema migrasi berada di `database/migrations/` |

---

## Struktur Proyek

```text
ifest15/
├── app/
│   ├── Exports/
│   │   ├── Concerns/FormatsSafeExcel.php   # Sanitasi formula Excel & tautan berkas terlindungi
│   │   ├── BaseTeamExport.php              # Struktur ekspor tim bersama & pemformatan lembar
│   │   ├── MucExport.php
│   │   ├── WdcExport.php
│   │   └── WorkshopsExport.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Concerns/
│   │   │   │   ├── HandlesUploads.php          # Penamaan acak CSPRNG (Str::random) & hapus berkas lama
│   │   │   │   └── ManagesTeamOperations.php   # Aturan anggota tim & validasi ketua bersama
│   │   │   ├── Auth/                           # Autentikasi Breeze & rate limiter verifikasi email
│   │   │   ├── AccountController.php           # Dasbor, akun, serta otorisasi unduhan /files/{filename}
│   │   │   ├── AdminController.php             # Ringkasan statistik/grafik, CRUD, status, dan ekspor
│   │   │   ├── AnnouncementController.php      # Pengumuman admin per acara
│   │   │   ├── MerchController.php             # CRUD merchandise pada disk publik
│   │   │   ├── TeamController.php              # Pendaftaran tim, kelola anggota, dan unggah berkas
│   │   │   └── WorkshopController.php          # Pendaftaran workshop dan unggah berkas
│   │   ├── Middleware/AdminMiddleware.php      # Validasi akses admin via User::isAdmin()
│   │   └── Requests/                           # LoginRequest
│   ├── Models/                                 # Announcement, Member, Merch, Team, User, Workshop
│   ├── Notifications/                          # CustomVerifyEmail, CustomResetPassword, StatusUpdated
│   └── Providers/AppServiceProvider.php        # Rate limiter verifikasi email (5 kali/hari/email)
├── bootstrap/                                  # Bootstrap aplikasi, routing & handler exception (app.php)
├── config/
│   └── events.php                              # Jadwal buka/tutup pendaftaran & linimasa acara
├── database/
│   ├── migrations/                             # Tabel users, sessions, cache, jobs, teams, members, workshops, announcements, merchs
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── PreviewSeeder.php                   # Data demo lokal (admin, peserta, tim, pengumuman, merch)
├── public/
│   ├── assets/                                 # Aset gambar statis, ikon, dan ilustrasi acara
│   ├── build/                                  # Hasil kompilasi Vite (diabaikan oleh Git)
│   └── storage -> ../storage/app/public        # Tautan disk publik (gambar merchandise)
├── resources/views/
│   ├── auth/                                   # confirm-password.blade.php
│   ├── components/                             # Komponen UI Blade terpakai ulang
│   ├── emails/                                 # Templat email transaksional
│   ├── errors/                                 # Halaman galat 404 kustom
│   ├── layouts/main.blade.php                  # Kerangka utama halaman publik dan admin
│   ├── pages/                                  # Halaman publik, auth/, participant/, dan admin/
│   └── partials/                               # navbar, nav-admin, nav-participant, footer
├── routes/
│   ├── web.php                                 # Rute publik, rute auth peserta, dan grup rute admin
│   ├── auth.php                                # Rute autentikasi
│   └── console.php
├── storage/
│   ├── app/private/docs/                       # Berkas PDF peserta terlindungi otorisasi (disk local)
│   └── app/public/merch/                       # Gambar produk merchandise (disk public)
└── tests/Feature/
    ├── Auth/                                   # Pengujian login, registrasi, verifikasi, reset kata sandi
    └── SecurityAndCoreTest.php                 # Pengujian rute publik, IDOR, mass assignment, null guard, ekspor
```

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP `>= 8.2` (teruji pada `8.3` dengan `ext-gd`, `ext-zip`, `ext-pdo_sqlite` / `ext-pdo_mysql`, `ext-mbstring`, `ext-openssl`, `ext-fileinfo`, `ext-dom`, `ext-xml`, `ext-xmlreader`, `ext-xmlwriter`, `ext-simplexml`, `ext-iconv`, `ext-zlib`)
- Composer
- Node.js `^20.19.0` atau `>= 22.12.0` dan npm

### Langkah Pemasangan

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
```

Atur koneksi basis data di `.env`:
- **SQLite (pengembangan lokal):** ubah `DB_CONNECTION=sqlite` (hapus/komentari `DB_DATABASE` agar otomatis memakai `database/database.sqlite`, lalu buat berkas kosong `database/database.sqlite`).
- **MySQL (staging/produksi):** gunakan `DB_CONNECTION=mysql` beserta `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

Jalankan migrasi dan tautkan penyimpanan publik (untuk gambar merchandise):

```bash
php artisan migrate
php artisan storage:link
```

Pada Windows tanpa hak Administrator atau Developer Mode, buat *directory junction* sebagai pengganti `storage:link`:

```cmd
mklink /J public\storage storage\app\public
```

### Data Demo & Perintah Harian

Isi akun demo lokal (`admin@ifest15.test` dan `peserta@ifest15.test`, kata sandi `Password123!`) serta contoh tim/acara:

```bash
php artisan db:seed --class=PreviewSeeder
```

Menjalankan server lokal dan *asset watcher*:

```bash
php artisan serve
npm run dev
```

Menjalankan seluruh rangkaian pengujian otomatis:

```bash
php artisan test
```
