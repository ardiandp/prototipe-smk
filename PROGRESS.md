# PROGRESS — SIM-SMK

## Status Umum
- Proyek: Laravel 13.44.1, PHP 8.3.28, SQLite (default), Blade, Breeze Auth, AdminLTE theme (dipertahankan)
- Branch: `main`, commit terakhir Phase 0: Task 0.4 — Baseline tests and Git (lihat `git log`)
- Uji coba final Phase 0: `php artisan test` → 44 tests, 110 assertions, **semua lolos**
- Audit Task 0.1: `docs/PROJECT_AUDIT.md`
- Dokumen Phase 0: `docs/ADMINLTE_INTEGRATION.md`, `docs/LOCAL_SETUP.md`, `docs/GIT_BASELINE.md`

## Task 0.1 — Repository Inventory (Audit) — DONE
- Struktur direktori, versi dependency, konfigurasi database, lokasi AdminLTE telah diinventarisasi.
- Versi aktual: Laravel 13.44.1, PHP 8.3.28, Composer 2.10.2, Node 24.16.0, npm 11.13.0, AdminLTE 4.10.1, PHPUnit 12.5.45.
- Tema AdminLTE (`resources/views/layouts/adminlte.blade.php`, `public/theme`) **tidak diubah/dihapus**.
- Baseline test: 41 tests / 92 assertions lolos.
- Temuan utama: Livewire belum terpasang; timezone masih UTC; beberapa path asset AdminLTE tidak ada; P1-006 masih berupa perubahan working tree yang belum ter-commit.
- Status: selesai.

## Task 0.2 — AdminLTE Inspection & Integration (DONE)
Deliverable: `docs/ADMINLTE_INTEGRATION.md`.
Acceptance: halaman uji memakai theme existing; tidak ada theme kedua; asset tidak diduplikasi.

Perubahan:
- `resources/views/layouts/adminlte.blade.php` dikonversi ke struktur AdminLTE 4.10.1.
- Asset rusak/usang dihapus: skin v3, JS demo, duplikasi `adminlte.css`.
- Logout diubah ke form POST + CSRF; layout tetap guest-safe.

Pengujian: `php artisan test --filter=BaseLayoutTest` → 2 tests, 12 assertions, lolos.

## Task 0.3 — SQLite Readiness (DONE)
Deliverable: `docs/LOCAL_SETUP.md`.
Acceptance: koneksi SQLite berhasil; migration kosong dan rollback berhasil; foreign key invalid ditolak; konfigurasi tercatat.

Perubahan:
- `.env.example`: tambah `DB_FOREIGN_KEYS=true`.
- Test baru: `tests/Feature/SqliteReadinessTest.php`.

Verifikasi:
- `php artisan test --filter=SqliteReadinessTest` → 3 tests, 12 assertions, lolos.
- Migrasi + rollback pada `database/database.demo.sqlite` terpisah: 16 migrasi berhasil, rollback berhasil, file demo dihapus.
- `database/database.sqlite` yang berisi data tidak diubah.

## Task 0.4 — Baseline Tests and Git (DONE)
Deliverable: `docs/GIT_BASELINE.md`.
Acceptance: baseline test dicatat; Git status diketahui; tidak ada perubahan tidak terkait yang hilang.

Verifikasi:
- Baseline awal: 41 tests / 92 assertions lolos.
- Final Phase 0: 44 tests / 110 assertions lolos.
- Smoke HTTP `/test-layout`: 200, card dan asset AdminLTE hadir.
- Commit Phase 0 hanya memasukkan deliverable task; perubahan P1-006 sengaja tetap belum ter-commit.

## Phase 0 — SELESAI
Semua task 0.1–0.4 selesai. Konflik Livewire masih menunggu keputusan sebelum Phase 1 dilanjutkan.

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

## Langkah Selanjutnya (menunggu persetujuan)
- Selesaikan konflik PRD vs repository: Livewire belum terpasang dan PRD mengharuskan Blade + Livewire.
- Putuskan apakah Phase 0 audit lanjutan (AdminLTE, SQLite, baseline Git) perlu diselesaikan formal sebelum Phase 1, atau langsung melanjutkan task Phase 1 yang tertunda.
- P1-005 RBAC foundation: roles, permissions, pivots, policies dan role-aware navigation (sudah ada dasarnya, perlu navigasi yang aware permission).
- P1-006 School profile and periods: sudah ada perubahan working tree, tapi belum ter-commit dan belum punya route/test.
- Implementasi modul sesuai `TASK_BREAKDOWN` satu per satu, dengan RBAC & validasi sejak awal, factory/seeder dummy, dan tiap task wajib punya uji coba.
