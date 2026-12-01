# Phase 1 — UI Specification

## 1. Global shell
- Existing AdminLTE layout.
- Topbar: school name, notifications placeholder only if implemented, user profile, logout.
- Sidebar: permission-aware.
- Breadcrumb.
- Content header with title and concise description.
- Footer with application name and prototype version.
- Mobile sidebar behavior follows existing AdminLTE capabilities.

## 2. Navigation
Dashboard

Master Data
- Siswa
- Orang Tua/Wali
- Guru
- Jurusan
- Kompetensi Keahlian
- Tingkat
- Kelas/Rombel
- Ruang
- Mata Pelajaran

Akademik
- Tahun Ajaran
- Semester
- Kurikulum
- Mapping Mata Pelajaran
- Enrollment Siswa
- Wali Kelas
- Penugasan Guru

Penjadwalan
- Konfigurasi Hari
- Slot Jam Pelajaran
- Ketersediaan Guru
- Jadwal Mingguan
- Validasi Konflik
- Versi dan Publikasi

Absensi
- Jadwal Hari Ini
- Input Absensi
- Rekap Kelas
- Koreksi Absensi

Pengaturan
- Pengguna
- Role
- Permission
- Profil Sekolah
- Audit Log

## 3. Page inventory and behavior

### Dashboard
- Cards sourced from DB: active students, active teachers, active classes, today's sessions, attendance completion.
- Quick links shown only when permitted.
- Empty state if no academic period active.

### Student list
- Search by NIS, NISN, name.
- Filter status, level, class.
- Pagination.
- Create/edit/detail/deactivate actions based on permission.
- Detail tabs: identity, guardians, enrollment history.

### Student form
- Required NIS and name.
- NISN optional.
- Validate uniqueness.
- Guardian relationship editable.
- Do not expose password field on student master form unless creating login account through explicit action.

### Teacher list/form
- Search employee number and name.
- Status filter.
- Detail includes assignments.

### Academic structure
- CRUD pages use consistent table/form pattern.
- Prevent deleting records referenced by enrollment/assignment/schedule.
- Show dependency warning and allow deactivate.

### Enrollment
- Select academic year, semester, student, class.
- Show existing enrollment and overlap warning.
- Enrollment history table.
- Transfer action creates new record/end date; does not overwrite history.

### Teacher assignment
- Select teacher, subject, class, academic year, semester and allocated hours.
- Display assignment workload summary.
- Reject inactive teacher/class/subject.

### Timetable
- Weekly grid by day and period.
- Create/edit schedule in modal or dedicated form.
- Display class, subject, teacher and room.
- Conflict check before save and before publish.
- Draft and published versions visually distinct.
- Publish confirmation shows version and affected classes.

### Today's sessions
- Teacher sees own sessions for current date.
- Each session displays time, class, subject, room and attendance state.
- Only assigned session can be opened.

### Attendance entry
- List students enrolled on session date.
- Bulk default may be present, but teacher must review before submit.
- Status controls per student.
- Notes optional.
- Save draft and submit.
- Confirmation before submit.
- After submit, edit via correction workflow only.

### Attendance report
- Filter date range, year, semester, class and status.
- Summary counts and detail table.
- Wali kelas only sees assigned classes.

## 4. Interaction standards
- All primary buttons work.
- Destructive actions require confirmation.
- Form validation shown near fields.
- Tables have empty and loading states.
- Search/filter state should not silently reset on pagination.
- No fake success notification.
- All server errors are safely handled.
