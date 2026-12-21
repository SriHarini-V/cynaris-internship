# Week 4 Day 4 — Export Shortlisted Candidates to CSV

Frappe project task: provide a whitelisted server method that exports Job Applicant records with `ai_score >= 60`.

## Included
- `api.py`: CSV generation endpoint.
- `tests/test_export.py`: basic tests for CSV filtering/serialization logic.
- `debug_log.md`: template to document actual debugging work.

## Endpoint
`your_app.api.export_shortlisted`

Call through Frappe's authenticated method API:
`/api/method/your_app.api.export_shortlisted`

The method returns CSV text. For a browser download, use the documented download response pattern supported by your Frappe version or a frontend action that creates a Blob from the returned CSV. Confirm permissions before exposing candidate data.
