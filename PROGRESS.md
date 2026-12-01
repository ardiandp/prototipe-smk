# PROGRESS — SIM-SMK

## Status Umum
- Proyek: Laravel 13.44.1, PHP 8.3.28, SQLite (default), Blade, Breeze Auth, AdminLTE theme (dipertahankan)
- Branch: `main`, commit terakhir: `e307087` (first commit)
- Uji coba: `php artisan test` → 41 tests, 92 assertions, **semua lolos**

## Task 0.1 — Repository Inventory (Audit)
- Struktur direktori, versi dependency, konfigurasi database, lokasi AdminLTE telah diinventarisasi.
- Tema AdminLTE (`resources/views/layouts/adminlte.blade.php`, `public/theme`) **tidak diubah/dihapus**.

## P1-003 — Base Layout (DONE)
Deliverable: Blade layout menggunakan AdminLTE yang sudah ada.
Acceptance: halaman test render responsif; tidak ada penggantian theme.

Perubahan yang dilakukan:
- Perbaiki `resources/views/layouts/adminlte.blade.php`:
  - `auth()->user()?->name` (null-safe) untuk menghindari error pada guest
  - Link sidebar `students.index`, `teachers.index`, `classes.index` dibungkus `@if(Route::has(...))` agar tidak crash saat route belum tersedia
  - Struktur HTML diperbaiki (hapus `</ul>` berlebih)
- Halaman test baru: `resources/views/pages/layout-test.blade.php` (mengextends `layouts.adminlte`)
- Route baru: `GET /test-layout` → `view('pages.layout-test')`, nama `test.layout`
- Tes baru: `tests/Feature/BaseLayoutTest.php` (render untuk guest dan user terautentikasi)

## P1-004 — Authentication (DONE)
Deliverable: login/logout dan active-account check.
Acceptance: valid user login; inactive user denied; password hashed.

Perubahan yang dilakukan:
- `app\Http\Controllers\Auth\AuthenticatedSessionController::store` — sudah memeriksa `Auth::user()->active`; akun nonaktif di-logout dan dialihkan ke login dengan pesan error
- `app\Http\Controllers\Auth\RegisteredUserController::store` — password di-hash dengan `Hash::make()`
- `app\Http\Controllers\Auth\AuthenticatedSessionController::destroy` — logout invalidasi session dan regenerate token
- Tes baru pada `tests/Feature/Auth\AuthenticationTest.php`:
  - `test_inactive_user_cannot_login` — user dengan `active=false` ditolak login
  - `test_password_is_hashed_in_database` — password tersimpan dalam bentuk hash, bukan plaintext
  - `test_guest_cannot_access_protected_route` — guest yang mengakses `/dashboard` dialihkan ke `/login`

## Task Terakhir Sebelumnya — Penyelesaian Setup RBAC (DONE)
- 5 migrasi baru menambahkan kolom yang hilang ke tabel RBAC yang sudah ada
- Model baru: `app/Models/Role.php`, `app/Models/Permission.php`
- Perbarui `app/Models/User.php`: relasi `roles()`, `allPermissions()`, method `hasRole()`, `hasPermission()`, `assignRole()`
- Factory: `database/factories/RoleFactory.php`, `database/factories/PermissionFactory.php`
- Seeder: `database/seeders/RolePermissionSeeder.php`
- Tes: `tests/Unit/RbacTest.php`, `tests/Feature/RbacGateTest.php`

## Langkah Selanjutnya (menunggu arahan)
- P1-005 RBAC foundation: roles, permissions, pivots, policies dan role-aware navigation (sudah ada dasarnya, perlu navigasi yang aware permission)
- P1-006 School profile and periods: school profile, academic years and semesters
- Implementasi modul sesuai `TASK_BREAKDOWN` satu per satu, dengan RBAC & validasi sejak awal, factory/seeder dummy, dan tiap task wajib punya uji coba.
