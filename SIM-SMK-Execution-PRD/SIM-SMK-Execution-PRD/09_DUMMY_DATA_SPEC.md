# Dummy Data Specification

## 1. Rules
- All records are fictional.
- Do not use real student, teacher, guardian or company data.
- Use factories for scalable synthetic records.
- Use seeders for stable demo scenarios and role accounts.
- Seeders should be deterministic where practical.
- Do not put demo passwords into production environments.

## 2. Minimum dataset Phase 1
- 1 school profile.
- 2 academic years: one historical/closed and one active.
- 2 semesters in active year.
- 3 education levels: X, XI, XII.
- 3 or 4 competencies.
- 6–9 classes.
- 150–300 fictional students.
- 15–25 fictional teachers.
- 20–30 subjects.
- 8–12 rooms, including classroom, lab and workshop.
- 1 curriculum per relevant year.
- Enrollment distributed across classes.
- Teacher assignments sufficient to populate timetable.
- 5 school days.
- 8–10 lesson slots plus break slots.
- At least 2 weeks of schedule occurrences.
- Attendance statuses distributed across sample occurrences.

## 3. Demo users
Create accounts for:
- super admin
- school admin
- principal
- curriculum staff
- teacher A
- teacher B
- homeroom teacher
- student A
- student B

Use documented local-only credentials. Force or document password change before any shared deployment.

## 4. Required scenario records
- One teacher with normal schedule.
- One teacher unavailable at a selected slot.
- One room with limited capacity.
- One intentionally conflicting draft schedule scenario (must remain unpublished).
- One published valid schedule.
- One occurrence with attendance not started.
- One occurrence with attendance submitted.
- One attendance correction pending approval.

## 5. Phase 2/3 seed extension
Create additional synthetic records only when those phases are implemented. Do not seed references to tables that do not exist yet.
