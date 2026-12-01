# Phase 3 — Vocational Operations & Portals PRD

## Prerequisites
Phase 1 and Phase 2 are signed off. Shared identity, student, teacher, competency, academic period and authorization are stable.

## PKL
- Company and company contacts.
- Internship period.
- Student placement.
- School supervisor and industry supervisor.
- PKL attendance separated from lesson attendance.
- Daily activity log and attachments.
- Supervisor validation.
- Monitoring and assessment rubric.
- Final report upload and completion workflow.
- Prevent overlapping active placement unless explicitly approved.

## Teaching Factory — Production
- TEFA unit linked to competency.
- Product master.
- Material master and unit.
- Versioned bill of materials.
- Customer and customer order.
- Work order from confirmed order item or approved production plan.
- Student/teacher task assignment.
- Material issue/return/adjustment ledger.
- Production activity and output.
- QC inspection and rework.
- Cost/payment summary is operational prototype only, not full accounting.
- Student competency evidence.

## Student portal
- Own profile, schedule, attendance, published materials, assignments, published grades/report, CBT, library history, PKL and assigned TEFA work.

## Parent portal
- Verified guardian-student relation.
- One guardian can view multiple linked children.
- Parent sees only linked children.
- Parent sees published/authorized data only.
- Parent cannot modify attendance or grades.
- Optional leave/request submission follows approval workflow.

## Automatic scheduling
- Inputs: teacher assignment, required hours, slot, teacher availability, rooms, class and room capacity.
- Hard constraints: no teacher/class/room overlap; active slot; room capacity; required hours.
- Soft constraints: balanced workload, preferred periods, practical block sessions.
- Generate candidate as draft.
- Show feasible/infeasible and reason.
- Human review and publication required.
- If heuristic algorithm is used, do not label it globally optimal.
- OR-Tools may run as a separate service in later implementation.

## Required tests
- PKL overlap validation.
- Student can access own placement only.
- Supervisor sees assigned placement only.
- Material ledger balance and negative stock protection.
- QC failure cannot silently complete work order.
- Parent cannot access unrelated student by URL manipulation.
- Student sees assigned TEFA work only.
- Generator hard constraints and infeasible explanation.

## Definition of Done
All PKL, TEFA and portal workflows are usable with synthetic data; data scope and transaction integrity tests pass; timetable generation remains draft until approved.
