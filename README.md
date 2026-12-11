# AduWarga — Sistem Pengaduan Warga

**AduWarga** adalah aplikasi web layanan aspirasi dan pengaduan masyarakat berbasis Laravel yang menghubungkan warga secara langsung dengan pimpinan/atasan (administrator) untuk melaporkan keluhan, kerusakan fasilitas umum, maupun permasalahan lingkungan secara cepat, terstruktur, dan transparan.

> **Demo Live:** [https://pengaduan-warga.hfa.my.id/](https://pengaduan-warga.hfa.my.id/)

---

## Fitur Utama

### 1. Halaman Publik
- Menampilkan ringkasan statistik pengaduan secara *real-time* (Total Laporan, Menunggu, Diproses, dan Selesai).
- Alur penanganan laporan yang jelas (3 tahap: Lapor, Verifikasi & Respon Atasan, Selesai).
- Daftar transparansi pengaduan warga terkini.

### 2. Portal Warga (`role: warga`)
- **Autentikasi Mandiri:** Registrasi akun warga (nama lengkap, email, nomor WhatsApp, dan alamat domisili) serta login/logout.
- **Dashboard Pengaduan Warga:** Statistik pengaduan pribadi dan filter berdasarkan status (`pending`, `proses`, `selesai`).
- **Buat Pengaduan Baru:** Formulir pelaporan dilengkapi judul, tanggal kejadian, deskripsi lengkap, serta unggah foto bukti lapangan dengan *live preview*.
- **Pelacakan & Detail Pengaduan:** *Timeline* progres penanganan 3 tahap, pratinjau foto bukti, tanggapan resmi dari atasan, serta fitur pembatalan laporan (selama berstatus *Menunggu*).

### 3. Portal Atasan / Administrator (`role: admin`)
- **Dashboard Pimpinan:** Ringkasan statistik keseluruhan laporan, daftar antrean pengaduan prioritas yang menunggu peninjauan, dan tabel laporan masuk terbaru.
- **Manajemen Semua Pengaduan:** Filter status dan pencarian berdasarkan judul, deskripsi, nama pelapor, email, nomor WhatsApp, maupun alamat.
- **Tindak Lanjut & Respon:** Melihat detail lengkap laporan beserta identitas warga, tombol **Chat WhatsApp** langsung ke pelapor, pembaruan status (`pending` → `proses` → `selesai`), serta pengiriman catatan/tanggapan resmi.

---

## Teknologi yang Digunakan

| Kategori | Teknologi |
| --- | --- |
| **Backend** | PHP `^8.3`, Laravel `^13.17` |
| **Frontend** | Blade Templates, Livewire `^4.4`, Tailwind CSS `^4.0`, Vanilla JavaScript |
| **Asset Bundler** | Vite `^8.0`, `laravel-vite-plugin ^3.1`, `@tailwindcss/vite` |
| **Database** | MySQL / MariaDB atau SQLite (Eloquent ORM & Migrations) |
| **Testing & Quality** | Pest `^5.3`, Laravel Pint `^1.27` |

---

## Struktur Folder Project

Struktur folder mengikuti standar arsitektur MVC resmi Laravel:

```text
pengaduan-warga/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminLaporanController.php   # Logika dashboard & tindak lanjut atasan
│   │   │   ├── AuthController.php           # Login, registrasi warga, dan logout
│   │   │   ├── Controller.php               # Base controller
│   │   │   ├── HomeController.php           # Halaman utama & statistik publik
│   │   │   └── WargaLaporanController.php   # CRUD pengaduan milik warga
│   │   └── Middleware/
│   │       └── EnsureUserRole.php           # Proteksi rute berbasis peran (admin/warga)
│   ├── Models/
│   │   ├── Laporan.php                      # Model laporan pengaduan & helper status
│   │   └── User.php                         # Model pengguna (admin & warga)
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/                               # Inisialisasi framework & registrasi middleware
├── config/                                  # Konfigurasi aplikasi Laravel
├── database/
│   ├── factories/
│   │   ├── LaporanFactory.php               # Data dummy laporan
│   │   └── UserFactory.php                  # Data dummy user (warga & admin)
│   ├── migrations/                          # Skema tabel users, laporans, sessions, cache, jobs
│   └── seeders/
│       ├── DatabaseSeeder.php               # Seeder utama
│       ├── LaporanSeeder.php                # Seeder data contoh laporan
│       └── UserSeeder.php                   # Seeder akun demo admin & warga
├── public/                                  # Entry point aplikasi & aset hasil build
├── resources/
│   ├── css/
│   │   └── app.css                          # Konfigurasi Tailwind CSS v4 & styling dasar
│   ├── js/
│   │   └── app.js                           # Interaksi UI (preview foto & auto-dismiss alert)
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php          # Dashboard atasan/admin
│       │   └── laporan/
│       │       ├── index.blade.php          # Daftar & pencarian semua pengaduan
│       │       └── show.blade.php           # Detail laporan & form tindak lanjut atasan
│       ├── auth/
│       │   ├── login.blade.php              # Halaman masuk
│       │   └── register.blade.php           # Halaman pendaftaran warga
│       ├── layouts/
│       │   └── app.blade.php                # Layout utama aplikasi
│       ├── warga/
│       │   ├── create.blade.php             # Form tambah pengaduan warga
│       │   ├── dashboard.blade.php          # Dashboard riwayat pengaduan warga
│       │   └── show.blade.php               # Detail & timeline status pengaduan warga
│       └── welcome.blade.php                # Halaman beranda publik
├── routes/
│   ├── console.php                          # Rute perintah Artisan
│   └── web.php                              # Definisi rute web (publik, warga, admin)
├── storage/                                 # File unggahan foto pengaduan, cache, dan log
├── tests/
│   ├── Feature/
│   │   ├── ExampleTest.php
│   │   └── PengaduanTest.php                # Pengujian fitur end-to-end (Pest)
│   └── Unit/
│       └── ExampleTest.php
├── .env.example                             # Template konfigurasi environment
├── composer.json                            # Dependensi PHP
├── package.json                             # Dependensi Node.js & skrip Vite
├── vite.config.js                           # Konfigurasi bundler Vite
└── README.md                                # Dokumentasi project
```

---

## Prasyarat

Pastikan perangkat Anda sudah terpasang:
- **PHP** >= 8.3 (dengan ekstensi PDO, Mbstring, OpenSSL, Fileinfo, GD/Imagick)
- **Composer** >= 2.x
- **Node.js** >= 20.x & **NPM**
- **Database** MySQL / MariaDB (atau SQLite untuk pengembangan cepat)

---

## Langkah Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/hammampp36-dot/pengaduan-warga-hammam-260558302018.git
cd pengaduan-warga-hammam-260558302018
```

### 2. Install Dependensi PHP & JavaScript

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`, lalu buat *application key*:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`. Contoh untuk **MySQL**:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduan-warga
DB_USERNAME=root
DB_PASSWORD=
```

*(Atau gunakan `DB_CONNECTION=sqlite` dan pastikan file `database/database.sqlite` tersedia).*

### 4. Migrasi Database & Seeding Data Awal

```bash
php artisan migrate --seed
```

### 5. Hubungkan Symbolic Link Storage

Diperlukan agar foto bukti lapangan yang diunggah warga dapat ditampilkan di browser:

```bash
php artisan storage:link
```

### 6. Build Aset Frontend

Untuk menjalankan secara produksi/stabil tanpa terminal Vite terpisah:

```bash
npm run build
```

*(Atau jalankan `npm run dev` pada terminal terpisah selama proses pengembangan aktif).*

### 7. Jalankan Server Aplikasi

```bash
php artisan serve
```

Buka browser dan akses alamat berikut:

```text
http://127.0.0.1:8000
```

*(Jika menggunakan Laravel Herd, aplikasi juga otomatis dapat diakses melalui `http://pengaduan-warga.test`).*

---

## Akun Uji Coba (Hasil Seeder)

Setelah menjalankan `php artisan migrate --seed`, akun berikut dapat langsung digunakan untuk login:

| Peran | Email | Password | Hak Akses |
| --- | --- | --- | --- |
| **Atasan / Admin** | `admin@gmail.com` | `password` | Dashboard atasan, kelola semua laporan, ubah status & beri tanggapan |
| **Warga Pelapor** | `warga@gmail.com` | `password` | Buat pengaduan, unggah foto bukti, dan pantau status & tanggapan |

---

## Menjalankan Pengujian (Testing)

Project ini dilengkapi pengujian otomatis menggunakan **Pest**. Jalankan perintah berikut untuk memverifikasi seluruh fitur berjalan tanpa error:

```bash
php artisan test
```

Untuk memeriksa dan merapikan standar gaya penulisan kode PHP (Laravel Pint):

```bash
vendor/bin/pint
```

---

## Lisensi

Project ini bersifat *open-source* dan dirilis di bawah [MIT License](https://opensource.org/licenses/MIT).
