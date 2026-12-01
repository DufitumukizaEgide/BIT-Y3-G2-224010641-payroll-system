# Employee Payroll System

Vanilla PHP (MVC, PDO), MySQL, HTML5/CSS3 and JavaScript. No frameworks or libraries.
Manages employees, monthly salaries, deductions and payslips (HTML view and generated PDF).

## Requirements
- PHP 8.1 or newer with `pdo_mysql`, `mbstring` and `iconv` (all enabled in a default XAMPP/WAMP)
- MySQL 8.0.16+ or MariaDB 10.2+ (needed for CHECK constraints)
- Apache (XAMPP / WAMP / LAMP) or PHP's built-in server

## Setup
1. Copy the `payroll-system` folder to your web root (for XAMPP: `C:\xampp\htdocs\payroll-system`).
2. Create the database and load the data (phpMyAdmin "Import" tab, or command line):
   ```
   mysql -u root -p < database/schema.sql
   mysql -u root -p payroll_db < database/seed.sql
   ```
   `schema.sql` drops and recreates the tables, so only run it on a database you can reset.
3. Edit database credentials in `config/config.php` (defaults: host `127.0.0.1`, database `payroll_db`, user `root`, empty password).
4. Make sure `storage/payslips/` is writable by the web server (on Linux: `chmod 775 storage/payslips`).
5. Open **`http://localhost/payroll-system/public/`** (the `public/` folder is the web root; do not browse the project root).

Alternative without Apache: `php -S localhost:8000 -t public`, then open `http://localhost:8000/`.

## Database credentials
| Setting | Default | Where |
|---|---|---|
| Host / port | `127.0.0.1` / `3306` | `config/config.php` |
| Database | `payroll_db` | created by `schema.sql` |
| User / password | `root` / (empty) | change for any real deployment |

## Test accounts (from `seed.sql`)
| Username | Password | Role |
|---|---|---|
| `admin` | `Admin@123` | admin: everything, including users and roles |
| `hr_officer` | `Hr@12345` | hr: employees, salaries, payslips |
| `amina.k` | `Emp@12345` | employee: own payslips only (linked to EMP-003) |

New registrations always get the `employee` role; an admin changes roles and links accounts on the Users page.

## Routes
All routes go through `public/index.php?route=...`. Every POST needs a valid CSRF token.

| Method | Route | Purpose | Access |
|---|---|---|---|
| GET/POST | `auth/login` | Sign in | guest |
| GET/POST | `auth/register` | Register | guest |
| POST | `auth/logout` | Sign out | any user |
| GET | `dashboard` | Summary | any user |
| GET | `employees` | List, pagination, live search | hr, admin |
| GET/POST | `employees/create` | Create | hr, admin |
| GET | `employees/show?id=` | View + salary history | hr, admin |
| GET/POST | `employees/edit?id=` | Update | hr, admin |
| POST | `employees/delete` | Delete (blocked if salaries exist) | hr, admin |
| GET | `salaries` | List with month/employee filters | hr, admin |
| GET/POST | `salaries/create` | Create | hr, admin |
| GET/POST | `salaries/edit?id=` | Update amounts (blocked once payslip issued) | hr, admin |
| POST | `salaries/delete` | Delete (blocked if payslips exist) | hr, admin |
| GET | `payslips` | List (employees see only their issued ones) | any user |
| GET | `payslips/show?id=` | Printable payslip | owner, hr, admin |
| GET | `payslips/download?id=` | PDF, access checked every time | owner, hr, admin |
| POST | `payslips/generate` | Create payslip + PDF | hr, admin |
| POST | `payslips/void` | Void a payslip | hr, admin |
| GET | `users` | List users | admin |
| POST | `users/update` | Change role, link employee | admin |
| GET | `api/employees/search&q=` | JSON live search | hr, admin |

### JSON API
`GET public/index.php?route=api/employees/search&q=jo` returns:
```json
{"ok": true, "count": 1, "data": [{"employee_id": 4, "staff_no": "EMP-004", "full_name": "John Mugisha",
  "position": "Accountant", "department": "Finance", "hire_date": "2022-05-23",
  "show_url": "...", "edit_url": "..."}]}
```
Errors: `401` not logged in, `403` wrong role, `400` term over 50 characters. Max 20 results.

## Project structure
```
config/      config.php (DB + app settings), routes.php (route table)
public/      index.php (front controller), assets/css, assets/js   <- web root
app/core/    Router, Database, Model, Controller, View, Session, Csrf, Auth, Validator, PdfBuilder, PayslipPdf, helpers
app/models/  User, Employee, Salary, Payslip   (the only place SQL lives)
app/controllers/  Auth, Dashboard, Employee, Salary, Payslip, User, Api
app/views/   layout/, auth/, dashboard/, employees/, salaries/, payslips/, users/, errors/
storage/payslips/  generated PDFs (never served directly; downloaded through a controller)
database/    schema.sql, seed.sql
docs/        test-plan.md, screenshots/ (test evidence)
```

## CRUD coverage
- **employees**: full CRUD
- **salaries**: full CRUD
- **payslips**: create (generate) and read; status can be changed to void
- **users**: register, login, list, role/link update

## Security measures
- PDO prepared statements everywhere, emulation off, ints bound as ints
- `htmlspecialchars()` through the `e()` helper on all output; the live search renders with `textContent`
- CSRF token on every POST (forms and Fetch via `X-CSRF-Token`), checked centrally in the router with `hash_equals()`
- Server-side validation for all input (`Validator`), client-side validation as a convenience only
- `password_hash()` / `password_verify()`; session ID regenerated at login; HttpOnly + SameSite cookies; 30-minute idle timeout
- Role checks in the router for every route, ownership checks on payslip view/download, role re-read from the database on each request
- Login throttling: 5 failures lock the session for 5 minutes
- Uploads/PDFs outside the public folder, `.htaccess` deny rules on non-public folders, security headers

## Known limitations
- Login throttling is per session, so a script that discards cookies can bypass it. Add an IP-based attempts table for production.
- Two simultaneous "generate payslip" clicks could create two payslips; the salary page hides the button once one exists.
- The PDF is a simple text-based one-page payslip written by a small built-in generator.
- Deductions and allowances are single totals per month (no itemised lines or tax tables).
- The seeded issued payslips reference PDF files that do not exist yet. Void and regenerate one (HR/admin) to create the real file.

## Test evidence
See `docs/test-plan.md`. Save one screenshot per test case in `docs/screenshots/` named `TC-01.png`, `TC-02.png` and so on, then fill in the Result column.
