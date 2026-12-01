# Phase 1 — Database Specification

## 1. Konvensi
- Table names plural snake_case.
- PK `id` integer autoincrement yang kompatibel SQLite.
- FK eksplisit.
- Timestamps `created_at`, `updated_at`.
- Soft delete hanya pada master yang sesuai.
- Status string tervalidasi pada aplikasi atau lookup; hindari enum DB yang sulit dipindahkan.
- Uang tidak diperlukan di fase 1.

## 2. Core tables

### users
- id
- name
- email (unique)
- password
- status (active/inactive)
- email_verified_at nullable
- remember_token nullable
- timestamps

### roles
- id
- name
- slug unique
- description nullable
- timestamps

### permissions
- id
- name
- slug unique
- module
- timestamps

### role_user
- id
- user_id FK
- role_id FK
- unique(user_id, role_id)

### permission_role
- id
- role_id FK
- permission_id FK
- unique(role_id, permission_id)

### school_profiles
- id
- name
- npsn nullable unique
- address nullable
- phone nullable
- email nullable
- logo_path nullable
- timestamps

### academic_years
- id
- name
- start_date
- end_date
- status (draft/active/closed)
- timestamps

### semesters
- id
- academic_year_id FK
- name
- start_date
- end_date
- status
- timestamps
- unique(academic_year_id, name)

## 3. People tables

### students
- id
- user_id nullable FK unique
- nis unique
- nisn nullable unique
- full_name
- gender nullable
- birth_place nullable
- birth_date nullable
- address nullable
- phone nullable
- admission_year nullable
- status (active/graduated/transferred/inactive)
- timestamps
- soft deletes if justified

### guardians
- id
- user_id nullable FK unique
- full_name
- phone nullable
- email nullable
- address nullable
- status
- timestamps

### student_guardians
- id
- student_id FK
- guardian_id FK
- relationship
- is_primary boolean
- timestamps
- unique(student_id, guardian_id)

### teachers
- id
- user_id nullable FK unique
- employee_number nullable unique
- nuptk nullable
- full_name
- phone nullable
- email nullable
- status
- timestamps

## 4. Academic structure tables

### departments
- id, code unique, name, description nullable, status, timestamps

### competencies
- id, department_id FK, code unique, name, description nullable, status, timestamps

### education_levels
- id, code unique (X/XI/XII), name, sort_order, timestamps

### classes
- id, competency_id FK, education_level_id FK, name, capacity, status, timestamps
- unique(name, competency_id, education_level_id) or school-specific equivalent

### classrooms
- id, code unique, name, room_type, capacity, location nullable, status, timestamps

### subjects
- id, code unique, name, subject_group nullable, description nullable, status, timestamps

### curricula
- id, name, academic_year_id FK, status, timestamps

### curriculum_subjects
- id, curriculum_id FK, subject_id FK, competency_id nullable FK, education_level_id FK, weekly_hours, timestamps
- unique(curriculum_id, subject_id, competency_id, education_level_id)

### class_enrollments
- id, student_id FK, class_id FK, academic_year_id FK, semester_id nullable FK, start_date, end_date nullable, status, notes nullable, timestamps
- service validation prevents overlapping active enrollment for a student in the same academic period
- add indexes for student, class, academic year and status

### class_homeroom_assignments
- id, teacher_id FK, class_id FK, academic_year_id FK, start_date, end_date nullable, status, timestamps
- service validation prevents overlapping active homeroom assignment for same class/period

### teacher_assignments
- id, teacher_id FK, subject_id FK, class_id FK, academic_year_id FK, semester_id FK, allocated_hours, status, timestamps
- indexes on teacher, class, subject, semester

## 5. Scheduling tables

### school_days
- id, day_of_week integer (1–7), name, is_active, sort_order, timestamps
- unique(day_of_week)

### period_slots
- id, name, period_number, start_time, end_time, slot_type (lesson/break/other), is_active, timestamps
- unique(period_number)

### teacher_availabilities
- id, teacher_id FK, day_of_week, period_slot_id FK, is_available, reason nullable, timestamps
- unique(teacher_id, day_of_week, period_slot_id)

### schedule_configs
- id, academic_year_id FK, semester_id FK, name, status, timestamps

### schedule_versions
- id, schedule_config_id FK, version_number, status (draft/review/published/archived), created_by FK users, published_by nullable FK users, published_at nullable, notes nullable, timestamps
- unique(schedule_config_id, version_number)

### schedules
- id, schedule_version_id FK, teacher_assignment_id FK, class_id FK, teacher_id FK, subject_id FK, classroom_id FK, day_of_week, start_period_slot_id FK, end_period_slot_id FK, status, timestamps
- indexes for day, class, teacher, room and version
- overlap validation handled in service; do not assume a simple unique index can detect interval overlaps

### schedule_occurrences
- id, schedule_id FK, session_date, start_at, end_at, teacher_id FK, class_id FK, subject_id FK, classroom_id FK, status (scheduled/cancelled/completed), cancellation_reason nullable, timestamps
- unique(schedule_id, session_date)
- indexes on session_date, teacher, class

### schedule_change_logs
- id, schedule_id FK, changed_by FK users, old_values text/json, new_values text/json, reason, created_at

## 6. Attendance tables

### student_attendances
- id
- schedule_occurrence_id FK
- student_id FK
- status (present/sick/permitted/absent/late/excused)
- notes nullable
- recorded_by FK users
- submitted_at nullable
- corrected_at nullable
- timestamps
- unique(schedule_occurrence_id, student_id)

### attendance_corrections
- id
- student_attendance_id FK
- old_status
- new_status
- reason
- requested_by FK users
- approved_by nullable FK users
- approved_at nullable
- status (pending/approved/rejected)
- timestamps

## 7. Audit
### audit_logs
- id
- user_id nullable FK
- action
- entity_type
- entity_id
- old_values nullable
- new_values nullable
- ip_address nullable
- user_agent nullable
- created_at

## 8. Required model relationships
- User hasMany/BelongsToMany Roles.
- Role belongsToMany Permissions.
- Student belongsToMany Guardians.
- Student hasMany ClassEnrollments.
- Class belongsToMany/hasMany Students through ClassEnrollments.
- Teacher hasMany TeacherAssignments.
- TeacherAssignment belongsTo Teacher, Subject, Class, AcademicYear, Semester.
- Schedule belongsTo ScheduleVersion and TeacherAssignment.
- Schedule hasMany ScheduleOccurrences.
- ScheduleOccurrence hasMany StudentAttendances.
- Student hasMany StudentAttendances.

## 9. Integrity rules
- Use `restrictOnDelete` for master records referenced by historical transactions unless a deliberate cascade is safe.
- Use transaction around publish schedule and generate occurrences.
- Generate occurrences idempotently.
- Attendance submission should be transactional.
- Validate enrollment date against occurrence date.
- Validate teacher assignment and schedule version period consistency.
- SQLite foreign key checks must be tested.
