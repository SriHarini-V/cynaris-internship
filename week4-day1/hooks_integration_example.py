# Merge this entry into your existing hooks.py; do not replace other hooks.
doc_events = {
    "Applicant": {
        "on_update": "your_app.interview_scheduling.notifications.maybe_schedule_interview"
    }
}
