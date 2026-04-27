# CW-06 — MySQL + PHP (`cw06_submission`)

This folder is structured to match the CW-06 guided steps:

- **`test_conn.php`**: browser connection sanity check  
- **`db.php`**: shared DB connection helper (used by other pages)
- **`create_employee.php`, `read_employees.php`, `update_employee.php`, `delete_employee.php`**: CRUD demos
- **`employee_demo.php`**: required mini build (HTML form → PHP → MySQL, external CSS)
- **`css/style.css`**: external stylesheet
- **`sql-notes.txt`**: CREATE/INSERT/verification queries

## Secrets / public repo safety

Never commit passwords in a **public** GitHub repository.

1. Copy the template:

```bash
cp config.local.php.example config.local.php
```

2. Edit **`config.local.php`** with your real codd/MySQL credentials.

`config.local.php` is ignored via `.gitignore` and must stay local/untracked.

## Deploy on `codd`

Upload this entire folder under your web-visible path (typically `~campus-id/<your-folder>/...`).
