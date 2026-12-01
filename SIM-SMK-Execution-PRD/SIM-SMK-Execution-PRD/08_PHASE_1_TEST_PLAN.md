# Phase 1 — Test Plan

## 1. Test layers
- Unit: pure business rules and conflict detection.
- Feature: HTTP/Livewire workflows and authorization.
- Database: foreign key, unique constraints and transactions.
- Manual smoke: visual and role workflow.

## 2. Authentication tests
- Active user can login.
- Inactive user cannot login.
- Logout invalidates authenticated session.
- Password hash differs from plaintext.
- Guest cannot access protected route.

## 3. RBAC tests
- Admin can access permitted management page.
- Teacher cannot access admin-only master mutation.
- Teacher cannot access another teacher's session by changing URL.
- Homeroom teacher cannot view unrelated class.
- Principal read-only role cannot mutate grades/attendance/master.
- Hiding a menu does not replace backend authorization.

## 4. Master data tests
- Duplicate NIS rejected.
- Duplicate non-empty NISN rejected.
- Empty NISN allowed.
- Guardian can link to multiple students.
- Duplicate student-guardian relation rejected.
- Referenced master cannot be hard-deleted through UI.

## 5. Academic tests
- Semester must belong to an academic year.
- Invalid date range rejected.
- Enrollment overlap rejected.
- Enrollment transfer preserves old record.
- Inactive teacher cannot receive assignment.
- Teacher assignment references valid class/subject/period.

## 6. Scheduling tests
- Slot end must be after start.
- Overlapping period slots rejected.
- Teacher unavailable slot rejected.
- Teacher conflict rejected.
- Class conflict rejected.
- Room conflict rejected.
- Break slot cannot be scheduled as lesson.
- Insufficient room capacity rejected.
- Invalid schedule cannot be published.
- Publish creates audit log.
- Occurrence generator is idempotent.
- Past occurrence is not rewritten by schedule revision.

## 7. Attendance tests
- Teacher sees assigned occurrence only.
- Attendance roster uses enrollment effective on session date.
- One student can have only one record per occurrence.
- Invalid status rejected.
- Submitted attendance cannot be silently overwritten.
- Correction requires reason and approval.
- Correction preserves old and new status.
- Homeroom report respects class scope.

## 8. Dashboard tests
- Metrics come from database.
- Dashboard filters use current period.
- Empty period state is handled.
- User sees only metrics within data scope.

## 9. Exit gate
Phase 1 cannot be marked complete while:
- any critical authorization test fails;
- schedule hard conflict is accepted;
- duplicate attendance can be stored;
- migration fails on empty SQLite;
- demo seeder creates inconsistent foreign keys.
