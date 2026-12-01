# Phase 2 — Learning Operations PRD

## Prerequisites
Phase 1 is signed off. Student, teacher, class, subject, enrollment, academic period, schedule occurrence and RBAC are stable.

## Modules
1. Learning classes.
2. Learning materials and protected attachments.
3. Assignments and submissions.
4. Teaching journals.
5. Assessment components.
6. Grade entry, review and approval.
7. Report card snapshot and publication.
8. Library catalog and barcode circulation.
9. CBT question bank, exams and sessions.

## LMS
- Learning class references teacher assignment and class period.
- Only enrolled students access published material.
- Material supports description, attachment or external link.
- Assignment has open_at, deadline, max_score and submission type.
- Submission stores submitted_at and revision information.
- Teacher grades only assigned class submissions.
- File downloads pass authorization checks.
- Teaching journal references schedule occurrence.

## Assessment and report
- Components have type, weight and score range.
- Weight rules are configurable and validated.
- Grades have draft/submitted/approved status.
- Approved grade edits require reopen and audit.
- Report card is generated from approved grade snapshot.
- Published report is immutable unless formally reopened.
- CBT scores enter grades only through an explicit mapping/import workflow.

## Library
- Book title differs from physical copy.
- Each copy has unique barcode.
- Member can be student or teacher.
- Loan header and loan item are separate.
- Copy cannot have two active loans.
- Borrow/return is transactional.
- Late fee uses configurable rule.
- Barcode scanner keyboard input and manual search are both supported.

## CBT
- Question types: single choice, multiple choice, true/false, short answer and essay.
- Exam snapshots questions/options when published.
- Correct answer never appears in student API payload.
- Server validates participant, token, availability and timer.
- Autosave is idempotent.
- Student can resume according to exam policy.
- Objective grading server-side; essay manual review.
- Result publication permission-controlled.

## Required tests
- Cross-class LMS access denied.
- Submission duplication controlled.
- Grade approval/reopen audited.
- Published report snapshot stable.
- Duplicate active book loan denied.
- Return updates copy and loan item.
- CBT answer key not serialized to student.
- Autosave and retry do not duplicate answers.
- Timer enforced server-side.

## Definition of Done
All workflows are usable in UI, seeded with synthetic data, scoped by permissions and covered by feature tests.
