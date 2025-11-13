# Task Manager - Aplikasi Manajemen Proyek

Aplikasi manajemen proyek berbasis Laravel untuk mengelola proyek-proyek produksi visual.

## Fitur Utama

### ✅ Dashboard
- Statistik proyek dan tugas real-time
- Proyek terbaru dengan progress bar
- Tugas mendesak dengan deadline
- Aktivitas terbaru dari komentar
- Grafik progress proyek dan distribusi tugas

### ✅ Manajemen Proyek
- Daftar semua proyek dengan filter dan pencarian
- Detail proyek dengan informasi lengkap
- Progress tracking otomatis
- Statistik tugas dalam proyek

### ✅ Manajemen Tugas
- Daftar tugas dengan filter berdasarkan proyek, status, dan prioritas
- Detail tugas dengan komentar
- Progress tracking per tugas
- Prioritas dan deadline management

### ✅ Kalender
- Timeline proyek dan deadline
- Deadline mendatang
- Visualisasi tugas dalam kalender

### ✅ Tim
- Daftar anggota tim
- Performa per anggota tim
- Statistik tugas per anggota
- Aktivitas terbaru tim

### ✅ Laporan & Analisis
- Statistik komprehensif
- Grafik status proyek dan tugas
- Performa tim dalam tabel
- Proyek terbaru

## Teknologi yang Digunakan

- **Backend**: Laravel 10
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: MySQL
- **Charts**: Chart.js
- **Icons**: Font Awesome

## Struktur Database

### Tabel Projects
- `project_id` (Primary Key)
- `nama_proyek`
- `deskripsi`
- `tanggal_mulai`
- `tanggal_selesai`
- `status` (completed, in_progress, pending, delayed)

### Tabel Tasks
- `task_id` (Primary Key)
- `project_id` (Foreign Key)
- `nama_task`
- `deskripsi`
- `assigned_to`
- `task_priority` (high, medium, low)
- `deadline`
- `status` (completed, in_progress, pending, review)

### Tabel Comments
- `comment_id` (Primary Key)
- `user_id` (Foreign Key)
- `task_id` (Foreign Key)
- `content`
- `created_at`, `updated_at`

## Instalasi

1. Clone repository
```bash
git clone <repository-url>
cd task_manager
```

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di file `.env`

5. Jalankan migration dan seeder
```bash
php artisan migrate:fresh --seed
```

6. Build assets
```bash
npm run build
```

7. Jalankan server
```bash
php artisan serve
```

## Data Contoh

Aplikasi sudah dilengkapi dengan data contoh yang mencakup:
- 5 proyek dengan berbagai status
- 15 tugas dengan prioritas berbeda
- Komentar pada tugas prioritas tinggi
- User untuk testing

## Perubahan Terbaru

### ✅ Konversi ke Database-Driven
- Semua halaman sekarang menggunakan data dari database
- Tidak ada lagi data hardcoded/static
- Filter dan pencarian berfungsi penuh
- Progress tracking otomatis

### ✅ Controller yang Diperbaiki
- `DashboardController` - Statistik real-time
- `ProjectController` - CRUD proyek dengan filter
- `TaskController` - CRUD tugas dengan filter
- `CalendarController` - Timeline proyek
- `TeamController` - Manajemen tim
- `ReportController` - Analisis dan laporan

### ✅ View yang Diperbaiki
- Semua view menggunakan data dinamis
- Filter form yang berfungsi
- Progress bar otomatis
- Status badges yang dinamis
- Empty states yang informatif

### ✅ Seeder dan Migration
- Migration yang konsisten
- Seeder untuk data contoh
- Relasi antar tabel yang benar

## Akses Aplikasi

1. Register user baru atau login dengan data default
2. Dashboard akan menampilkan statistik real-time
3. Navigasi ke menu lain untuk mengelola proyek dan tugas
4. Gunakan filter untuk mencari data spesifik

## Kontribusi

Silakan buat pull request untuk kontribusi atau laporkan bug melalui issues.

## Lisensi

MIT License
