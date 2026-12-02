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
- [x] Phase 1 implementation started (commit `126da45`: P1-003/P1-004; sebagian P1-005; P1-006 belum ter-commit).
- [ ] Phase 1 acceptance passed.
- [ ] Phase 2 implementation started.
- [ ] Phase 2 acceptance passed.
- [ ] Phase 3 implementation started.
- [ ] Phase 3 acceptance passed.
- [ ] Phase 4 readiness passed.

## Current active phase
Phase 1 — Academic Foundation (lanjutan tertunda).

## Current active task
Menunggu keputusan konflik Livewire. Rekomendasi: lanjutkan ke P1-005/P1-006 setelah keputusan pemilik proyek.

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

## Known issues
- Livewire belum terpasang meskipun PRD menetapkan Blade + Livewire; repository memakai Blade + Breeze + Alpine.
- AdminLTE terpasang versi 4.10.1, tetapi layout memakai beberapa pola/path AdminLTE 3 yang tidak tersedia.
- Timezone aplikasi masih UTC, sedangkan PRD meminta Asia/Jakarta.
- Pekerjaan P1-006 ada di working tree tetapi belum ter-commit, belum punya route dan feature test.
