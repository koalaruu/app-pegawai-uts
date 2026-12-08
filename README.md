# Sistem Manajemen Kepegawaian (HRIS)

Aplikasi web **Manajemen Kepegawaian** berbasis **Laravel 12** dan antarmuka dashboard **Stisla (Bootstrap 5)**. Dikembangkan untuk mengelola data master pegawai, struktur organisasi, penggajian, absensi harian, serta hak akses pengguna berbasis peran.

## Fitur Utama

- **Autentikasi & Profil Pengguna**: Login/register, pembaruan data profil, dan ubah password.
- **Manajemen Pegawai (`/employees`)**: CRUD data pegawai lengkap.
- **Manajemen Departemen (`/departments`)**: Pengelolaan unit/departemen perusahaan.
- **Manajemen Jabatan (`/positions`)**: Pengelolaan daftar posisi/jabatan pegawai.
- **Manajemen Penggajian (`/salaries`)**: Pencatatan dan pengelolaan data gaji pegawai.
- **Absensi Harian (`/attendances`)**: Pencatatan kehadiran lengkap dengan fitur **Clock-In** dan **Clock-Out**.
- **Manajemen Hak Akses (`/hakakses`)**: Pengaturan peran pengguna khusus *superadmin* dengan proteksi middleware.

## Tech Stack

- **Backend**: PHP 8.2+, Laravel 12, Laravel UI
- **Frontend**: Blade Template, Stisla Admin Template, Bootstrap 5.3, Sass, Axios
- **Build Tool**: Vite 7

## Cara Menjalankan di Lokal

### Prasyarat
- PHP 8.2+ dan Composer
- Node.js 18+ dan npm
- Database (MySQL / MariaDB / SQLite)

### Langkah Instalasi

1. Clone repositori:
   ```bash
   git clone https://github.com/koalaruu/app-pegawai-uts.git
   cd app-pegawai-uts
   ```

2. Pasang dependensi backend dan frontend:
   ```bash
   composer install
   npm install
   ```

3. Buat file konfigurasi environment dan *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Sesuaikan konfigurasi koneksi database di file `.env`, lalu jalankan migrasi:
   ```bash
   php artisan migrate
   ```

5. Build aset frontend dan jalankan server lokal:
   ```bash
   npm run build
   php artisan serve
   ```

6. Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

*Catatan: Proyek ini dikembangkan sebagai tugas akademik (UTS) di Politeknik Elektronika Negeri Surabaya (PENS).*
