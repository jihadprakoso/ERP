# Mini ERP — Laravel 13

Aplikasi **Mini ERP** berbasis Laravel 13 untuk mengelola data operasional perusahaan: karyawan, departemen, penggajian (payroll), dan transaksi penjualan. Dibuat sebagai showcase portofolio dengan arsitektur MVC Laravel, Eloquent ORM, validasi request, dan Blade templating.

## Fitur

| Modul | Kemampuan |
|---|---|
| **Autentikasi** | Login/logout dengan session guard, proteksi CSRF, `session()->regenerate()` setelah login, dan POST logout |
| **Dashboard** | Kartu statistik (total karyawan, departemen, beban gaji bulan berjalan, total penjualan) + tabel data terbaru |
| **Karyawan** | CRUD lengkap (tambah, edit, hapus) dengan relasi ke departemen, validasi email unik |
| **Penggajian** | Generate slip gaji (gaji pokok + tunjangan − potongan = net), ubah status paid/pending, cetak slip, hapus |
| **Penjualan** | CRUD log sales order + perubahan status (pending / processing / completed / cancelled) |

## Persyaratan

- **PHP >= 8.3** — wajib. Laravel 13 memakai sintaks PHP 8.3+ sehingga **PHP 8.2 bawaan XAMPP tidak dapat menjalankan aplikasi ini** (akan muncul `syntax error, unexpected token "{"`).
- Composer (dependency sudah ter-`vendor`, tidak perlu install ulang)
- Node.js (opsional, untuk Vite)

Versi yang terverifikasi: **Laravel Framework 13.15.0** dengan **PHP 8.4.25**.

## Menjalankan

Karena Apache XAMPP memakai PHP 8.2, jalankan aplikasi dengan PHP CLI global (8.4):

```bash
cd ERP
php artisan serve --host=127.0.0.1 --port=8000
```

Lalu buka **http://127.0.0.1:8000**

> Alternatif: gunakan Laravel Herd (PHP 8.4 + Nginx) dengan meng-*park* folder proyek.

## Akun Demo

| Email | Password |
|---|---|
| `admin@erp.com` | `admin` |

## Database

Secara default aplikasi memakai **SQLite** (`DB_CONNECTION=sqlite`, file `database/database.sqlite`) sehingga tidak perlu konfigurasi server database — cocok untuk portofolio yang langsung bisa dijalankan.

Untuk berpindah ke MySQL/MariaDB, ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_erp
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan ulang migrasi:

```bash
php artisan migrate:fresh --seed
```

### Reset data

```bash
php artisan migrate:fresh --seed
```

Seeder (`DatabaseSeeder`) mengisi: 1 user admin, 3 departemen (HR/IT/Marketing), 2 karyawan, 2 record payroll, dan 2 sales order. Semua memakai `updateOrCreate`/`firstOrCreate` sehingga aman dijalankan berulang.

## Struktur

```
ERP/
├── app/
│   ├── Http/Controllers/    # Auth, Dashboard, Employee, Payroll, SalesOrder
│   └── Models/              # User, Department, Employee, Payroll, SalesOrder
├── database/
│   ├── migrations/          # users, cache, jobs, departments, employees, payrolls, sales_orders
│   ├── seeders/             # DatabaseSeeder (data demo)
│   └── database.sqlite      # DB default (SQLite)
├── resources/views/
│   ├── layouts/app.blade.php    # Shell sidebar + tema dark
│   ├── auth/login.blade.php
│   ├── dashboard.blade.php
│   ├── employees/index.blade.php
│   ├── payrolls/index.blade.php
│   ├── payrolls/payslip.blade.php
│   └── sales/index.blade.php
└── routes/web.php
```

## Keamanan

- Semua form POST/PUT/DELETE memakai `@csrf` / `@method` (CSRF protection aktif).
- **Logout hanya menerima POST** — mencegah logout-CSRF lewat link/prefetch.
- Password disimpan dengan `Hash::make()` (BCRYPT) dan diverifikasi via `Auth::attempt()`.
- Seluruh input divalidasi melalui `$request->validate()` dengan aturan tipe, panjang, dan `exists:`/`unique:`.
- Mass assignment terbatas lewat properti `$fillable` di setiap model.
- Output Blade otomatis di-escape (`{{ }}`), mencegah XSS.
- Foreign key `onDelete('cascade')` pada `employees.department_id` dan `payrolls.employee_id`.

## Teknologi

Laravel 13 · PHP 8.4 · SQLite/MySQL · Blade · Bootstrap 5 · Font Awesome 6 · Eloquent ORM
