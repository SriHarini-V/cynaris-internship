1. Open DocType **ATS Dashboard Config** and confirm it is a Single DocType.
2. Add numeric field `auto_reject_below`; set a business-approved threshold.
3. Confirm `Job Applicant` has `ai_score` and `status`, and that `Rejected` is a valid status option.
4. Add the function to your custom app and merge the `before_save` hook.
5. Test scores below, equal to, above threshold, and a missing score.
6. Confirm the comment appears once and the record status changes as expected.

Security/business note: automatic rejection is a consequential hiring decision. Use a threshold approved by the organization, retain an audit comment, and have the responsible HR team validate the workflow before production use.
