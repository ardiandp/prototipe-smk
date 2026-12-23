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

## P1-010 — Subject master (DONE)

Deliverable: subjects dan pengelompokan mata pelajaran.
Acceptance: kode mata pelajaran unik dan status aktif.

Perubahan:
- Model `Subject` dengan relasi `curriculumSubjects()` dan scope `active()`; migration `curriculum_subjects.subject_id` memakai `restrictOnDelete()` dan `competency_id` nullable.
- `SubjectController` dengan pencarian kode/nama/kelompok, filter kelompok dan status, CRUD, validasi kode unik (`Rule::unique`), validasi field, proteksi hapus jika sudah dipakai mapping kurikulum, serta aksi deaktivasi.
- Route `subjects.*` termasuk `subjects.deactivate`.
- Permission `view/create/update/delete.subjects` terdaftar di `RolePermissionSeeder` dan Gate `AppServiceProvider`; admin penuh, principal/curriculum hanya view.
- View Blade AdminLTE `subjects.index`, form tambah/ubah dengan saran kelompok, dan menu **Mata Pelajaran** pada sidebar Master Data.
- Factory `SubjectFactory` dan `SubjectSeeder` deterministik: 26 mata pelajaran pada 4 kelompok (Muatan Nasional, Muatan Kewilayahan, Muatan Peminatan Kejuruan, Muatan Lokal).

Pengujian:
- `php artisan test --filter='SubjectMasterTest'` → 8 tests / 89 assertions, lolos.
- Full suite: `php artisan test` → 135 tests / 699 assertions, lolos.
- `php artisan migrate:fresh --seed` SQLite berhasil; data dummy: 26 mapel, 4 kelompok, semuanya aktif.
- Smoke HTTP (login admin): `/subjects` dan `/subjects/create` 200; menu Mata Pelajaran dan data dummy tampil.
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-011 - Curriculum mapping (DONE)

Deliverable: curricula dan curriculum_subjects.
Acceptance: weekly hours tervalidasi; mapping duplikat dicegah.

Perubahan:
- Migration `curriculum_subjects` ditambah unique constraint `(curriculum_id, subject_id, competency_id, education_level_id)` dan `education_level_id` memakai `restrictOnDelete()`; indeks `(curriculum_id, education_level_id)` ditambahkan.
- Model `Curriculum` dan `CurriculumSubject` dengan relasi lengkap; proteksi hapus `EducationLevel` kini juga memeriksa referensi mapping kurikulum.
- `CurriculumController` dan `CurriculumSubjectController` dengan pencarian/filter, CRUD kurikulum dan mapping, validasi `weekly_hours` (`required|integer|min:1|max:40`), validasi FK, serta pencegahan mapping duplikat (termasuk kombinasi `competency_id` null) lewat validasi aplikasi dan constraint database.
- Route `curricula.*` dan `curriculum-subjects.*`; permission `view/create/update/delete` untuk kurikulum dan mapping terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh, principal/curriculum hanya view, teacher ditolak).
- View Blade AdminLTE `curricula.*` (daftar, form tambah/ubah, detail dengan tabel mapping) dan `curriculum_subjects.*` (daftar dengan filter, form tambah/ubah).
- Sidebar grup **Akademik** ditambah **Kurikulum** dan **Mapping Mata Pelajaran** berbasis permission.
- Factory `CurriculumFactory`, `CurriculumSubjectFactory`, dan `CurriculumSeeder` deterministik untuk tahun ajaran aktif (1 kurikulum, mapping mapel umum dan kejuruan per tingkat/kompetensi).

Pengujian:
- `php artisan test --filter='CurriculumMappingTest'` -> 11 tests / 183 assertions, lolos.
- Full suite: `php artisan test` -> 146 tests / 888 assertions, lolos.
- `php artisan migrate:fresh --seed` SQLite berhasil.
- `vendor/bin/pint --dirty --format agent` lolos.

## Langkah Selanjutnya
- Lanjut P1-012 - Student enrollment sesuai `07_PHASE_1_TASK_BREAKDOWN.md`.
- Tetap gunakan RBAC & validasi sejak awal, factory/seeder dummy, dan pengujian untuk setiap task.
