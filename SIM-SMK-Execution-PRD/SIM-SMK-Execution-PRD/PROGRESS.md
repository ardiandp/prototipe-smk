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
- [x] Phase 1 implementation started (P1-003/P1-004 completed; P1-005 committed `17f8a70`; P1-006 committed `9106687`; P1-007 committed `e0603c8`; P1-008 completed and ready to commit).
- [ ] Phase 1 acceptance passed.
- [ ] Phase 2 implementation started.
- [ ] Phase 2 acceptance passed.
- [ ] Phase 3 implementation started.
- [ ] Phase 3 acceptance passed.
- [ ] Phase 4 readiness passed.

## Current active phase
Phase 1 — Academic Foundation (P1-008 selesai; siap lanjut P1-009 setelah commit).

## Current active task
P1-008 — Teacher master selesai; berikutnya P1-009 — Academic organization.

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
| 2026-12-02 | P1-007 — Student and guardian master | CRUD siswa dan wali, relasi many-to-many dengan wali utama, pencarian dan filter, deaktivasi siswa, seeder dummy, dan navigasi Kesiswaan selesai | `php artisan test --filter='StudentGuardianTest'`: 19 passed, 94 assertions; full suite 101 passed, 365 assertions | Pending commit |

## Known issues
- Livewire sudah terpasang (`livewire/livewire` v4.4.10) dan terhubung ke layout AdminLTE.
- AdminLTE terpasang versi 4.10.1; layout utama sudah diselaraskan tanpa mengganti theme existing.
- Timezone aplikasi masih UTC, sedangkan PRD meminta Asia/Jakarta.
- P1-007 selesai dan sedang menunggu commit penyelesaian task.
