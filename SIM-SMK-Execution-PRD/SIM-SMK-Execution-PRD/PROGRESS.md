# SIM-SMK Progress

## Overall
- [x] Product scope agreed.
- [x] Architecture corrections identified.
- [x] Execution PRD package drafted.
- [x] Task 0.1 repository inventory completed (`docs/PROJECT_AUDIT.md`).
- [x] Task 0.2 AdminLTE inspection completed (`docs/ADMINLTE_INTEGRATION.md`).
- [x] Task 0.3 SQLite readiness completed (`docs/LOCAL_SETUP.md`).
- [x] Task 0.4 baseline tests and Git completed (`docs/GIT_BASELINE.md`).
- [x] Task 0.5 Livewire integration completed (`docs/LIVEWIRE_INTEGRATION.md`).
- [x] Phase 0 audit completed.
- [x] Phase 1 implementation started (P1-003/P1-004 completed; P1-005 committed `17f8a70`; P1-006 committed `9106687`; P1-007 committed `e0603c8`; P1-015 melalui P1-017 selesai dan di-commit per task; P1-018 selesai; P1-019 selesai; P1-020 selesai; P1-021 selesai; P1-022 selesai).
- [ ] Phase 1 acceptance passed.
- [ ] Phase 2 implementation started.
- [ ] Phase 2 acceptance passed.
- [ ] Phase 3 implementation started.
- [ ] Phase 3 acceptance passed.
- [ ] Phase 4 readiness passed.

## Current active phase
Phase 1 - Academic Foundation (P1-022 selesai; siap lanjut P1-023).

## Current active task
P1-022 - Attendance entry selesai; berikutnya P1-023 - Attendance correction.

## Decision log
| Decision | Value |
|---|---|
| Product model | Integrated |
| School scope | Single school |
| Student capacity | Below 500 |
| Levels | X–XII |
| Attendance | Per lesson occurrence |
| Learning | Hybrid |
| Library | Barcode per copy |
| Teaching Factory | Production |
| Portal | Student and parent |
| Backend | Laravel 13 |
| Prototype DB | SQLite |
| UI | Blade + Livewire |
| Theme | Existing AdminLTE |
| Data | Synthetic |

## Task log
| Date | Task | Result | Test | Commit |
|---|---|---|---|---|
| 2026-12-02 | P0-001 / Task 0.1 — Repository inventory | Audit ditulis di `docs/PROJECT_AUDIT.md`; tidak ada file existing ditimpa | `php artisan test`: 41 passed, 92 assertions | `eb3fb12` |
| 2026-12-02 | P0-002 / Task 0.2 — AdminLTE inspection | Layout disesuaikan dengan AdminLTE 4.10.1; docs integrasi dibuat | `php artisan test --filter=BaseLayoutTest`: 2 passed, 12 assertions | `16a97f3` |
| 2026-12-02 | P0-003 / Task 0.3 — SQLite readiness | FK enforcement aktif; migrate + rollback pada demo DB berhasil; docs setup dibuat | `php artisan test --filter=SqliteReadinessTest`: 3 passed, 12 assertions | `f8cf24e` |
| 2026-12-02 | P0-004 / Task 0.4 — Baseline tests and Git | Baseline dan status Git terdokumentasi di `docs/GIT_BASELINE.md` | `php artisan test`: 44 passed, 110 assertions; smoke `/test-layout`: 200 | Task 0.4 (lihat `git log`) |
| 2026-12-02 | P0-005 / Task 0.5 — Livewire integration | Livewire 4.4.10 terpasang dan terhubung ke layout AdminLTE | `php artisan test --filter='LivewireIntegrationTest\|BaseLayoutTest'`: 4 passed, 20 assertions | Task 0.5 (lihat `git log`) |
| 2026-12-02 | P1-005 — RBAC foundation | Permission-aware Gates, sidebar RBAC, dan manajemen user/role/permission selesai | `php artisan test --filter='RbacGateTest\|RbacNavigationTest\|RbacManagementTest'`: 24 passed; full suite 59 passed, 166 assertions | `17f8a70` |
| 2026-12-02 | P1-006 — School profile and periods | Profil sekolah, tahun ajaran, semester, route/view/controller, seeder/factory, dan validasi periode selesai | `php artisan test --filter='SchoolProfileTest\|AcademicPeriodTest'`: 23 passed, 87 assertions; full suite 82 passed, 268 assertions | `9106687` |
| 2026-12-02 | P1-007 — Student and guardian master | CRUD siswa dan wali, relasi many-to-many dengan wali utama, pencarian dan filter, deaktivasi siswa, seeder dummy, dan navigasi Kesiswaan selesai | `php artisan test --filter='StudentGuardianTest'`: 19 passed, 94 assertions; full suite 101 passed, 365 assertions | `e0603c8` |
| 2026-12-06 | P1-008 — Teacher master | CRUD guru, nomor pegawai opsional unik, status aktif/nonaktif (`isAssignable()`), akun user opsional, deaktivasi, seeder 18 guru, dan navigasi Kepegawaian selesai | `php artisan test --filter='TeacherMasterTest'`: 12 passed, 56 assertions; full suite 113 passed, 423 assertions | `7b218ec` |
| 2026-12-23 | P1-009 — Academic organization | CRUD jurusan, kompetensi keahlian, tingkat, kelas/rombel, dan ruang; validasi FK; proteksi hapus master tereferensi + deaktivasi; permission, navigasi Master Data, factory/seeder dummy | `php artisan test --filter='AcademicOrganizationTest'`: 12 passed, 164 assertions; full suite 127 passed, 608 assertions | `8334786` |
| 2026-12-23 | P1-010 - Subject master | CRUD mata pelajaran, pengelompokan mapel, kode unik, status aktif/nonaktif, deaktivasi, proteksi hapus jika direferensikan kurikulum, permission, navigasi, factory/seeder 26 mapel | `php artisan test --filter='SubjectMasterTest'`: 8 passed, 89 assertions; full suite 135 passed, 699 assertions | P1-010 (lihat `git log`) |
| 2026-12-23 | P1-011 - Curriculum mapping | CRUD kurikulum dan mapping mata pelajaran, validasi jam mingguan, pencegahan mapping duplikat (validasi + unique constraint), validasi FK, proteksi tingkat pendidikan tereferensi, permission, navigasi, factory/seeder | `php artisan test --filter='CurriculumMappingTest'`: 11 passed, 183 assertions; full suite 146 passed, 888 assertions | P1-011 (lihat `git log`) |
| 2026-12-23 | P1-012 - Student enrollment | CRUD enrollment, riwayat, transfer tanpa menimpa riwayat, penolakan overlap aktif, validasi FK/tanggal/semester, permission, navigasi, riwayat di detail siswa, factory/seeder 22 enrollment | `php artisan test --filter='StudentEnrollmentTest'`: 17 passed, 225 assertions; full suite 163 passed, 1116 assertions | `52b9e2b` |
| 2026-12-23 | P1-013 - Homeroom assignment | CRUD penugasan wali kelas per kelas/tahun ajaran, riwayat, penolakan overlap aktif untuk kelas maupun guru, validasi FK/tanggal/aktif, permission, navigasi, proteksi hapus master, factory/seeder 9 penugasan | `php artisan test --filter='HomeroomAssignmentTest'`: 15 passed, 181 assertions; full suite 178 passed, 1300 assertions | `2a3eb82` |
| 2026-12-23 | P1-014 - Teacher assignment | CRUD penugasan guru per mapel/kelas/periode, validasi FK/jam/semester/aktif, penolakan duplikat aktif, ringkasan beban guru di daftar/form/detail/detail guru, permission, navigasi, proteksi hapus master, factory/seeder 71 penugasan | `php artisan test --filter='TeacherAssignmentTest'`: 15 passed, 205 assertions; full suite 193 passed, 1508 assertions | P1-014 (lihat `git log`) |
| 2026-12-24 | P1-015 - Timetable configuration | CRUD hari sekolah dan slot jam pelajaran, validasi rentang waktu, penolakan overlap dan duplikat, filter/pencarian, permission dan sidebar Penjadwalan, factory/seeder 5 hari dan 13 slot | `php artisan test --filter='TimetableConfigurationTest'`: 15 passed, 325 assertions; full suite 216 passed, 1918 assertions | P1-015 (lihat `git log`) |
| 2026-12-24 | P1-016 - Teacher availability | CRUD ketersediaan guru per hari/slot, validasi FK dan duplikat, `ScheduleValidator` yang menghormati slot tidak tersedia, proteksi hapus slot, permission dan menu Penjadwalan, factory/seeder 2 data tidak tersedia | `php artisan test --filter='TeacherAvailabilityTest'`: 11 passed, 177 assertions; full suite 227 passed, 2098 assertions (termasuk perubahan working tree lain) | P1-016 (lihat `git log`) |
| 2026-12-24 | P1-017 - Schedule version | CRUD konfigurasi jadwal per tahun ajaran/semester dengan draft versi otomatis, CRUD versi draft dengan nomor unik per konfigurasi (validasi + unique constraint), status draft/review/published/archived, proteksi hapus konfigurasi berversi, permission dan menu Versi dan Publikasi di sidebar Penjadwalan, factory/seeder 1 konfigurasi + 1 versi draft | `php artisan test --filter='ScheduleVersionTest'`: 9 passed, 223 assertions; `ScheduleVersionTest\|RbacNavigationTest`: 14 passed, 307 assertions; full suite 236 passed, 2324 assertions (termasuk perubahan working tree lain) | P1-017 (lihat `git log`) |
| 2026-12-24 | P1-018 - Manual schedule editor | Grid jadwal mingguan per hari/slot dengan filter dan pencarian, CRUD entri jadwal dari penugasan guru, validasi slot/rentang/kapasitas/ketersediaan/bentrok guru-kelas-ruang, halaman validasi konflik, proteksi hapus master tereferensi, permission dan menu Jadwal Mingguan/Validasi Konflik, factory/seeder 12 entri draft | `php artisan test --filter='ManualScheduleTest'`: 16 passed, 256 assertions; full suite 252 passed, 2586 assertions | `0efa4d5` |
| 2026-12-24 | P1-019 - Schedule publication | Alur review/publish/archive versi jadwal dalam transaksi, validasi publikasi (entri, slot, kapasitas, ketersediaan, penugasan, bentrok), konfirmasi publikasi dengan versi dan kelas terdampak, auto-archive versi published sebelumnya, kunci edit/hapus versi & entri published/archived, `audit_logs` + `AuditLogger`, permission review/publish/archive, seeder 1 versi valid published + 1 draft bentrok | `php artisan test --compact --filter='SchedulePublicationTest'`: 11 passed, 240 assertions; related suite 41 passed, 815 assertions; full suite 263 passed, 2832 assertions | P1-019 (lihat `git log`) |
| 2026-12-25 | P1-020 - Schedule occurrence generator | Restrukturisasi `schedule_occurrences` sesuai DB spec (unique `schedule_id+session_date`, status scheduled/cancelled/completed, alasan batal), generator sesi aktual transaksional dari versi Published yang idempotent dan tidak menimpa sesi lampau, pembatalan dengan alasan + audit log, halaman/filter sesi aktual, permission view/generate/cancel, seeder minimal 2 minggu sesi dari versi Published | `php artisan test --compact tests/Feature/ScheduleOccurrenceTest.php`: 12 passed, 215 assertions; full suite 275 passed, 3047 assertions | P1-020 (lihat `git log`) |
| 2026-12-25 | P1-021 - Teacher schedule | Jadwal hari ini dan mingguan terbatas pada guru yang tertaut ke akun (`User::teacher()`), halaman detail session hanya untuk occurrence milik sendiri, status kehadiran sesi, permission `view.teacher-schedule` (teacher/homeroom_teacher/admin), menu Absensi > Jadwal Hari Ini, akun demo guru tertaut di `TeacherSeeder` | `php artisan test --compact tests/Feature/TeacherScheduleTest.php`: 7 passed, 84 assertions; related suite 50 passed, 600 assertions; full suite 282 passed, 3131 assertions | P1-021 (lihat `git log`) |
| 2026-12-25 | P1-022 - Attendance entry | UI & transaksi absensi per occurrence: `student_attendances` + model/factory/seeder, roster dari enrollment efektif pada tanggal sesi, draft & submit transaksi (kunci edit setelah submit), validasi status/payload, RBAC + menu Input Absensi, seeder status tersebar + sesi belum diabsen/terkirim | `php artisan test --compact tests/Feature/AttendanceEntryTest.php`: 13 passed, 182 assertions; full suite 295 passed, 3313 assertions | P1-022 (lihat `git log`) |
| 2026-12-25 | Perbaikan idempotensi seeder TEFA | Seeder TEFA memakai `updateOrCreate` berdasarkan kode unik (`tefa_units.code`, `products.code`, `materials.code`, `work_orders.order_number`), pemilihan referensi deterministik, pembersihan `task_assignments`/`material_ledger` sebelum isi ulang, dan test regresi `DatabaseSeederIdempotencyTest`; `db:seed` dapat dijalankan ulang tanpa error constraint/duplikasi | `php artisan test --compact tests/Feature/DatabaseSeederIdempotencyTest.php`: 1 passed, 12 assertions; full suite 296 passed, 3325 assertions; `migrate:fresh --seed` lalu `db:seed` berhasil dengan jumlah baris TEFA identik | Perbaikan lanjutan P1-022 |

## Known issues
- Livewire sudah terpasang (`livewire/livewire` v4.4.10) dan terhubung ke layout AdminLTE.
- AdminLTE terpasang versi 4.10.1; layout utama sudah diselaraskan tanpa mengganti theme existing.
- Timezone aplikasi masih UTC, sedangkan PRD meminta Asia/Jakarta.
- Catatan verifikasi: kode modul Phase 1 lanjutan (P1-011+) dan Phase 2/3 sudah ada sebagian di repository tetapi belum seluruhnya terhubung route/test; lanjutkan per task sesuai PRD.
