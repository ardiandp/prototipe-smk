# PROJECT_AUDIT — SIM-SMK

- Tanggal audit: 2026-12-02
- Task: `Task 0.1 — Repository Inventory`
- Status: Selesai
- Branch: `main`
- Commit audit: lihat `PROGRESS.md`
- Catatan: audit ini **tidak mengubah source code**. Perubahan source yang sudah ada di working tree diperlakukan sebagai pekerjaan pengguna dan tidak ditimpa.

## 1. Ringkasan

Repository sudah berisi fondasi Laravel 13 + Breeze + AdminLTE, bukan project kosong. Fitur yang sudah ter-commit meliputi authentication, base layout berbasis AdminLTE, dan fondasi RBAC. Terdapat pekerjaan P1-006 (profil sekolah, tahun ajaran, semester) yang **belum ter-commit** di working tree.

Temuan penting:

| Area | Kondisi aktual |
|---|---|
| Backend | Laravel 13.44.1 |
| PHP CLI | 8.3.28 (tidak ada di PATH; akses via `C:\laragon\bin\php\8.3.28\php.exe`) |
| Composer | 2.10.2 (tidak ada di PATH; akses via `C:\laragon\bin\composer\composer.phar`) |
| Database | SQLite, `database/database.sqlite`, foreign key constraint aktif |
| UI | Blade + Breeze + Alpine; **Livewire belum terpasang** |
| Theme | AdminLTE 4.10.1 di `public/theme/adminlte` |
| Build asset | Vite 8; manifest ada di `public/build/manifest.json`, folder `public/build` di-gitignore |
| Testing | PHPUnit 12.5.45; 41 tests / 92 assertions lolos |

## 2. Versi runtime dan toolchain

| Komponen | Versi aktual | Keterangan |
|---|---:|---|
| PHP | 8.3.28 | `PHP 8.3.28 (cli) ... ZTS Visual C++ 2019 x64` |
| Composer | 2.10.2 | Dijalankan lewat `composer.phar` dengan PHP eksplisit |
| Laravel Framework | 13.44.1 | `php artisan --version` |
| Node.js | 24.16.0 | |
| npm | 11.13.0 | |
| AdminLTE | 4.10.1 | `public/theme/adminlte/package.json` |
| PHPUnit | 12.5.45 | `composer show --direct` |
| Vite | 8.x | `package.json` (`^8.0.0`) |

Perintah yang digunakan pada mesin ini:

```powershell
$php = 'C:\laragon\bin\php\8.3.28\php.exe'

& $php artisan --version
& $php artisan test
& $php 'C:\laragon\bin\composer\composer.phar' show --direct
```

`php` dan `composer` belum dikenali langsung di PATH PowerShell. Untuk dokumentasi setup lokal, gunakan path eksplisit atau tambahkan keduanya ke PATH sesuai kebijakan lokal.

## 3. Dependency Composer

Dari `composer.json` dan `composer.lock` (versi terpasang):

| Package | Constraint | Terpasang | Peran |
|---|---:|---:|---|
| `php` | `^8.3` | 8.3.28 | Runtime |
| `laravel/framework` | `^13.17` | 13.44.1 | Framework |
| `laravel/tinker` | `^3.0` | 3.2.0 | REPL |
| `laravel/breeze` | `^2.4` | 2.4.2 | Auth scaffolding |
| `laravel/pail` | `^1.2.5` | 1.3.0 | Log tailing |
| `laravel/pao` | `^1.0.6` | 1.1.6 | Output test agent-friendly |
| `laravel/pint` | `^1.27` | 1.32.3 | Formatter |
| `fakerphp/faker` | `^1.23` | 1.24.1 | Dummy data |
| `mockery/mockery` | `^1.6` | 1.6.15 | Test mock |
| `nunomaduro/collision` | `^8.6` | 8.9.6 | CLI error handling |
| `phpunit/phpunit` | `^12.5.12` | 12.5.45 | Testing |

Tidak ditemukan `livewire/livewire` di `composer.json` maupun `composer.lock`.

## 4. Dependency npm

Dari `package.json`:

| Package | Constraint | Peran |
|---|---:|---|
| `vite` | `^8.0.0` | Asset build |
| `laravel-vite-plugin` | `^3.1` | Integrasi Vite-Laravel |
| `tailwindcss` | `^3.1.0` | CSS utilities |
| `@tailwindcss/forms` | `^0.5.2` | Form styling |
| `@tailwindcss/vite` | `^4.0.0` | Plugin Tailwind v4 (terdaftar, belum dipakai di `vite.config.js`) |
| `autoprefixer` | `^10.4.2` | PostCSS |
| `postcss` | `^8.4.31` | PostCSS |
| `alpinejs` | `^3.4.2` | Interaktivitas ringan |
| `concurrently` | `^10.0.3` | Menjalankan proses paralel |
| `@laravel/multiplex` | `^0.4.1` | Optional dependency |

`vite.config.js` hanya mendaftarkan input `resources/css/app.css` dan `resources/js/app.js`.

## 5. Struktur direktori

### 5.1 `app/`

- `Http/Controllers/Auth/` — Breeze auth controllers.
- `Http/Controllers/ProfileController.php` — profil pengguna.
- `Http/Controllers/SchoolProfileController.php`, `AcademicYearController.php`, `SemesterController.php` — **untracked**, bagian dari P1-006 yang sedang berjalan.
- `Models/User.php`, `Role.php`, `Permission.php` — sudah ter-commit.
- `Models/SchoolProfile.php`, `AcademicYear.php`, `Semester.php` — **untracked**, P1-006.
- `Policies/UserPolicy.php`, `StudentPolicy.php`, `TeacherPolicy.php` — fondasi policy.
- `Providers/AppServiceProvider.php` — berisi Gate untuk RBAC dan period management; **modified** oleh P1-006.
- `View/Components/AppLayout.php`, `GuestLayout.php` — komponen Breeze.

### 5.2 `routes/`

- `web.php` — 21 route aktif: welcome, dashboard, test-layout, profile, auth Breeze.
- `auth.php` — route auth Breeze.
- `console.php` — Artisan command routing.

Belum ada route untuk school profile, academic year, semester, student, teacher, class, dll.

### 5.3 `resources/`

- `views/layouts/adminlte.blade.php` — layout AdminLTE yang dipakai halaman uji.
- `views/layouts/app.blade.php`, `guest.blade.php`, `navigation.blade.php` — layout Breeze.
- `views/pages/layout-test.blade.php` — halaman smoke test layout.
- `views/auth/*`, `views/profile/*`, `views/components/*` — Breeze.
- `css/app.css` — entry Tailwind.
- `js/app.js` — entry JS Alpine.

### 5.4 `public/`

- `theme/adminlte/` — theme existing, jangan ditimpa.
- `build/manifest.json` — output Vite; folder `public/build` diabaikan Git sehingga harus di-build ulang di clone bersih.
- `index.php`, `.htaccess`, `favicon.ico`, `robots.txt`.

### 5.5 `database/`

- SQLite: `database/database.sqlite` (diabaikan oleh `database/.gitignore`).
- Migrasi sudah ter-commit:
  - `0001_01_01_000000_create_users_table.php`
  - `0001_01_01_000001_create_cache_table.php`
  - `0001_01_01_000002_create_jobs_table.php`
  - `2026_12_01_092553_add_active_to_users_table.php` (no-op)
  - `2026_12_01_094904_create_permissions_table.php`
  - `2026_12_01_095006_create_roles_table.php`
  - `2026_12_01_095030_create_role_user_table.php`
  - `2026_12_01_095034_create_permission_role_table.php`
  - `2026_12_01_100000_add_columns_to_permissions_table.php`
  - `2026_12_01_100001_add_columns_to_roles_table.php`
  - `2026_12_01_100002_add_columns_to_role_user_table.php`
  - `2026_12_01_100003_add_columns_to_permission_role_table.php`
  - `2026_12_01_100004_add_active_to_users_table.php`
- Migrasi **untracked** P1-006:
  - `2026_12_01_110000_create_school_profiles_table.php`
  - `2026_12_01_110001_create_academic_years_table.php`
  - `2026_12_01_110002_create_semesters_table.php`
- Factories: `UserFactory`, `RoleFactory`, `PermissionFactory`, plus **untracked** `SchoolProfileFactory`, `AcademicYearFactory`, `SemesterFactory`.
- Seeders: `DatabaseSeeder` (**modified**), `RolePermissionSeeder`, plus **untracked** `SchoolProfileSeeder`, `AcademicYearSeeder`, `SemesterSeeder`.

### 5.6 `tests/`

- `Unit/ExampleTest.php`, `Unit/RbacTest.php`
- `Feature/ExampleTest.php`, `Feature/BaseLayoutTest.php`, `Feature/ProfileTest.php`, `Feature/RbacGateTest.php`
- `Feature/Auth/*` dari Breeze + tambahan test authentication.

Belum ada feature test untuk school profile, academic year, semester, siswa, guru, enrollment, jadwal, atau absensi.

## 6. Konfigurasi database

Sumber: `.env`, `.env.example`, `config/database.php`, `phpunit.xml`.

| Pengaturan | Nilai |
|---|---|
| `DB_CONNECTION` | `sqlite` |
| `DB_DATABASE` | default `database/database.sqlite` |
| `foreign_key_constraints` | `true` via `env('DB_FOREIGN_KEYS', true)` |
| Test DB | `:memory:` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| Timezone aplikasi | `UTC` (PRD meminta `Asia/Jakarta`) |

Ekstensi PHP yang relevan aktif: `pdo_sqlite`, `sqlite3`, `openssl`, `mbstring`, `curl`, `dom`, `fileinfo`, `gd`, `zip`, `xml`.

## 7. Peta AdminLTE

### 7.1 Lokasi dan versi

- Root theme: `public/theme/adminlte/`
- Versi: `4.10.1` (`public/theme/adminlte/package.json`)
- Layout Blade: `resources/views/layouts/adminlte.blade.php`
- Halaman uji: `GET /test-layout` → `resources/views/pages/layout-test.blade.php`

### 7.2 Asset yang tersedia

| Jenis | Path |
|---|---|
| CSS utama | `theme/adminlte/dist/css/adminlte.css`, `adminlte.min.css` |
| CSS tambahan | `adminlte-colors*.css`, `adminlte-select2*.css`, `adminlte-docs*.css` |
| JS utama | `theme/adminlte/dist/js/adminlte.js`, `adminlte.min.js`, `adminlte.esm.js`, `adminlte.esm.min.js` |
| Gambar | `theme/adminlte/dist/assets/img/...` |
| Source | `theme/adminlte/src/` (SCSS, TS, HTML contoh) |
| Docs/tests theme | `theme/adminlte/docs/`, `theme/adminlte/tests/` |

### 7.3 Asset yang direferensikan layout tetapi tidak ada

Pemeriksaan `Test-Path` menunjukkan path berikut **tidak ditemukan**:

- `theme/adminlte/dist/css/skins/_all-skins.min.css`
- `theme/adminlte/dist/js/demo/hover.min.js`
- `theme/adminlte/dist/js/demo/adminlte.min.js`
- `theme/adminlte/plugins/` (folder plugins tidak ada)

Path berikut tersedia:

- `theme/adminlte/dist/assets/img/user2-160x160.jpg`

### 7.4 Kondisi integrasi saat ini

- Layout memuat `@vite(['resources/css/app.css'])` dan dua file CSS AdminLTE sekaligus (`adminlte.css` **dan** `adminlte.min.css`).
- Layout memuat `adminlte.min.js` lalu dua script demo yang tidak ada.
- Markup menggunakan kelas/atribut gaya AdminLTE 3 (`hold-transition sidebar-mini layout-fixed`, `data-widget="pushmenu"`, `data-toggle`, `.main-sidebar`, `.nav-treeview`) pada paket AdminLTE 4.10.1.
- Ikon memakai kelas `fas fa-*`, tetapi tidak ditemukan aset Font Awesome lokal di theme; ini berisiko menghasilkan ikon kosong bila tidak ada source lain.
- Sidebar saat ini hanya memakai `Route::has(...)`; **belum** berbasis permission.

### 7.5 Rekomendasi integrasi

1. Pertahankan `public/theme/adminlte/` apa adanya; jangan menimpa atau mengganti dengan theme admin lain.
2. Pada task integrasi lanjutan, perbaiki layout agar hanya memuat asset yang benar-benar ada.
3. Hilangkan duplikasi CSS (`adminlte.css` + `adminlte.min.css`).
4. Sesuaikan markup dengan konvensi AdminLTE 4 atau dokumentasikan keputusan memakai kompatibilitas gaya v3.
5. Sediakan Font Awesome lokal hanya jika disetujui dan ditempatkan di luar folder theme existing, atau gunakan ikon yang tersedia di theme.
6. Sidebar harus menjadi permission-aware di server-side, bukan sekadar menyembunyikan menu.

## 8. Status Git dan perubahan lokal

- Branch: `main`
- Remote: `origin https://github.com/ardiandp/prototipe-smk.git`
- Commit terakhir: `126da45 Selesai P1-004 Authentication: tambah uji coba inactive user denied login, password hashing, dan guest tidak boleh akses route terlindungi`
- Riwayat singkat:
  - `126da45` — P1-004 Authentication
  - `ab5f3ee` — P1-003 Base Layout
  - `625cb3b` — setup RBAC
  - `e307087` — first commit

Perubahan working tree saat audit (tidak diubah/dihapus oleh audit):

```text
 M app/Providers/AppServiceProvider.php
 M database/seeders/DatabaseSeeder.php
?? app/Http/Controllers/AcademicYearController.php
?? app/Http/Controllers/SchoolProfileController.php
?? app/Http/Controllers/SemesterController.php
?? app/Models/AcademicYear.php
?? app/Models/SchoolProfile.php
?? app/Models/Semester.php
?? database/factories/AcademicYearFactory.php
?? database/factories/SchoolProfileFactory.php
?? database/factories/SemesterFactory.php
?? database/migrations/2026_12_01_110000_create_school_profiles_table.php
?? database/migrations/2026_12_01_110001_create_academic_years_table.php
?? database/migrations/2026_12_01_110002_create_semesters_table.php
?? database/seeders/AcademicYearSeeder.php
?? database/seeders/SchoolProfileSeeder.php
?? database/seeders/SemesterSeeder.php
```

Semua perubahan tersebut tampaknya merupakan pekerjaan P1-006 yang belum selesai dan belum ter-commit. Audit tidak menimpa salah satu pun.

## 9. Baseline test

Perintah:

```powershell
$php = 'C:\laragon\bin\php\8.3.28\php.exe'
& $php artisan test
```

Hasil:

```text
tests: 41, passed: 41, assertions: 92, duration: ~26.8s
```

Route aktif: 21 route (termasuk `GET /test-layout`).

## 10. Konflik dan risiko terhadap PRD

| # | Temuan | Dampak | Rekomendasi |
|---:|---|---|---|
| 1 | Livewire belum terpasang | PRD menetapkan Blade + Livewire; implementasi baru Blade + Breeze + Alpine | Putuskan: install Livewire atau revisi baseline PRD sebelum task interactif dimulai |
| 2 | AdminLTE 4.10.1 tetapi layout memakai pola v3 dan beberapa path tidak ada | 404 asset, styling tidak konsisten | Perbaiki referensi asset/markup pada task layout, tanpa mengganti theme |
| 3 | Timezone aplikasi `UTC` | PRD meminta tampilan `Asia/Jakarta` | Ubah di task konfigurasi setelah disetujui |
| 4 | Migrasi `2026_12_01_092553_add_active_to_users_table.php` no-op, lalu `...100004` menambah kolom `active` | Redundan dan membingungkan migrasi baru | Dokumentasikan; jangan hapus tanpa persetujuan |
| 5 | P1-006 sudah ada file tetapi belum ter-commit, belum ada route, belum ada test | Risiko kehilangan kerja / acceptance tidak terpenuhi | Selesaikan P1-006 sebagai satu task tersendiri setelah persetujuan |
| 6 | `PROGRESS.md` root dan `SIM-SMK-Execution-PRD/.../PROGRESS.md` tidak sinkron | Status phase ambiguity | Gunakan `PROGRESS.md` root sebagai status eksekusi aktual; selaraskan setelah persetujuan |
| 7 | `public/build` di-gitignore tetapi manifest tersedia lokal | Clone bersih belum siap render `@vite` | Jalankan `npm ci` + `npm run build` pada setup lokal |
| 8 | `php`/`composer` belum di PATH | Perintah standar Laravel gagal di PowerShell | Gunakan path eksplisit atau tambahkan ke PATH |

## 11. File yang tidak boleh ditimpa

- `public/theme/adminlte/**` — theme existing milik proyek.
- `.env` — berisi APP_KEY lokal dan sudah di-gitignore.
- `database/database.sqlite` — database lokal; sudah diabaikan Git.
- Seluruh file yang saat ini modified/untracked pada bagian Status Git — kemungkinan pekerjaan pengguna.
- `composer.json`, `composer.lock`, `package.json`, `package-lock.json` — tanpa persetujuan perubahan dependency.
- `resources/views/**` dari Breeze/AdminLTE existing — kecuali task layout menyetujui perbaikan terbatas.
- `public/build/**` — hasil build, bukan source.

## 12. Acceptance Task 0.1

- [x] Versi PHP, Composer, Laravel, Node, npm, AdminLTE, dan dependency dienumerasi.
- [x] Konfigurasi Vite/Mix dan lokasi build asset dicatat.
- [x] Struktur `app`, `routes`, `resources`, `public`, `database`, `tests` diringkas.
- [x] Migration, seeder, factory, dan status Git dicatat.
- [x] Lokasi AdminLTE dan potensi konflik integrasi dicatat.
- [x] Rekomendasi integrasi dicatat.
- [x] Tidak ada file existing yang dihapus/ditimpa.
- [x] Baseline test dijalankan dan hasilnya dicatat.

## 13. Rekomendasi langkah berikutnya

Task 0.1 selesai. Sesuai instruksi `AGENTS.md`, **tunggu persetujuan sebelum melanjutkan implementasi**. Setelah disetujui, urutan yang disarankan:

1. Putuskan konflik Livewire (install atau revisi PRD).
2. Selesaikan audit AdminLTE/SQLite/baseline yang tersisa jika ingin menyelesaikan seluruh Phase 0.
3. Selesaikan P1-005 RBAC foundation (khususnya navigasi permission-aware dan verifikasi policy) sebelum melanjutkan.
4. Selesaikan dan uji P1-006 yang saat ini masih berupa working tree changes.
5. Baru lanjut ke P1-007 sesuai `TASK_BREAKDOWN`.
