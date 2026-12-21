# Week 4 Day 2 — Auto-Reject Low Scorers

Frappe CRM project task: automatically mark applicants as Rejected when their AI score is below a configurable threshold stored in the **ATS Dashboard Config** Single DocType.

## Files
- `auto_reject.py`: validation hook implementation.
- `hooks_example.py`: hook registration example.
- `setup_notes.md`: required fields and configuration.
- `tests/test_auto_reject.py`: basic mocked tests.

## Required configuration
Create/confirm a Single DocType named `ATS Dashboard Config` with a numeric field:
- Fieldname: `auto_reject_below`
- Type: Int or Float
- Example default: `20`

The applicant DocType is assumed to be `Job Applicant` with `ai_score` and `status` fields. Confirm the actual status option spelling in your site.

## Integration
Copy `auto_reject.py` into your custom app, update the dotted import path in hooks, and merge the hook into the existing `hooks.py`. Do not replace existing hooks.

This implementation only auto-rejects when the score is present and strictly below the configured threshold. It adds a comment and avoids repeating the comment when the document is already Rejected.
