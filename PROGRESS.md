# SIM-SMK Progress

## UI-001 — Tema dashboard dan pencarian tabel

- Tanggal: 2026-12-23
- Status: Selesai
- Perubahan: color mode AdminLTE light/dark, DataTables Bootstrap 5 untuk tabel, daftar data dimuat penuh untuk pencarian/pagination sisi browser, dokumentasi integrasi diperbarui.
- Pemeriksaan: `npm run build`; `php artisan test --compact` (115 lulus); Pint; smoke test browser dashboard dan pencarian daftar guru.

## P1-009 — Academic organization (DONE)

Deliverable: departments, competencies, education levels, classes/rombel, dan classrooms dengan CRUD, validasi FK, proteksi hapus master yang direferensikan, serta deaktivasi sebagai alternatif hapus.
Acceptance: FK validation; referenced master cannot be hard-deleted through UI.

Perubahan:
- Model `Department`, `Competency`, `EducationLevel`, `SchoolClass`, dan `Classroom` (memperbaiki `Class` yang bentrok dengan reserved word PHP dan `Classroom` yang tidak sesuai skema).
- Migration struktur akademik dirapikan urutannya dan diberi constraint `restrictOnDelete` untuk relasi master yang direferensikan serta unique kombinasi kelas (`name`, `competency_id`, `education_level_id`).
- `DepartmentController`, `CompetencyController`, `EducationLevelController`, `ClassController`, dan `ClassroomController` dengan pencarian/filter, CRUD, validasi foreign key, proteksi hapus (menampilkan pesan dependensi), dan aksi deaktivasi.
- Route `departments.*`, `competencies.*`, `education-levels.*`, `classes.*`, dan `classrooms.*`, termasuk route `deactivate`.
- Permission `view/create/update/delete` untuk departemen, kompetensi, tingkat, kelas, dan ruang; terdaftar di `RolePermissionSeeder` dan Gate `AppServiceProvider`.
- View Blade AdminLTE konsisten untuk daftar, form tambah/ubah, dan detail kelas.
- Sidebar grup **Master Data** berbasis permission (Jurusan, Kompetensi Keahlian, Tingkat, Kelas/Rombel, Ruang).
- Factory dan seeder deterministik: 3 jurusan, 4 kompetensi keahlian, 3 tingkat (X/XI/XII), 9 kelas, 10 ruang (classroom/lab/workshop).
- Perbaikan pendukung agar `migrate:fresh --seed` bersih: constraint nullable pada kolom referensi opsional, nama tabel `MaterialLedger`, serta query seeder TEFA yang memakai kolom/relasi tidak valid.

Pengujian:
- `php artisan test --filter='AcademicOrganizationTest'` → 12 tests / 164 assertions, lolos.
- Full suite: `php artisan test` → 127 tests / 608 assertions, lolos.
- `php artisan migrate:fresh --seed` pada SQLite berhasil; data dummy: 3 jurusan, 4 kompetensi, 3 tingkat, 9 kelas, 10 ruang.
- Smoke HTTP (login admin): `/departments`, `/competencies`, `/education-levels`, `/classes`, `/classrooms`, form create, detail kelas, dan `/dashboard` semuanya 200; menu Master Data tampil.

## Langkah Selanjutnya
- Lanjut P1-010 — Subject master sesuai `07_PHASE_1_TASK_BREAKDOWN.md`.
- Tetap gunakan RBAC & validasi sejak awal, factory/seeder dummy, dan pengujian untuk setiap task.
