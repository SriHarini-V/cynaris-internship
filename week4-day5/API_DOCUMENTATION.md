# API Documentation — Week 4 CRM Enhancements

These are implementation notes for the Frappe methods included in this package. Replace `your_app` with the actual Frappe app module name and verify the deployed method paths.

## 1. Export shortlisted applicants

- **Method:** `GET` (Frappe whitelisted method)
- **Path:** `/api/method/your_app.api.export_shortlisted`
- **Authentication:** Authenticated Frappe session / API credentials with Job Applicant read permission.
- **Filter:** `ai_score >= 60`
- **Response:** CSV text containing `name`, `applicant_name`, `ai_score`, `status`.
- **Errors:** Permission denied if the user lacks read permission.

## 2. Applicant auto-rejection

This is a DocType lifecycle hook, not a public REST endpoint.
- **DocType:** `Job Applicant`
- **Event:** `before_save`
- **Configuration:** Single DocType `ATS Dashboard Config`, field `auto_reject_below`.
- **Behavior:** If `ai_score` is present and below threshold, set status to `Rejected` and add an audit comment.

## 3. Interview notification

This is a DocType event hook, not a public REST endpoint.
- **Condition:** `ai_score > 70`
- **Behavior:** Send HR email and create a Notification Log entry for the configured HR user.
- **Configuration:** `interview_hr_email` in site configuration.

## Security and response notes
- Use authenticated requests and enforce DocType permissions.
- Do not expose candidate records or exports publicly.
- Do not put API secrets in source control.
- Confirm exact HTTP response behavior against the installed Frappe version and actual app configuration.
