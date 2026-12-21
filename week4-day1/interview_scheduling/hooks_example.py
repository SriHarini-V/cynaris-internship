"""Reference only. Merge this into your Frappe app's hooks.py."""

doc_events = {
    "Applicant": {
        "on_update": "your_app.interview_scheduling.notifications.maybe_schedule_interview"
    }
}
