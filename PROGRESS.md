# PROGRESS — SIM-SMK

## Status Umum
- Proyek: Laravel 13.44.1, PHP 8.3.28, SQLite (default), Blade, Breeze Auth, AdminLTE theme (dipertahankan)
- Branch: `main`, commit terakhir: `e307087` (first commit)
- Uji coba: `php artisan test` → 36 tests, 76 assertions, **semua lolos**

## Task 0.1 — Repository Inventory (Audit)
- Struktur direktori, versi dependency, konfigurasi database, lokasi AdminLTE telah diinventarisasi.
- Tema AdminLTE (`resources/views/layouts/adminlte.blade.php`, `public/theme`) **tidak diubah/dihapus**.

## Task Terakhir — Penyelesaian Setup RBAC (DONE)
Masalah yang ditemukan: migrasi RBAC sudah dibuat & dijalankan, tapi tabel hanya memiliki `id` + timestamps (kolom penting hilang); belum ada model `Role`/`Permission`; `User` belum punya `hasRole()`/`hasPermission()`; belum ada seeder/tes.

Perubahan yang dilakukan:
- 5 migrasi baru menambahkan kolom yang hilang ke tabel yang sudah ada:
  - `permissions`: `name`, `guard_name`, `description`
  - `roles`: `name`, `guard_name`, `description`
  - `role_user`: `user_id`, `role_id` (+ foreign key & unique)
  - `permission_role`: `permission_id`, `role_id` (+ foreign key & unique)
  - `users`: `active` (boolean default true)
- Model baru: `app/Models/Role.php`, `app/Models/Permission.php`
- Perbarui `app/Models/User.php`: relasi `roles()`, `allPermissions()`, method `hasRole()`, `hasPermission()`, `assignRole()`
- Factory baru: `database/factories/RoleFactory.php`, `database/factories/PermissionFactory.php`
- Seeder baru: `database/seeders/RolePermissionSeeder.php` (role admin/principal, permission view/create/update/delete, assign admin ke user tes)
- Perbarui `database/seeders/DatabaseSeeder.php`: memanggil `RolePermissionSeeder`
- Tes baru:
  - `tests/Unit/RbacTest.php` (hasRole, hasPermission, role-permission, unique permissions)
  - `tests/Feature/RbacGateTest.php` (Gate viewAny/view/update/delete untuk admin/principal/user biasa)
- Hasil uji: **36 tests / 76 assertions / semua lolos**

## Langkah Selanjutnya (menunggu arahan)
- Implementasi modul sesuai `TASK_BREAKDOWN` satu per satu, dengan RBAC & validasi sejak awal, factory/seeder dummy, dan tiap task wajib punya uji coba.

