"""CSV export endpoint for shortlisted Job Applicant records."""

import csv
import io

import frappe
from frappe import _


def build_csv(rows):
    output = io.StringIO(newline="")
    fieldnames = ["name", "applicant_name", "ai_score", "status"]
    writer = csv.DictWriter(output, fieldnames=fieldnames, extrasaction="ignore")
    writer.writeheader()
    for row in rows:
        writer.writerow(dict(row))
    return output.getvalue()


@frappe.whitelist()
def export_shortlisted():
    """Return CSV for applicants with an AI score of at least 60."""
    if not frappe.has_permission("Job Applicant", "read"):
        frappe.throw(_("You do not have permission to export applicants."), frappe.PermissionError)

    rows = frappe.get_all(
        "Job Applicant",
        filters=[["ai_score", ">=", 60]],
        fields=["name", "applicant_name", "ai_score", "status"],
        order_by="ai_score desc",
    )

    return build_csv(rows)
