# PROGRESS — SIM-SMK

## Status Umum
- Proyek: Laravel 13.44.1, PHP 8.3.28, SQLite (default), Blade + Livewire, Breeze Auth, AdminLTE theme (dipertahankan)
- Branch: `main`, commit terakhir selesai: P1-005 — RBAC navigation dan pengelolaan akses (`17f8a70`); P1-006 siap commit.
- Uji coba final terbaru: `php artisan test` → 82 tests, 268 assertions, **semua lolos**
- Audit Task 0.1: `docs/PROJECT_AUDIT.md`
- Dokumen Phase 0: `docs/ADMINLTE_INTEGRATION.md`, `docs/LOCAL_SETUP.md`, `docs/GIT_BASELINE.md`

## Task 0.1 — Repository Inventory (Audit) — DONE
- Struktur direktori, versi dependency, konfigurasi database, lokasi AdminLTE telah diinventarisasi.
- Versi aktual: Laravel 13.44.1, PHP 8.3.28, Composer 2.10.2, Node 24.16.0, npm 11.13.0, AdminLTE 4.10.1, PHPUnit 12.5.45.
- Tema AdminLTE (`resources/views/layouts/adminlte.blade.php`, `public/theme`) **tidak diubah/dihapus**.
- Baseline test: 41 tests / 92 assertions lolos.
- Temuan utama saat audit: Livewire belum terpasang; timezone masih UTC; beberapa path asset AdminLTE tidak ada; P1-006 masih berupa perubahan working tree yang belum ter-commit.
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

## Task 0.5 — Livewire Integration (DONE)
Deliverable: Livewire terpasang, terhubung ke layout AdminLTE, dan memiliki smoke test.
Acceptance: Blade + Livewire berjalan tanpa mengganti theme atau authentication.

Perubahan:
- `livewire/livewire` v4.4.10 ditambahkan ke `composer.json` dan `composer.lock`.
- `resources/views/layouts/adminlte.blade.php`: tambah `@livewireStyles` dan `@livewireScripts`.
- Komponen baru: `app/Livewire/PrototypeStatus.php` + view `livewire.prototype-status`.
- Halaman `/test-layout` menampilkan komponen Livewire.
- Dokumentasi: `docs/LIVEWIRE_INTEGRATION.md`.
- Test baru: `tests/Feature/LivewireIntegrationTest.php`.

Pengujian: `php artisan test --filter='LivewireIntegrationTest|BaseLayoutTest'` → 4 tests, 20 assertions, lolos.

## Phase 0 — SELESAI
Semua task 0.1–0.5 selesai, termasuk resolusi konflik Livewire. Phase 1 dapat dilanjutkan.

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

## P1-005 — RBAC Navigation dan Pengelolaan Akses (DONE)
Deliverable: roles, permissions, pivots, policies, Gate definitions, role-aware navigation, serta halaman pengelolaan user/role/permission.
Acceptance: unauthorized route/action denied even with direct URL.

Perubahan:
- Permission slug/module ditambahkan dan didaftarkan melalui `RolePermissionSeeder`.
- Gate permission-aware didefinisikan di `AppServiceProvider`.
- Sidebar `resources/views/layouts/partials/navigation.blade.php` menjadi permission-aware.
- Controller/view manajemen user, role, permission tersedia.
- Dokumentasi: `docs/RBAC.md`.

Pengujian:
- `php artisan test --filter='RbacGateTest|RbacNavigationTest|RbacManagementTest'` → 24 tests lolos.
- Full suite saat commit P1-005: 59 tests / 166 assertions, lolos.
- Commit: `17f8a70`.

## P1-006 — School Profile and Periods (DONE)
Deliverable: profil sekolah tunggal, tahun ajaran, dan semester dengan RBAC, validasi, factory/seeder dummy, route, UI Blade, dan feature tests.
Acceptance: date validation and active-period rules pass.

Perubahan:
- Model + migration: `SchoolProfile`, `AcademicYear`, `Semester`.
- Factory/seeder dummy untuk profil sekolah, tahun ajaran historis/aktif, dan semester ganjil/genap.
- Route dan controller:
  - `school-profile.show/edit/update`
  - `academic-years.*`
  - `semesters.*`
- View Blade berbasis AdminLTE:
  - `resources/views/school_profiles/*`
  - `resources/views/academic_years/*`
  - `resources/views/semesters/*`
- Navigasi sidebar menambahkan grup **Akademik** serta link **Profil Sekolah** sesuai permission.
- Aturan periode akademik:
  - nama tahun ajaran unik;
  - rentang tanggal tahun ajaran wajib valid dan tidak overlap;
  - hanya satu tahun ajaran aktif;
  - tahun ajaran closed tidak boleh dihapus;
  - tahun ajaran yang memiliki semester tidak boleh dihapus;
  - nama semester unik per tahun ajaran;
  - tanggal semester wajib berada dalam rentang tahun ajaran;
  - semester aktif hanya boleh berada di tahun ajaran aktif;
  - hanya satu semester aktif per tahun ajaran;
  - perubahan periode closed membutuhkan permission `manage-closed-periods`.

Pengujian:
- `php artisan test --filter='SchoolProfileTest|AcademicPeriodTest'` → 23 tests / 87 assertions, lolos.
- `php artisan test --filter='RbacNavigationTest|SchoolProfileTest|AcademicPeriodTest'` → 28 tests / 123 assertions, lolos.
- Full suite: `php artisan test` → 82 tests / 268 assertions, lolos.

## Langkah Selanjutnya
- Commit penyelesaian P1-006.
- Lanjut task berikutnya sesuai `07_PHASE_1_TASK_BREAKDOWN.md`: P1-007 — Student and guardian master.
- Tetap gunakan RBAC & validasi sejak awal, factory/seeder dummy, dan pengujian untuk setiap task.

## P1-007 — Student and Guardian Master (DONE)
Deliverable: CRUD siswa dan wali, relasi many-to-many siswa-wali dengan penanda wali utama, status siswa, serta detail siswa.
Acceptance: NIS unique; NISN optional unique; guardian can link multiple students.

Perubahan:
- Migration baru:
  - `students` (NIS unik, NISN unik nullable, soft delete, status active/graduated/transferred/inactive),
  - `guardians`,
  - `student_guardians` (unique student_id + guardian_id, `relationship`, `is_primary`).
- Model: `Student`, `Guardian`, `StudentGuardian` (pivot dengan cast boolean).
- Policy: `StudentPolicy`, `GuardianPolicy`; permission baru `view/create/update/delete.students` dan `...guardians` terdaftar di Gate dan seeder.
- Controller: `StudentController` (index dengan pencarian NIS/NISN/nama dan filter status, create/store/show/edit/update/deactivate) dan `GuardianController` (CRUD + detail siswa terhubung).
- Route: `students.*` (termasuk `students.deactivate`) dan `guardians.*`.
- View Blade AdminLTE: daftar/detail/form siswa dengan editor relasi wali dinamis, serta daftar/detail/form wali.
- Sidebar grup **Kesiswaan** (Siswa, Wali) berbasis permission dan akses cepat di dashboard.
- Factory + seeder dummy: 12 wali fiktif dan 24 siswa fiktif; tiap siswa terhubung ke 2 wali, dan setiap wali terhubung ke lebih dari satu siswa.
- `DatabaseSeeder` diperbaiki agar seeding DB bersih reproducible (password dan `email_verified_at` pada user demo).

Pengujian:
- `php artisan test --filter='StudentGuardianTest'` → 19 tests / 94 assertions, lolos.
- Full suite: `php artisan test` → 101 tests / 365 assertions, lolos.
- `php artisan migrate:fresh --seed` pada SQLite berhasil; data dummy: 24 siswa, 12 wali, 48 relasi, 12 wali multi-siswa.
- Smoke HTTP (login admin): `/students`, `/students/create`, `/students/{id}`, `/guardians`, `/guardians/create`, `/dashboard` semuanya 200 dan menu Kesiswaan tampil.

## Langkah Selanjutnya
- Commit penyelesaian P1-007.
- Lanjut P1-008 — Teacher master sesuai `07_PHASE_1_TASK_BREAKDOWN.md`.
- Tetap gunakan RBAC & validasi sejak awal, factory/seeder dummy, dan pengujian untuk setiap task.

## P1-008 — Teacher Master (DONE)
Deliverable: CRUD guru dengan nomor pegawai opsional unik, status aktif/nonaktif, relasi akun user opsional, pencarian, filter status, dan detail.
Acceptance: unique employee number when supplied; inactive teacher cannot receive normal assignment.

Perubahan:
- Migration `teachers`: `user_id` unik nullable, `employee_number` unik nullable, `nuptk`, `full_name`, `phone`, `email`, `status`, soft delete.
- Model `Teacher` dengan konstanta `STATUSES`, relasi `user()`, scope `active()`, dan `isAssignable()` sebagai penanda kelayakan penugasan.
- `TeacherPolicy` diaktifkan: permission `view/create/update/delete.teachers`; permission baru terdaftar di Gate dan `RolePermissionSeeder`.
- `TeacherController`: index dengan pencarian nomor pegawai/nama dan filter status, create/store/show/edit/update, serta aksi `deactivate`.
- Route `teachers.*` termasuk `teachers.deactivate`.
- View Blade AdminLTE: daftar, detail (dengan placeholder ringkasan penugasan), form tambah/ubah tanpa field password.
- Sidebar grup **Kepegawaian → Guru** berbasis permission dan akses cepat di dashboard.
- `TeacherFactory` (state `inactive()` dan `withoutEmployeeNumber()`) serta `TeacherSeeder` dengan 18 guru fiktif (16 aktif, 2 nonaktif).

Pengujian:
- `php artisan test --filter='TeacherMasterTest'` → 12 tests / 56 assertions, lolos.
- Full suite: `php artisan test` → 113 tests / 423 assertions, lolos.
- `php artisan migrate:fresh --seed` pada SQLite berhasil; data guru: 18 total, 16 aktif, 2 nonaktif.
- Smoke HTTP (login admin): `/teachers`, `/teachers/create`, `/teachers/{id}`, `/dashboard` semuanya 200 dan menu Kepegawaian tampil.

## Langkah Selanjutnya
- Commit penyelesaian P1-008.
- Lanjut P1-009 — Academic organization sesuai `07_PHASE_1_TASK_BREAKDOWN.md`.
- Tetap gunakan RBAC & validasi sejak awal, factory/seeder dummy, dan pengujian untuk setiap task.
