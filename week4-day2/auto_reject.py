"""Configurable low-score rejection for the Frappe Job Applicant DocType."""

import frappe


def auto_reject_if_low(doc, method=None):
    """Reject an applicant when ai_score is below ATS Dashboard Config threshold."""
    threshold = frappe.db.get_single_value(
        "ATS Dashboard Config", "auto_reject_below"
    )

    # Keep a safe fallback matching the supplied starter task.
    threshold = frappe.utils.flt(threshold if threshold is not None else 20)
    score = doc.get("ai_score")

    # A missing score is not treated as zero; wait until screening has completed.
    if score is None or score == "":
        return

    score = frappe.utils.flt(score)
    if score >= threshold:
        return

    if doc.get("status") == "Rejected":
        return

    doc.status = "Rejected"
    doc.add_comment(
        "Comment",
        f"Auto-rejected: AI score {score:g} below threshold {threshold:g}",
    )
