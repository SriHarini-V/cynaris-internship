"""High-score applicant notification helpers for a Frappe app."""

import frappe


THRESHOLD = 70


def maybe_schedule_interview(doc, method=None):
    """Notify HR when an applicant score exceeds 70.

    Expected fields:
      - ai_score
      - applicant_name
      - interview_notification_sent (Check field, default 0)

    The function sends an email and creates a Notification Log entry.
    It does not automatically create a calendar event; it asks HR to
    schedule/consider an interview.
    """
    score = frappe.utils.flt(doc.get("ai_score") or 0)

    if score <= THRESHOLD:
        return

    if doc.get("interview_notification_sent"):
        return

    hr_email = frappe.conf.get("interview_hr_email")
    if not hr_email:
        frappe.log_error(
            "Set interview_hr_email in site_config.json.",
            "Interview scheduling notification not configured",
        )
        return

    applicant_name = doc.get("applicant_name") or doc.name
    subject = f"High-score applicant: {applicant_name}"
    message = (
        f"Applicant: {applicant_name}<br>"
        f"AI score: {score}<br><br>"
        "The applicant crossed the configured score threshold. "
        "Please review the application and consider scheduling an interview."
    )

    frappe.sendmail(
        recipients=[hr_email],
        subject=subject,
        message=message,
        reference_doctype=doc.doctype,
        reference_name=doc.name,
    )

    # Create an in-app notification for the configured HR user.
    # Frappe Notification Log's for_user expects a Frappe User ID.
    hr_user = frappe.db.get_value("User", {"email": hr_email}, "name")
    if hr_user:
        frappe.get_doc({
            "doctype": "Notification Log",
            "subject": subject,
            "email_content": message,
            "for_user": hr_user,
            "type": "Alert",
            "document_type": doc.doctype,
            "document_name": doc.name,
        }).insert(ignore_permissions=True)
    else:
        frappe.log_error(
            f"No Frappe User found for configured HR email: {hr_email}",
            "Interview notification inbox entry not created",
        )

    # Prevent duplicate notifications on later saves.
    doc.db_set("interview_notification_sent", 1, update_modified=False)
