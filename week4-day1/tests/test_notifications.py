"""Lightweight unit tests; run with pytest after installing pytest.

These tests mock the Frappe API and check threshold + duplicate behavior.
They do not replace testing on a real Frappe site.
"""

import sys
import types
from unittest.mock import MagicMock


def load_module(monkeypatch):
    fake = types.ModuleType("frappe")
    fake.conf = {"interview_hr_email": "hr@example.test"}
    fake.utils = types.SimpleNamespace(flt=lambda value: float(value))
    fake.sendmail = MagicMock()
    fake.log_error = MagicMock()
    fake.db = types.SimpleNamespace(
        get_value=MagicMock(return_value="hr@example.test")
    )
    fake.get_doc = MagicMock(return_value=types.SimpleNamespace(
        insert=MagicMock()
    ))
    monkeypatch.setitem(sys.modules, "frappe", fake)
    sys.modules.pop("interview_scheduling.notifications", None)
    import interview_scheduling.notifications as module
    return module, fake


class FakeApplicant:
    doctype = "Applicant"
    name = "APP-0001"

    def __init__(self, score, already_sent=0):
        self.data = {
            "ai_score": score,
            "applicant_name": "Sample Applicant",
            "interview_notification_sent": already_sent,
        }
        self.db_set = MagicMock()

    def get(self, key):
        return self.data.get(key)


def test_score_at_or_below_threshold_does_nothing(monkeypatch):
    module, frappe = load_module(monkeypatch)
    module.maybe_schedule_interview(FakeApplicant(70))
    frappe.sendmail.assert_not_called()


def test_score_above_threshold_sends_email_and_logs(monkeypatch):
    module, frappe = load_module(monkeypatch)
    applicant = FakeApplicant(85)
    module.maybe_schedule_interview(applicant)
    frappe.sendmail.assert_called_once()
    frappe.get_doc.assert_called_once()
    applicant.db_set.assert_called_once_with(
        "interview_notification_sent", 1, update_modified=False
    )


def test_already_notified_record_is_skipped(monkeypatch):
    module, frappe = load_module(monkeypatch)
    module.maybe_schedule_interview(FakeApplicant(90, already_sent=1))
    frappe.sendmail.assert_not_called()
