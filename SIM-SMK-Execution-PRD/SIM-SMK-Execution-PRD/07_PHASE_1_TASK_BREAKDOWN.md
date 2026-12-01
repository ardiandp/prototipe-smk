# Phase 1 — Task Breakdown

## Execution rule
Satu task dikerjakan sampai acceptance-nya lulus sebelum task berikutnya dimulai. Task boleh dipecah menjadi subtask jika perubahan terlalu besar.

## P1-001 — Project audit
Deliverable: project audit and AdminLTE map.
Acceptance: actual PHP/Laravel/theme versions and paths documented; no files overwritten.

## P1-002 — SQLite setup
Deliverable: working SQLite connection and documented local setup.
Acceptance: migration and foreign key test pass.

## P1-003 — Base layout
Deliverable: Blade layout using existing AdminLTE.
Acceptance: responsive test page renders; no replacement theme.

## P1-004 — Authentication
Deliverable: login/logout and active-account check.
Acceptance: valid user login; inactive user denied; password hashed.

## P1-005 — RBAC foundation
Deliverable: roles, permissions, pivots, policies and role-aware navigation.
Acceptance: unauthorized route/action denied even with direct URL.

## P1-006 — School profile and periods
Deliverable: school profile, academic years and semesters.
Acceptance: date validation and active-period rules pass.

## P1-007 — Student and guardian master
Deliverable: CRUD, relationship management and detail/history.
Acceptance: NIS unique; NISN optional unique; guardian can link multiple students.

## P1-008 — Teacher master
Deliverable: CRUD and status.
Acceptance: unique employee number when supplied; inactive teacher cannot receive normal assignment.

## P1-009 — Academic organization
Deliverable: departments, competencies, levels, classes and rooms.
Acceptance: FK validation; referenced master cannot be hard-deleted through UI.

## P1-010 — Subject master
Deliverable: subjects and subject grouping.
Acceptance: unique subject code and active status.

## P1-011 — Curriculum mapping
Deliverable: curricula and curriculum_subjects.
Acceptance: weekly hours validated; duplicate mapping prevented.

## P1-012 — Student enrollment
Deliverable: enrollment CRUD/history and transfer action.
Acceptance: overlapping active enrollment rejected.

## P1-013 — Homeroom assignment
Deliverable: teacher/class/period assignment.
Acceptance: overlapping active homeroom assignment rejected.

## P1-014 — Teacher assignment
Deliverable: assignment CRUD and workload summary.
Acceptance: teacher, subject, class and period validated.

## P1-015 — Timetable configuration
Deliverable: school days and period slots.
Acceptance: invalid time range and overlapping slots rejected.

## P1-016 — Teacher availability
Deliverable: availability configuration.
Acceptance: schedule validator respects unavailable slots.

## P1-017 — Schedule version
Deliverable: schedule config and draft version.
Acceptance: version numbers unique per config.

## P1-018 — Manual schedule editor
Deliverable: weekly schedule UI and CRUD.
Acceptance: teacher/class/room overlap rejected.

## P1-019 — Schedule publication
Deliverable: review/publish/archive workflow.
Acceptance: invalid draft cannot publish; publish action audited.

## P1-020 — Schedule occurrence generator
Deliverable: create actual sessions for selected date range.
Acceptance: idempotent; no duplicate occurrence; past sessions retained.

## P1-021 — Teacher schedule
Deliverable: today's and weekly schedule view.
Acceptance: teacher sees own assigned schedule only.

## P1-022 — Attendance entry
Deliverable: per-occurrence attendance UI and transaction.
Acceptance: students loaded by enrollment effective date; duplicate attendance rejected.

## P1-023 — Attendance correction
Deliverable: request, approval and audit.
Acceptance: correction retains old/new values, reason and approver.

## P1-024 — Homeroom reports
Deliverable: attendance summary and detail.
Acceptance: scope restricted to assigned class.

## P1-025 — Role dashboards
Deliverable: admin, principal, curriculum, teacher and homeroom dashboards.
Acceptance: metrics computed from DB and data scoped.

## P1-026 — Phase 1 regression and demo
Deliverable: seeders, tests, demo guide and phase sign-off.
Acceptance: all phase 1 test plan passes; clean DB setup reproducible.

## Per-task checklist
- [ ] PRD read
- [ ] Existing implementation inspected
- [ ] Migration/model/relationship completed where required
- [ ] Validation implemented
- [ ] Authorization/data scope implemented
- [ ] UI implemented
- [ ] Feature test added
- [ ] Relevant test suite passed
- [ ] Manual smoke test passed
- [ ] PROGRESS.md updated
- [ ] Git commit created
