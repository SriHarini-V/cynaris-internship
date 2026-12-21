# Job Applicant status configuration

Suggested status options (confirm with the project owner before changing production data):

1. Open
2. Resume Reviewed
3. AI Screened
4. Interview Scheduled
5. Offer Sent
6. Hired
7. Rejected

## Setup checklist
- Confirm the DocType is exactly `Job Applicant`.
- Confirm `status` is a Select field and includes all approved options.
- Add the JS file to the app's appropriate public assets and include it using the app's hooks/build process.
- Clear cache/reload the site.
- Verify the list view offers Kanban grouping by `status`.
- Test moving a sample record between columns and verify the saved status.
- Confirm any required transition permissions or business rules are enforced server-side.

The source lesson's sample setting is included as a starting point; compatibility must be checked against the installed Frappe version.
