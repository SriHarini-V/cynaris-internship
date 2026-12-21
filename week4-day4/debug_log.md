# Debugging Session Log

Fill this with what you actually observe while testing; do not claim a bug was reproduced if it was not.

| Item | Notes |
|---|---|
| Date | |
| Environment / Frappe version | |
| Issue reproduced | |
| Steps to reproduce | |
| Root cause | |
| Fix applied | |
| Verification performed | |
| Remaining limitations | |

## Suggested test cases
- No applicants meet the score threshold: CSV contains header only.
- One or more applicants have `ai_score >= 60`: rows appear in descending score order.
- Applicant with score below 60 is excluded.
- User without read permission is denied.
- Applicant names containing commas or quotes are correctly escaped by the CSV writer.
