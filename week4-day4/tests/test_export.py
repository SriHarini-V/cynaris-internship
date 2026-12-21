import csv
import io
from api import build_csv


def test_csv_contains_header_and_rows():
    csv_text = build_csv([
        {"name": "APP-1", "applicant_name": "A, B", "ai_score": 75, "status": "Open"}
    ])
    rows = list(csv.DictReader(io.StringIO(csv_text)))
    assert len(rows) == 1
    assert rows[0]["name"] == "APP-1"
    assert rows[0]["applicant_name"] == "A, B"


def test_empty_export_has_header():
    csv_text = build_csv([])
    assert csv_text.splitlines()[0] == "name,applicant_name,ai_score,status"
