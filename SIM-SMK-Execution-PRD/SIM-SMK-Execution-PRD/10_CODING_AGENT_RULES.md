# Coding Agent Instructions — SIM-SMK

## Mission
Implement the SIM-SMK prototype according to this PRD package, one task at a time.

## Before any code change
1. Inspect repository status.
2. Read the active task and related PRD sections.
3. Inspect existing implementation and dependencies.
4. Identify files to change.
5. Report assumptions or conflicts before destructive changes.

## Hard constraints
- Laravel 13.
- SQLite prototype.
- Existing AdminLTE theme must be preserved.
- Blade + Livewire as established by repository.
- Synthetic data only.
- No unrequested framework or theme replacement.
- No module leapfrogging.
- No hard-coded data replacing DB persistence.
- No bypass of authorization.
- No direct destructive DB schema edits outside migrations.
- No secrets in Git.

## Implementation quality
- Use Laravel conventions.
- Use Eloquent relationships.
- Use policies/gates for permissions.
- Use service/action classes for multi-step business rules.
- Keep UI components focused.
- Use server-side validation.
- Use DB transactions for multi-record writes.
- Add indexes and constraints.
- Prefer explicit status transitions.
- Preserve audit/history.
- Provide user-friendly validation and error messages.

## Required response after each task
Report:
1. Task ID and objective.
2. Files created/modified.
3. Database changes.
4. Routes/pages added.
5. Authorization behavior.
6. Tests run and results.
7. Manual smoke test.
8. Known limitations.
9. Commit hash.
10. Next task recommendation.

Do not claim a task is complete if tests have not run or acceptance criteria are unmet.
