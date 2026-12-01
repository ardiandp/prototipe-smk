# Phase 4 — Integration & Production Readiness

## Goal
Move from local prototype to a controlled production candidate. Completion of the prototype does not imply production readiness.

## Workstreams
### Database migration
- Provision MySQL target.
- Review SQLite-specific assumptions.
- Validate indexes, collations, JSON behavior, dates and decimal precision.
- Run migration from empty database.
- Validate data migration rehearsal if demo data is retained.
- Run full test suite on MySQL.

### Security
- Review authentication/session configuration.
- Review role and data scope policies.
- Review file upload/download.
- Review audit log integrity.
- Review secrets and environment configuration.
- HTTPS enforced.
- Rate limiting and operational logging.
- Privacy review for student/guardian data.

### Operations
- Backup schedule.
- Restore rehearsal.
- Monitoring and error reporting.
- Queue/cron configuration if used.
- Storage strategy.
- Deployment and rollback plan.
- Database maintenance plan.

### Performance
- Query profiling.
- Pagination.
- Index review.
- Concurrent attendance/library/CBT transaction tests.
- Load test based on expected active user concurrency.

### UAT
- Test scripts per role.
- School representative sign-off.
- Defect severity and resolution.
- Training and user guide.
- Data onboarding plan.

## Exit criteria
- No critical/high security issue open.
- MySQL migration and tests pass.
- Backup restore is proven.
- UAT signed off.
- Deployment and rollback documented.
- Data privacy and operational ownership approved.
