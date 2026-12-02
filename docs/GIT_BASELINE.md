# GIT_BASELINE — SIM-SMK

- Tanggal: 2026-12-02
- Task: Task 0.4 — Baseline tests and Git
- Status: Selesai

## 1. Baseline sebelum perubahan Phase 0

Saat pertama kali diaudit (commit `126da45` dan working tree berisi P1-006 yang belum ter-commit):

```text
php artisan test
41 tests, 92 assertions, semua lolos
```

Git saat audit awal:

```text
branch: main
HEAD: 126da45
remote origin: https://github.com/ardiandp/prototipe-smk.git
```

## 2. Hasil setelah Phase 0

Perintah:

```powershell
$php = 'C:\laragon\bin\php\8.3.28\php.exe'
& $php artisan test
```

Hasil final:

```text
44 tests, 110 assertions, semua lolos
```

Penambahan test Phase 0:

| File | Jumlah test | Fokus |
|---|---:|---|
| `tests/Feature/BaseLayoutTest.php` | 2 | Asset AdminLTE aktif/usang, guest/user render, logout |
| `tests/Feature/SqliteReadinessTest.php` | 3 | Koneksi SQLite, FK enforcement, migrasi tersedia |

Smoke test HTTP:

```text
GET http://127.0.0.1:8123/test-layout → 200
card AdminLTE Base Layout Test → ada
asset CSS AdminLTE → ada
asset JS AdminLTE → ada
```

## 3. Riwayat commit Phase 0

```text
Task 0.4 — Selesai Task 0.4: baseline pengujian dan status Git (lihat `git log`)
f8cf24e Selesai Task 0.3: kesiapan SQLite dan dokumentasi setup lokal
16a97f3 Selesai Task 0.2: integrasi layout AdminLTE 4 existing
eb3fb12 Selesai Task 0.1: audit inventory repository SIM-SMK
```

## 4. Status Git saat baseline

Branch: `main`

Remote:

```text
origin https://github.com/ardiandp/prototipe-smk.git (fetch)
origin https://github.com/ardiandp/prototipe-smk.git (push)
```

Perubahan yang sengaja **tidak** di-commit oleh Phase 0 (pekerjaan P1-006 yang sudah ada sebelum audit):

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

Kebijakan yang dipakai:

- commit hanya file yang menjadi deliverable task aktif;
- `.env`, `database/database.sqlite`, `vendor/`, `node_modules/`, dan `public/build/` tidak di-commit;
- perubahan P1-006 yang belum selesai tidak dimasukkan ke commit Phase 0;
- tidak ada file existing yang dihapus atau ditimpa oleh task Phase 0.

## 5. Kesimpulan

Baseline test dan Git status sudah terdokumentasi. Tidak ada perubahan tidak terkait yang hilang. Phase 0 dapat ditandai selesai, dengan catatan konflik Livewire masih perlu keputusan sebelum Phase 1 lanjut.
