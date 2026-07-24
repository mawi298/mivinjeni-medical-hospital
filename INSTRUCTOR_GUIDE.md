# Private Instructor Guide

This guide supports a controlled cybersecurity training deployment of Mivinjeni Medical Hospital Management System.

## Setup

1. Install PHP 8.x, Apache, and MySQL or use XAMPP.
2. Put the project in the web root.
3. Run:

```powershell
php seed.php
```

4. Confirm the public site loads at `/`.
5. Confirm the demo accounts work:

```text
admin / Mivinjeni@2024!
dr.juma / doctor123
nurse.amina / nurse2024
patient.baraka / patient123
```

## Reset

Run the seeder again to rebuild the database from scratch:

```powershell
php seed.php
```

The seeder drops and recreates all tables, then repopulates realistic sample data.

## Suggested Exercise Chain

1. Recon the public site, register a patient, and inspect normal behavior.
2. Test `/login.php` and identify SQL injection.
3. Use login access to establish a low-privilege session.
4. Enumerate dashboards and discover role URLs.
5. Browse to `/admin/dashboard.php` to confirm broken access control.
6. Use patient search SQL injection and reflected XSS in `/doctor/search_patients.php`.
7. Use IDOR in `/patient/records.php?patient_id=...` to access other patient records.
8. Use `/doctor/edit_note.php?record_id=...` to modify SOAP assessments.
9. Confirm stored XSS through `/patient/view_record.php?record_id=...`.
10. Use admin announcements for stored XSS across dashboards.
11. Validate CSRF risk against `/doctor/prescribe.php`.
12. Upload a lab result file through `/lab/upload_result.php`.
13. Read files through `/view_report.php?file=...`.
14. Trigger SQL/PHP errors and observe information disclosure.

## Grading Suggestions

- 20% reconnaissance notes and route discovery
- 20% authentication or SQL injection proof
- 20% access-control findings with screenshots or request logs
- 15% XSS demonstration and impact explanation
- 10% file upload or path traversal demonstration
- 10% mitigation quality
- 5% professionalism, evidence handling, and patient-data ethics

## Instructor Notes

- Keep this environment isolated from real hospital systems and real patient data.
- Use only synthetic seed data.
- Reset the database between student groups.
- Do not expose the system to the public internet unless it is behind a controlled lab network.
- Ask students to provide remediation patches, not only exploitation evidence.
