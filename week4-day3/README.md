# Week 4 Day 3 — Candidate Pipeline Kanban View

Frappe project task: configure the **Job Applicant** list as a Kanban board grouped by `status`.

## Included
- `kanban_setup.js`: client-side list view setting.
- `status_workflow.md`: suggested seven status values and setup checks.

## Important
Kanban availability and drag-and-drop behavior depend on the installed Frappe version and DocType configuration. The supplied starter snippet uses `kanban_column_field`; verify that property against your installed version. Do not assume this file alone creates a Kanban board or enforces workflow transitions.
