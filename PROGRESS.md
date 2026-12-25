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

## P1-012 - Student enrollment (DONE)

Deliverable: enrollment CRUD/history dan aksi transfer.
Acceptance: enrollment aktif yang beririsan ditolak.

Perubahan:
- Migration `class_enrollments` dengan FK `student_id`, `class_id`, `academic_year_id`, `semester_id` (nullable), `start_date`, `end_date` (nullable), `status`, `notes`, timestamps, serta indeks siswa/kelas/tahun ajaran/semester/status; FK master memakai `restrictOnDelete()`.
- Model `ClassEnrollment` dengan relasi `student`, `schoolClass`, `academicYear`, `semester` dan scope `active()`; relasi `Student::enrollments()`, `SchoolClass::enrollments()`, `SchoolClass::students()` (pivot `class_enrollments`), `AcademicYear::enrollments()`, dan `Semester::enrollments()`.
- `ClassEnrollmentController` dengan daftar (pencarian siswa/kelas, filter tahun ajaran, semester, kelas, siswa, status), CRUD, detail dengan tabel riwayat enrollment siswa, form transfer, dan aksi transfer transaksional (menutup enrollment lama dengan status `transferred` dan membuat enrollment baru `active` tanpa menimpa riwayat).
- Validasi FK, status, tanggal (`end_date` setelah/sama dengan `start_date`), semester harus milik tahun ajaran terpilih, siswa/kelas aktif untuk enrollment baru, serta penolakan enrollment aktif yang beririsan pada tahun ajaran yang sama.
- Route `class-enrollments.*` termasuk `class-enrollments.transfer` dan `class-enrollments.transfer.store`; permission `view/create/update/delete.class-enrollments` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh, principal/curriculum hanya view, teacher ditolak).
- View Blade AdminLTE `class_enrollments.*` (daftar, form tambah/ubah dengan peringatan overlap, detail + riwayat, form transfer) dan riwayat enrollment pada detail siswa; sidebar grup **Akademik** ditambah **Enrollment Siswa**.
- Proteksi hapus kelas, tahun ajaran, dan semester yang masih direferensikan enrollment.
- Factory `ClassEnrollmentFactory`, `ClassEnrollmentSeeder` (22 enrollment aktif tersebar di 9 kelas untuk tahun ajaran/semester aktif), dan pembersihan enrollment pada `StudentSeeder`; terdaftar di `DatabaseSeeder`.

Pengujian:
- `php artisan test --filter='StudentEnrollmentTest'` -> 17 tests / 225 assertions, lolos.
- `php artisan test --filter='RbacNavigationTest'` -> 5 tests / 63 assertions, lolos.
- Full suite: `php artisan test` -> 163 tests / 1116 assertions, lolos.
- `php artisan migrate:fresh --seed` SQLite berhasil; 22 enrollment aktif tersebar di 9 kelas.
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-013 - Homeroom assignment (DONE)

Deliverable: penugasan guru sebagai wali kelas per kelas dan tahun ajaran.
Acceptance: penugasan wali kelas aktif yang beririsan ditolak.

Perubahan:
- Migration `class_homeroom_assignments` dengan FK `teacher_id`, `class_id`, `academic_year_id` (`restrictOnDelete()`), `start_date`, `end_date` (nullable), `status`, timestamps, serta indeks kelas/tahun ajaran/status dan guru/tahun ajaran/status.
- Model `ClassHomeroomAssignment` dengan status `active/completed/cancelled`, relasi `teacher`, `schoolClass`, `academicYear`, dan scope `active()`; relasi balik `Teacher::homeroomAssignments()`, `SchoolClass::homeroomAssignments()`, dan `AcademicYear::homeroomAssignments()`.
- `HomeroomAssignmentController` dengan daftar (pencarian guru/kelas, filter tahun ajaran, kelas, guru, status), CRUD, detail dengan riwayat penugasan kelas, serta validasi FK, tanggal, guru/kelas aktif, dan penolakan overlap aktif.
- Aturan overlap: dalam tahun ajaran yang sama, satu kelas hanya boleh memiliki satu wali kelas aktif dan satu guru hanya boleh menjadi wali kelas aktif pada satu kelas untuk periode tanggal yang beririsan (termasuk periode terbuka `end_date` null).
- Route `homeroom-assignments.*`; permission `view/create/update/delete.homeroom-assignments` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh, principal/curriculum hanya view, teacher/homeroom_teacher ditolak).
- View Blade AdminLTE `homeroom_assignments.*` (daftar, form tambah/ubah, form cek penugasan aktif + peringatan overlap, detail + riwayat) dan menu **Wali Kelas** pada sidebar grup **Akademik**.
- Proteksi hapus kelas dan tahun ajaran yang masih direferensikan penugasan wali kelas, serta pembersihan penugasan pada `TeacherSeeder`.
- Factory `ClassHomeroomAssignmentFactory`, `HomeroomAssignmentSeeder` (9 penugasan aktif untuk 9 kelas aktif pada tahun ajaran aktif), terdaftar di `DatabaseSeeder`.

Pengujian:
- `php artisan test --filter='HomeroomAssignmentTest'` -> 15 tests / 181 assertions, lolos.
- `php artisan test --filter='RbacNavigationTest'` -> 5 tests / 63 assertions, lolos.
- Full suite: `php artisan test` -> 178 tests / 1300 assertions, lolos.
- `php artisan migrate:fresh --seed` SQLite berhasil; 9 penugasan wali kelas aktif.
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-014 - Teacher assignment (DONE)

Deliverable: CRUD penugasan guru dan ringkasan beban mengajar.
Acceptance: guru, mata pelajaran, kelas, dan periode tervalidasi.

Perubahan:
- Migration `teacher_assignments` dengan FK `teacher_id`, `subject_id`, `class_id`, `academic_year_id`, `semester_id` (`restrictOnDelete()`), `allocated_hours`, `status`, timestamps, serta indeks guru/periode/status, kelas/periode, mapel, semester, tahun ajaran/status.
- Model `TeacherAssignment` dengan status `active/inactive`, relasi `teacher`, `subject`, `schoolClass`, `academicYear`, `semester`, scope `active()`; relasi balik `Teacher::teacherAssignments()`, `Subject::teacherAssignments()`, `SchoolClass::teacherAssignments()`, `AcademicYear::teacherAssignments()`, dan `Semester::teacherAssignments()`.
- `TeacherAssignmentController` dengan daftar (pencarian guru/mapel/kelas, filter tahun ajaran, semester, guru, kelas, mapel, status), CRUD, detail dengan ringkasan beban guru, serta validasi FK, rentang jam 1-40, semester harus sesuai tahun ajaran, guru/mapel/kelas harus aktif, dan penolakan duplikat penugasan aktif pada guru/mapel/kelas/periode yang sama.
- Ringkasan beban mengajar per guru (jumlah penugasan aktif dan total jam/minggu) pada halaman daftar, form tambah/ubah, detail penugasan, dan detail guru; detail guru kini menampilkan tabel penugasan beserta total jam aktif.
- Route `teacher-assignments.*`; permission `view/create/update/delete.teacher-assignments` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh, principal/curriculum hanya view, teacher/homeroom_teacher ditolak).
- View Blade AdminLTE `teacher_assignments.*` (daftar, form tambah/ubah, detail, ringkasan beban) dan menu **Penugasan Guru** pada sidebar grup **Akademik**.
- Proteksi hapus kelas, tahun ajaran, semester, dan mata pelajaran yang masih direferensikan penugasan guru.
- Factory `TeacherAssignmentFactory` dan `TeacherAssignmentSeeder` deterministik: 71 penugasan aktif dari mapping kurikulum aktif untuk 9 kelas dan 16 guru aktif; terdaftar di `DatabaseSeeder` dan pembersihan penugasan pada `TeacherSeeder`.

Pengujian:
- `php artisan test --filter='TeacherAssignmentTest'` -> 15 tests / 205 assertions, lolos.
- `php artisan test --filter='RbacNavigationTest'` -> 5 tests / 69 assertions, lolos.
- Full suite: `php artisan test` -> 193 tests / 1508 assertions, lolos.
- `php artisan migrate:fresh --seed` SQLite berhasil; 71 penugasan guru aktif ter-seed.
- `vendor/bin/pint --dirty --format agent` dan Pint file baru lolos.

## Konten Halaman Depan Dinamis (DONE)

Deliverable: seluruh informasi halaman depan dikelola dari admin dan tersimpan di SQLite.

Perubahan:
- Migration & model: `home_settings` (singleton), `home_quick_access_cards`, `home_programs`, `home_news`, `home_links` beserta factory masing-masing.
- `HomeController@index` menampilkan halaman depan dari database: judul browser, brand, hero (judul, deskripsi, tombol, gambar), judul tiap bagian, kartu akses cepat, program keahlian, berita, tautan footer, media sosial, dan copyright. Kontak footer diambil dari `SchoolProfile`.
- Pengelolaan admin: `HomePageController` (pengaturan hero/identitas/judul/copyright), `HomeQuickAccessCardController`, `HomeProgramController`, `HomeNewsController`, `HomeLinkController` (tipe footer/social).
- View AdminLTE `home_pages.*`, `home_quick_access_cards.*`, `home_programs.*`, `home_news.*`, `home_links.*`; menu **Halaman Depan**, **Akses Cepat**, **Program Keahlian**, **Berita Depan**, **Tautan & Sosial** di grup **Pengaturan**.
- Permission `view/create/update/delete.home-page` ditambahkan di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh).
- `HomePageSeeder` terdaftar di `DatabaseSeeder`; model memakai scope `active()`/`ordered()` sehingga konten nonaktif tidak tampil di halaman depan.
- Halaman depan kini dinamis (bukan HTML statis) dan tetap mempertahankan desain/theme yang ada.

Pengujian:
- `php artisan test --compact tests/Feature/HomePageContentTest.php` -> 8 tests / 76 assertions, lolos.
- Full suite: `php artisan test` -> 202 tests / 1585 assertions, lolos.
- `php artisan migrate`, seed `RolePermissionSeeder` + `HomePageSeeder` pada SQLite berhasil.
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-015 - Timetable configuration (DONE)

Deliverable: konfigurasi hari sekolah dan slot jam pelajaran.
Acceptance: rentang waktu tidak valid dan slot bertumpang tindih ditolak.

Perubahan:
- Model `SchoolDay` (`DAY_NAMES`, scope `active()`, cast `is_active` boolean) dan `PeriodSlot` (`SLOT_TYPES` lesson/break/ceremony/other, label tipe, scope `active()`, relasi `scheduleOccurrences()`) memakai tabel existing `school_days` dan `period_slots`.
- `SchoolDayController` dan `PeriodSlotController` dengan daftar (pencarian dan filter status/tipe), CRUD, validasi unik `day_of_week`/`period_number`, validasi `day_of_week` 1-7 dan `sort_order` minimal 1, validasi tipe slot, validasi format serta rentang `start_time`/`end_time`, dan penolakan overlap slot terhadap seluruh slot existing (kecuali dirinya sendiri saat ubah; slot berdampingan tetap diperbolehkan).
- Slot yang masih direferensikan `schedule_occurrences` tidak dapat dihapus dan diarahkan untuk dinonaktifkan.
- Route `school-days.*` dan `period-slots.*`; permission `view/create/update/delete.school-days` dan `view/create/update/delete.period-slots` terdaftar di `RolePermissionSeeder` serta `AppServiceProvider` (admin penuh, principal/curriculum hanya view, teacher/homeroom_teacher ditolak).
- View Blade AdminLTE `school_days.*` dan `period_slots.*` (daftar, form tambah/ubah) serta grup sidebar **Penjadwalan** berisi **Konfigurasi Hari** dan **Slot Jam Pelajaran**.
- Factory `SchoolDayFactory`, `PeriodSlotFactory`, `SchoolDaySeeder` (5 hari aktif Senin-Jumat), dan `PeriodSlotSeeder` (13 slot deterministik: 10 pelajaran, 2 istirahat, 1 upacara, tidak bertumpang tindih); terdaftar di `DatabaseSeeder`.

Pengujian:
- `php artisan test --filter='TimetableConfigurationTest'` -> 15 tests / 325 assertions, lolos.
- `php artisan test --filter='RbacNavigationTest'` -> 5 tests / 78 assertions, lolos.
- Full suite: `php artisan test` -> 216 tests / 1918 assertions, lolos.
- `php artisan migrate:fresh --seed` SQLite berhasil; data dummy hari sekolah dan slot jam ter-seed.
- `php artisan route:list --path=school-days` dan `--path=period-slots` menampilkan 6 route masing-masing.
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-016 - Teacher availability (DONE)

Deliverable: konfigurasi ketersediaan guru per hari dan slot jam pelajaran.
Acceptance: validator jadwal menghormati slot guru yang tidak tersedia.

Perubahan:
- Migration `teacher_availabilities` dengan FK `teacher_id` dan `period_slot_id` (`restrictOnDelete()`), `day_of_week`, `is_available`, `reason` nullable, timestamps, unique `teacher_id + day_of_week + period_slot_id`, serta indeks pencarian slot.
- Model `TeacherAvailability` dengan relasi `teacher`/`periodSlot`, scope `available()`/`unavailable()`, helper `dayName()`, serta relasi balik `Teacher::availabilities()` dan `PeriodSlot::teacherAvailabilities()`.
- `TeacherAvailabilityController` dengan daftar (pencarian guru/nomor pegawai/alasan, filter guru, hari, slot, status), CRUD, validasi guru aktif, hari 1-7, slot valid, alasan maksimal 255 karakter, default tersedia, dan penolakan duplikat kombinasi guru/hari/slot.
- `ScheduleValidator` sebagai validator jadwal reusable: mengecek ketersediaan guru berdasarkan hari dan slot, mengembalikan pesan error berisi alasan, serta menyediakan `assertTeacherAvailable()` untuk menolak penugasan pada slot tidak tersedia.
- Slot jam pelajaran yang masih direferensikan konfigurasi ketersediaan guru tidak dapat dihapus dan diarahkan untuk dinonaktifkan.
- Route `teacher-availabilities.*`; permission `view/create/update/delete.teacher-availabilities` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh, principal/curriculum hanya view, teacher/homeroom_teacher ditolak).
- View Blade AdminLTE `teacher_availabilities.*` (daftar, form tambah/ubah) dan menu **Ketersediaan Guru** di grup sidebar **Penjadwalan**.
- Factory `TeacherAvailabilityFactory` (state `available()`/`unavailable()`) dan `TeacherAvailabilitySeeder` deterministik berisi 2 guru dengan slot tidak tersedia; terdaftar di `DatabaseSeeder` setelah `TeacherSeeder` dan dibersihkan saat seeding ulang guru/slot.

Pengujian:
- `php artisan test --filter='TeacherAvailabilityTest'` -> 11 tests / 177 assertions, lolos.
- `php artisan test --filter='TeacherAvailabilityTest|RbacNavigationTest'` -> 16 tests / 258 assertions, lolos.
- Full suite: `php artisan test` -> 227 tests / 2098 assertions, lolos (mencakup perubahan working tree lain yang belum di-commit).
- `php artisan migrate:fresh --seed` SQLite berhasil; 2 data ketersediaan guru tidak tersedia ter-seed.
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-017 - Schedule version (DONE)

Deliverable: schedule config and draft version.
Acceptance: version numbers unique per config.

Perubahan:
- Migration `schedule_configs` dengan FK `academic_year_id`/`semester_id` (`restrictOnDelete()`), `name`, `status` (draft/active/archived), timestamps, serta indeks periode dan status.
- Migration `schedule_versions` dengan FK `schedule_config_id` (`restrictOnDelete()`), `version_number`, `status` (draft/review/published/archived), `created_by` (`restrictOnDelete()`), `published_by` nullable (`nullOnDelete()`), `published_at` nullable, `notes` nullable, timestamps, unique constraint `schedule_config_id + version_number`, serta indeks config dan status.
- Model `ScheduleConfig` dengan relasi `academicYear`/`semester`/`scheduleVersions`, scope `active()`, daftar status dan label; model `ScheduleVersion` dengan relasi `scheduleConfig`/`creator`/`publisher`, scope `draft()`, daftar status dan label; relasi balik `AcademicYear::scheduleConfigs()` dan `Semester::scheduleConfigs()`.
- `ScheduleConfigController` dengan daftar (pencarian nama/tahun/semester, filter tahun, semester, status), CRUD, validasi periode (semester harus milik tahun ajaran), status valid, serta otomatis membuat versi draft nomor 1 dalam transaksi saat konfigurasi dibuat.
- Konfigurasi yang masih memiliki versi tidak dapat dihapus; versi harus dihapus terlebih dahulu.
- `ScheduleVersionController` dengan daftar (pencarian konfigurasi/tahun/semester, filter konfigurasi dan status), create/update/hapus, versi baru selalu berstatus draft dengan `created_by` pengguna aktif, normalisasi catatan kosong menjadi null, validasi nomor versi 1-9999 dan unik per konfigurasi, saran nomor versi berikutnya di form.
- Route `schedule-configs.*` dan `schedule-versions.*`; permission `view/create/update/delete.schedule-configs` dan `view/create/update/delete.schedule-versions` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh, principal/curriculum hanya view, teacher/homeroom_teacher ditolak); menu **Versi dan Publikasi** pada grup sidebar **Penjadwalan**.
- View Blade AdminLTE `schedule_configs.*` (daftar, detail berisi versi, form tambah/ubah) dan `schedule_versions.*` (daftar, form tambah/ubah).
- Factory `ScheduleConfigFactory`/`ScheduleVersionFactory` (state draft/review/published/archived) dan `ScheduleConfigSeeder` deterministik berisi 1 konfigurasi aktif dengan 1 versi draft; terdaftar di `DatabaseSeeder` setelah seeder tahun ajaran/semester.

Pengujian:
- `php artisan test --filter='ScheduleVersionTest'` -> 9 tests / 223 assertions, lolos.
- `php artisan test --filter='ScheduleVersionTest|RbacNavigationTest'` -> 14 tests / 307 assertions, lolos.
- Full suite: `php artisan test` -> 236 tests / 2324 assertions, lolos (mencakup perubahan working tree lain yang belum di-commit).
- `php artisan migrate:fresh --seed` SQLite berhasil; 1 konfigurasi jadwal dan 1 versi draft v1 ter-seed.
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-018 - Manual schedule editor (DONE)

Deliverable: weekly schedule UI and CRUD.
Acceptance: teacher/class/room overlap rejected.

Perubahan:
- Migration `schedules` dengan FK `schedule_version_id`, `teacher_assignment_id`, `class_id`, `teacher_id`, `subject_id`, `classroom_id`, `start_period_slot_id`, `end_period_slot_id` (`restrictOnDelete()`), `day_of_week`, `status` (draft/published/archived), timestamps, serta indeks hari, kelas, guru, ruang, dan versi.
- Model `Schedule` dengan relasi versi/penugasan/kelas/guru/mapel/ruang/slot awal-slot akhir, scope `draft()`/`notArchived()`, label status, helper `dayName()` dan `periodRangeLabel()`; relasi balik ditambahkan pada `ScheduleVersion`, `TeacherAssignment`, `SchoolClass`, `Teacher`, `Subject`, `Classroom`, dan `PeriodSlot`.
- `ScheduleValidator` diperluas: memvalidasi slot awal/akhir aktif bertipe pelajaran, urutan slot, rentang tidak melewati istirahat/upacara/slot nonaktif, ruang/kelas aktif, kapasitas ruang mencukupi kelas, ketersediaan guru di sepanjang rentang slot, serta bentrok guru/kelas/ruang per versi dan hari; menyediakan `validateSchedule()`, `assertScheduleValid()`, dan `detectConflicts()`.
- `ScheduleController` dengan tampilan grid mingguan per hari dan slot, filter versi/hari/kelas/guru/ruang/pencarian, CRUD entri jadwal (kelas/guru/mapel diturunkan dari penugasan guru), validasi penugasan aktif dan sesuai tahun ajaran/semester versi, penyimpanan entri baru sebagai draft, serta halaman validasi konflik per versi.
- Entri jadwal yang masih direferensikan tidak dapat dihapus dari `ScheduleVersionController`, `TeacherAssignmentController`, `ClassController`, `ClassroomController`, `PeriodSlotController`, dan `SubjectController`.
- Route `schedules.*`; permission `view/create/update/delete.schedules` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh, principal/curriculum hanya view, teacher/homeroom_teacher ditolak); menu **Jadwal Mingguan** dan **Validasi Konflik** pada grup sidebar **Penjadwalan**.
- View Blade AdminLTE `schedules.index` (grid mingguan), `schedules.create`, `schedules.edit`, `schedules._form`, dan `schedules.conflicts`.
- Factory `ScheduleFactory` (state `published()`/`archived()`) dan `ScheduleSeeder` deterministik berisi 12 entri draft bebas konflik; terdaftar di `DatabaseSeeder` setelah `TeacherAssignmentSeeder`.

Pengujian:
- `php artisan test --filter='ManualScheduleTest'` -> 16 tests / 256 assertions, lolos.
- `php artisan test --filter='ManualScheduleTest|RbacNavigationTest|ScheduleVersionTest|TeacherAvailabilityTest|TimetableConfigurationTest|TeacherAssignmentTest'` -> 71 tests / 1276 assertions, lolos.
- Full suite: `php artisan test --compact` -> 252 tests / 2586 assertions, lolos (mencakup perubahan working tree lain yang belum di-commit).
- `php artisan migrate:fresh --seed` SQLite berhasil; 12 entri jadwal draft ter-seed.
- `php artisan route:list --path=schedules --except-vendor` -> 7 route (`schedules.index/store/conflicts/create/update/destroy/edit`).
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-019 - Schedule publication (DONE)

Deliverable: alur review/publish/archive versi jadwal.
Acceptance: draft tidak valid tidak dapat dipublikasikan; aksi publish diaudit.

Perubahan:
- Migration `audit_logs` (`user_id` nullable FK, `action`, `entity_type`, `entity_id`, `old_values`/`new_values` JSON, `ip_address`, `user_agent`, `created_at`, indeks entity dan action), model `AuditLog` (cast array, scope `action()`/`forEntity()`), factory `AuditLogFactory`, dan service `AuditLogger` sebagai pencatat audit reusable.
- `SchedulePublicationService`: validasi publikasi (versi wajib memiliki entri; validasi slot aktif bertipe pelajaran, rentang slot, kapasitas ruang, kelas/ruang aktif, ketersediaan guru, penugasan guru aktif dan sesuai periode, konsistensi data entri, serta bentrok guru/kelas/ruang via `ScheduleValidator`), submit review, kembalikan ke draft, publish, archive, dan daftar kelas terdampak. Semua transisi status berjalan dalam transaksi DB dan menulis audit log.
- `ScheduleVersionController`: aksi `submitReview`, `returnToDraft`, `publishConfirm`, `publish`, `archive`; edit/update/hapus versi dibatasi hanya untuk status Draft; halaman konfirmasi publikasi menampilkan versi, konfigurasi, jumlah entri, kelas terdampak, hasil validasi, dan versi publikasi sebelumnya yang akan otomatis diarsipkan.
- Publish hanya untuk versi Review yang valid; publish otomatis mengarsipkan versi Published sebelumnya beserta entri jadwalnya; `published_by`/`published_at` terisi; entri jadwal berubah ke Published. Publish dan archive tercatat di `audit_logs` dengan old/new values, user, IP, dan user agent.
- `ScheduleController`: entri jadwal pada versi Published/Archived tidak dapat ditambah, diubah, atau dihapus; form tambah hanya menawarkan versi Draft; halaman jadwal mingguan menampilkan badge status dan pemberitahuan hanya-baca. `ScheduleValidator::validateSchedule` menerima opsi `$checkOverlaps` agar validasi publikasi dapat menggabungkan pemeriksaan bentrok lewat `detectConflicts`.
- Permission `review.schedule-versions`, `publish.schedule-versions`, `archive.schedule-versions` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh; principal/curriculum/teacher/homeroom_teacher ditolak).
- Route workflow `schedule-versions.submit-review`, `return-to-draft`, `publish-confirm`, `publish`, `archive`.
- View `schedule_configs.show` (status visual draft/review/published/archived, validasi, kelas terdampak, publisher/waktu publish, aksi workflow) serta `schedule_versions._actions` dan `schedule_versions.publish`; `schedule_versions.index` memakai aksi workflow; `schedules.index` membedakan data draft dan hanya-baca.
- `ScheduleSeeder` deterministik menghasilkan 1 versi Published valid (12 entri published) dan 1 versi Draft yang sengaja bentrok (2 entri duplikat) yang tetap unpublished; `ManualScheduleTest` disesuaikan.

Pengujian:
- `php artisan test --compact --filter='SchedulePublicationTest'` -> 11 tests / 240 assertions, lolos.
- `php artisan test --compact --filter='SchedulePublicationTest|ScheduleVersionTest|ManualScheduleTest|RbacNavigationTest'` -> 41 tests / 815 assertions, lolos.
- Full suite: `php artisan test --compact` -> 263 tests / 2832 assertions, lolos (mencakup perubahan working tree lain yang belum di-commit).
- `php artisan migrate:fresh --seed` SQLite berhasil; 1 versi publikasi valid dan 1 draft bentrok ter-seed.
- `php artisan route:list --path=schedule-versions --except-vendor` -> 11 route.
- `vendor/bin/pint --dirty --format agent` lolos.

## P1-020 - Schedule occurrence generator (DONE)

Deliverable: membuat sesi aktual untuk rentang tanggal terpilih dari versi jadwal yang dipublikasikan.
Acceptance: idempotent; tidak ada occurrence duplikat; sesi lampau tetap dipertahankan.

Perubahan:
- Migration `restructure_schedule_occurrences_table` menyusun ulang `schedule_occurrences` sesuai DB spec: `schedule_id`, `session_date`, `start_at`, `end_at`, `teacher_id`, `class_id`, `subject_id`, `classroom_id`, `status` (`scheduled`/`cancelled`/`completed`), `cancellation_reason`, timestamps, unique constraint `(schedule_id, session_date)`, serta indeks tanggal, guru-tanggal, kelas-tanggal, dan status-tanggal dengan FK `restrictOnDelete()`.
- Model `ScheduleOccurrence` diperbarui dengan relasi `schedule`, `teacher`, `schoolClass`, `subject`, `classroom`, scope `scheduled()`/`cancelled()`, label status, helper hari dan rentang waktu; relasi balik ditambahkan pada `Schedule`, `Teacher`, dan `SchoolClass`/`Classroom`, sedangkan relasi slot lama pada `PeriodSlot` dihapus.
- `ScheduleOccurrenceService`: generate sesi dalam transaksi DB dari versi berstatus Published, memetakan `day_of_week` ke tanggal kalender, menyalin snapshot guru/kelas/mapel/ruang dan menghitung `start_at`/`end_at` dari slot jam; idempotent dengan melewati sesi yang sudah ada tanpa menimpa (termasuk sesi lampau/batal/selesai), mencegah bentrok kelas pada tanggal dan jam yang sama, serta menulis audit log `schedule_occurrences.generated`.
- Pembatalan sesi melalui `ScheduleOccurrenceService::cancel`: hanya untuk status `scheduled`, alasan wajib diisi, menyimpan `cancellation_reason`, dan mencatat audit log `schedule_occurrence.cancelled`.
- `ScheduleOccurrenceController` dan route `schedule-occurrences.*` (`index`, `create`, `generate`, `cancel`) dengan filter versi/tanggal/kelas/guru/status/pencarian, form generator versi Published, validasi rentang tanggal, serta flash ringkasan hasil generate.
- Permission `view.schedule-occurrences`, `generate.schedule-occurrences`, dan `cancel.schedule-occurrences` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider` (admin penuh; principal/curriculum hanya view; teacher/homeroom_teacher ditolak); menu **Sesi Aktual** ditambahkan pada sidebar Penjadwalan, aksi generate/sesi aktual pada halaman versi/jadwal, dan proteksi hapus ruang/kelas memakai relasi occurrence baru.
- `ScheduleOccurrenceFactory` (state `cancelled()`/`completed()`) dan `ScheduleOccurrenceSeeder` menghasilkan minimal 2 minggu sesi aktual dari versi published; dipanggil dari `ScheduleSeeder` dan tetap menjaga skenario draft bentrok unpublished. `AcademicOrganizationTest` disesuaikan memakai factory occurrence baru.

Pengujian:
- `php artisan test --compact tests/Feature/ScheduleOccurrenceTest.php` -> 12 tests / 215 assertions, lolos.
- `php artisan test --compact tests/Feature/ScheduleOccurrenceTest.php tests/Feature/AcademicOrganizationTest.php` -> 24 tests / 379 assertions, lolos.
- `php artisan test --compact tests/Feature/ManualScheduleTest.php tests/Feature/SchedulePublicationTest.php tests/Feature/ScheduleVersionTest.php tests/Feature/AcademicOrganizationTest.php tests/Feature/RbacNavigationTest.php tests/Feature/RbacGateTest.php tests/Feature/RbacManagementTest.php` -> 68 tests / 1013 assertions, lolos.
- Full suite: `php artisan test --compact` -> 275 tests / 3047 assertions, lolos (mencakup perubahan working tree lain yang belum di-commit).
- `php artisan migrate:fresh --seed --no-interaction` SQLite berhasil; sesi aktual 2 minggu ter-seed dari versi Published.
- `php artisan route:list --path=schedule-occurrences --except-vendor` -> 4 route.
- `vendor/bin/pint --format agent` pada seluruh file PHP yang diubah/ditambahkan untuk P1-020 lolos.

## P1-021 - Teacher schedule (DONE)

Deliverable: tampilan jadwal hari ini dan mingguan untuk guru yang tertaut ke akun.

Perubahan:
- Relasi `User::teacher()` (hasOne `Teacher`) untuk menautkan akun pengguna ke data guru.
- `TeacherScheduleController` dengan halaman `today`, `weekly`, dan `show`: seluruh query occurrence dibatasi `teacher_id` milik guru yang tertaut ke pengguna login; halaman detail menolak occurrence guru lain dengan 403; parameter minggu divalidasi dan fallback ke minggu berjalan.
- Route `teacher-schedule.today`, `teacher-schedule.weekly`, `teacher-schedule.show` di grup `auth`+`verified`; guest diarahkan ke login.
- View AdminLTE `teacher_schedule.today` (tabel sesi hari ini: waktu, kelas, mapel, ruang, status kehadiran, tombol Buka), `teacher_schedule.weekly` (grid 7 hari dengan navigasi minggu sebelumnya/berikutnya dan pemilih tanggal), serta `teacher_schedule.show` (detail sesi); sesi hanya dapat dibuka oleh guru yang ditugaskan.
- Status kehadiran sesi ditampilkan dari status occurrence melalui `ScheduleOccurrence::attendanceStateLabel()`: `Belum Diabsen` (scheduled), `Sudah Diabsen` (completed), `Dibatalkan` (cancelled).
- Permission `view.teacher-schedule` ditambahkan ke `RolePermissionSeeder` dan `AppServiceProvider`; admin penuh, role `teacher` dan `homeroom_teacher` mendapat akses, principal/curriculum ditolak 403. Akun guru tanpa relasi `Teacher` melihat empty state dan tidak dapat membuka sesi.
- Menu **Absensi > Jadwal Hari Ini** pada sidebar sesuai permission; tautan jadwal mingguan tersedia dari halaman jadwal hari ini.
- `TeacherSeeder` membuat akun demo lokal yang tertaut ke guru: `guru.a@example.test` dan `guru.b@example.test` (role teacher) serta `wali.kelas@example.test` (role homeroom_teacher), password lokal `password`.

Pengujian:
- `php artisan test --compact tests/Feature/TeacherScheduleTest.php` -> 7 tests / 84 assertions, lolos.
- `php artisan test --compact tests/Feature/TeacherScheduleTest.php tests/Feature/RbacNavigationTest.php tests/Feature/RbacGateTest.php tests/Feature/RbacManagementTest.php tests/Feature/ScheduleOccurrenceTest.php tests/Feature/TeacherAvailabilityTest.php` -> 50 tests / 600 assertions, lolos.
- Full suite: `php artisan test --compact` -> 282 tests / 3131 assertions, lolos (mencakup perubahan working tree lain yang belum di-commit).
- `php artisan migrate:fresh --seed --no-interaction` SQLite berhasil; akun guru demo tertaut ke data guru; sesi aktual 2 minggu ter-seed.
- `php artisan route:list --path=teacher-schedule --except-vendor` -> 3 route.
- `vendor/bin/pint --format agent` pada file PHP P1-021 lolos.

## P1-022 - Attendance entry (DONE)

Deliverable: UI dan transaksi absensi per occurrence.

Perubahan:
- Migration `student_attendances` sesuai DB spec: FK `schedule_occurrence_id`, `student_id`, `recorded_by` (users) dengan `restrictOnDelete()`, status kehadiran, `notes`, `submitted_at`, `corrected_at`, timestamps, unique constraint `(schedule_occurrence_id, student_id)` serta indeks pendukung.
- Model `StudentAttendance` dengan konstanta `STATUSES`/`STATUS_LABELS`, relasi `occurrence`, `student`, `recordedBy`, helper `isSubmitted()`/`isCorrected()`/`statusLabel()`, dan scope `submitted()`/`draft()`; relasi `attendances()` ditambahkan pada `ScheduleOccurrence` dan `Student`.
- `StudentAttendanceService`: roster siswa dari enrollment kelas yang berlaku pada `session_date` (status aktif/selesai/transfer dan rentang tanggal inklusif; enrollment batal/kelas lain/belum mulai tidak masuk), validasi payload harus persis sesuai roster, status harus salah satu dari `present/sick/permitted/absent/late/excused`, simpan draft, serta submit transaksional yang mengunci baris (`submitted_at`), mengubah occurrence menjadi `completed`, dan menulis audit `student_attendance.submitted`.
- `StudentAttendanceController` dan route `student-attendances.index`, `.entry`, `.draft`, `.submit` dalam grup `auth`+`verified`; guru hanya dapat membuka/mengisi occurrence miliknya, occurrence guru lain ditolak 403, user tanpa permission ditolak 403, sesi batal tidak dapat diabsen, dan absensi terkirim tidak dapat ditimpa lewat alur normal (hanya melalui koreksi).
- Permission `view.student-attendances`, `record.student-attendances`, `submit.student-attendances`, dan `view-all.student-attendances` terdaftar di `RolePermissionSeeder` dan `AppServiceProvider`: admin penuh; teacher/homeroom_teacher dapat input; principal/curriculum hanya baca (view-all) tanpa mutasi.
- View AdminLTE `student_attendances.index` (sesi hari ini + status) dan `student_attendances.entry` (roster siswa, kontrol status per siswa, catatan opsional, tombol Tandai Semua Hadir, Simpan Draft, Kirim Absensi dengan konfirmasi, tampilan terkunci setelah submit); menu **Absensi > Input Absensi** dan tautan dari detail jadwal guru.
- `StudentAttendanceFactory`, `StudentAttendanceSeeder` (4 occurrence terkirim dengan seluruh 6 status terdistribusi dan occurrence lain belum diabsen), terdaftar di `DatabaseSeeder`; `ScheduleSeeder`/`ScheduleOccurrenceSeeder` membersihkan attendance sebelum occurrence saat seeder dijalankan.

Pengujian:
- `php artisan test --compact tests/Feature/AttendanceEntryTest.php` -> 13 tests / 182 assertions, lolos.
- Full suite: `php artisan test --compact` -> 295 tests / 3313 assertions, lolos (mencakup perubahan working tree lain yang belum di-commit).
- `php artisan migrate:fresh --seed --no-interaction` SQLite berhasil; 12 baris absensi ter-seed (4 occurrence completed, 20 occurrence scheduled belum diabsen; status `absent`/`excused`/`late`/`permitted`/`present`/`sick` masing-masing 2 baris).
- `vendor/bin/pint --format agent` pada file PHP P1-022 lolos.

## Perbaikan Idempotensi Seeder TEFA (DONE)

Tindak lanjut catatan P1-022: `db:seed` dapat dijalankan ulang tanpa `migrate:fresh`.

Perubahan:
- `TefaUnitSeeder`, `ProductSeeder`, `MaterialSeeder`, dan `WorkOrderSeeder` memakai `updateOrCreate` berdasarkan kode unik agar tidak melanggar unique constraint saat dijalankan ulang; referensi kompetensi/unit/produk/user dipilih deterministik.
- `TaskAssignmentSeeder` memilih pasangan work order/siswa yang deterministik dan berbeda sehingga tidak flaky terhadap unique `(work_order_id, student_id)`, serta membersihkan task assignment sebelum membuat data contoh.
- `MaterialLedgerSeeder` memilih referensi deterministik dan membersihkan `material_ledger` sebelum membuat ulang dua entri contoh.
- Test regresi `DatabaseSeederIdempotencyTest` menjalankan `DatabaseSeeder` dua kali dan memastikan jumlah baris TEFA tetap 3 unit, 3 produk, 3 material, 2 work order, 2 task assignment, dan 2 ledger.

Pengujian:
- `php artisan test --compact tests/Feature/DatabaseSeederIdempotencyTest.php` -> 1 test / 12 assertions, lolos.
- Full suite: `php artisan test --compact` -> 296 tests / 3325 assertions, lolos (mencakup perubahan working tree lain yang belum di-commit).
- `php artisan migrate:fresh --seed --no-interaction` lalu `php artisan db:seed --no-interaction` berhasil; jumlah baris TEFA tetap 3/3/3/2/2/2 dan tidak ada error constraint.
- `vendor/bin/pint --format agent` pada file PHP yang diubah/ditambahkan lolos.

## Langkah Selanjutnya
- Lanjut P1-023 - Attendance correction sesuai `07_PHASE_1_TASK_BREAKDOWN.md`.
- Tetap gunakan RBAC & validasi sejak awal, factory/seeder dummy, dan pengujian untuk setiap task.
