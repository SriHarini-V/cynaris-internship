# Week 4 Day 1 — Interview Scheduling Integration

This is a Frappe integration starter for the task:

> When an applicant's `ai_score` is greater than 70, notify HR and create an entry in the Frappe Notification Log.

## Important project note

The lesson page mixes Laravel authentication, a Node.js video, and a Frappe/Python project task. This ZIP implements **only the W4D1 Frappe interview-notification task**. It is not a Laravel Breeze authentication project, and it is not yet merged into your existing EspoCRM repository.

## Included

- `interview_scheduling/notifications.py`: score check, HR email, and Frappe Notification Log creation.
- `interview_scheduling/hooks_example.py`: example DocType event hook.
- `tests/test_notifications.py`: basic tests using a small Frappe mock.
- `hooks_integration_example.py`: example snippet to merge into your app's existing `hooks.py`.

## Before using in your Frappe site

1. Confirm the actual Applicant DocType name and the field names (`ai_score`, `applicant_name`).
2. Set the HR recipient email in your site's `site_config.json`:
   ```json
   {
     "interview_hr_email": "your-hr-email@your-company.com"
   }
   ```
   Replace the example with the approved HR email. Do not commit private credentials or real personal data.
3. Copy `interview_scheduling/notifications.py` into your custom Frappe app package.
4. Merge the relevant `doc_events` entry from `hooks_integration_example.py` into your app's existing `hooks.py`. Do not overwrite the whole hooks file.
5. Run `bench --site your-site clear-cache` and restart/reload your development site as appropriate.
6. Create/update an Applicant test record with `ai_score` above 70 and verify:
   - HR receives the email (if email is configured and outgoing mail works).
   - A Notification Log entry appears for HR.
   - Re-saving the same record does not create repeated notifications.

## Hook setup

The example assumes the DocType is named `Applicant`. If your actual DocType has a different name, change it in the hook.

## Duplicate prevention

The function uses a custom checkbox field named `interview_notification_sent` to avoid repeated alerts. Add this field to the Applicant DocType (Check, default 0), or adapt the function to use a different idempotency method.

## Limitations

This package cannot verify your live Frappe/CRM schema, mail configuration, HR roles, or Git remote because those project files and environment were not provided. Treat it as a prepared implementation package that needs the integration checks above before claiming the task is deployed.
