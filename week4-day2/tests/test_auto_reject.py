import sys
import types
from unittest.mock import MagicMock


def load_module(monkeypatch, threshold=20):
    fake = types.ModuleType("frappe")
    fake.db = types.SimpleNamespace(
        get_single_value=MagicMock(return_value=threshold)
    )
    fake.utils = types.SimpleNamespace(flt=lambda x: float(x))
    monkeypatch.setitem(sys.modules, "frappe", fake)
    sys.modules.pop("auto_reject", None)
    import auto_reject
    return auto_reject, fake


class Applicant:
    def __init__(self, score, status="Open"):
        self.data = {"ai_score": score, "status": status}
        self.status = status
        self.add_comment = MagicMock()

    def get(self, key):
        return self.data.get(key)


def test_below_threshold_rejects_and_comments(monkeypatch):
    module, _ = load_module(monkeypatch, 20)
    doc = Applicant(15)
    module.auto_reject_if_low(doc)
    assert doc.status == "Rejected"
    doc.add_comment.assert_called_once()


def test_equal_or_above_threshold_not_rejected(monkeypatch):
    module, _ = load_module(monkeypatch, 20)
    for score in (20, 25):
        doc = Applicant(score)
        module.auto_reject_if_low(doc)
        assert doc.status == "Open"
        doc.add_comment.assert_not_called()


def test_missing_score_is_ignored(monkeypatch):
    module, _ = load_module(monkeypatch)
    doc = Applicant(None)
    module.auto_reject_if_low(doc)
    assert doc.status == "Open"
    doc.add_comment.assert_not_called()


def test_already_rejected_does_not_add_duplicate_comment(monkeypatch):
    module, _ = load_module(monkeypatch)
    doc = Applicant(10, status="Rejected")
    module.auto_reject_if_low(doc)
    doc.add_comment.assert_not_called()
