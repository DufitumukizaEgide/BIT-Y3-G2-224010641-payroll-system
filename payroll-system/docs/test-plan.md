# Test Plan

Test accounts: `admin / Admin@123`, `hr_officer / Hr@12345`, `amina.k / Emp@12345`.
Reset the database (`schema.sql` then `seed.sql`) before a full run. Record the result and save a screenshot as `docs/screenshots/TC-xx.png`.

| ID | Area | Scenario | Steps | Expected result | Type | Result |
|---|---|---|---|---|---|---|
| TC-01 | Register | Valid registration | Register `newuser`, `new@test.com`, `Passw0rdX` | Account created, redirected to login; row in `users` has a bcrypt hash and role `employee` | Happy | |
| TC-02 | Register | Duplicate email | Register with `hr@payroll.test` | Error "already registered"; no new row | Failure | |
| TC-03 | Login | Correct credentials | Sign in as `hr_officer` | Redirect to dashboard with welcome message | Happy | |
| TC-04 | Login | Wrong password | Sign in as `hr_officer` with a wrong password | Generic error; no session; after 5 failures a lock message | Failure | |
| TC-05 | Access | Guest opens protected page | While signed out open `?route=employees` | Redirect to login | Failure | |
| TC-06 | Authorisation | Employee opens HR page | Sign in as `amina.k`, open `?route=salaries` | 403 page | Failure | |
| TC-07 | Employee CRUD | Create employee | HR adds a valid employee | Redirect to list; employee appears | Happy | |
| TC-08 | Employee CRUD | Duplicate staff number | Create employee with staff no. `EMP-001` | Validation error on staff number; no insert | Failure | |
| TC-09 | Employee CRUD | Update and delete | Edit a name; delete the employee created in TC-07 | Changes saved; row removed | Happy | |
| TC-10 | Employee CRUD | Delete employee with salaries | Try deleting `EMP-001` | Blocked with message; data intact | Failure | |
| TC-11 | Salary CRUD | Create salary | Add salary for `EMP-004`, month `2026-11`, basic 800000, allowances 100000, deductions 90000 | Saved; net pay shows 810,000.00 | Happy | |
| TC-12 | Salary CRUD | Duplicate month | Add another record for `EMP-004`, `2026-11` | Rejected with message | Failure | |
| TC-13 | Salary CRUD | Deductions exceed pay | Basic 100000, allowances 0, deductions 150000 | Rejected (client and server) | Failure | |
| TC-14 | Payslip | Generate payslip | Click "Generate payslip" on the TC-11 record | Payslip shown with status `issued`; PDF opens and download works | Happy | |
| TC-15 | Payslip | Edit after issue | Try to open edit for a record with an issued payslip (URL `salaries/edit&id=1`) | Blocked with message | Failure | |
| TC-16 | Payslip | Another employee's payslip | As `amina.k` open `payslips/show&id=1` (belongs to EMP-001) | 403 page | Failure | |
| TC-17 | API | Live search | As HR type `jo` in the employee search box | Results appear without page reload | Happy | |
| TC-18 | API | Unauthorised API call | Signed out, open `?route=api/employees/search&q=jo` | JSON 401 response | Failure | |
| TC-19 | Security | CSRF | Remove or alter the hidden `csrf_token` in dev tools and submit a form | Error 419; nothing changed | Failure | |
| TC-20 | Security | XSS | Create an employee named `<script>alert(1)</script>` (client pattern may block it; disable via dev tools) | Rejected by name validation; if stored elsewhere it displays as text | Failure | |
| TC-21 | Security | SQL injection | Search for `' OR '1'='1` | No extra rows, no error | Failure | |
| TC-22 | Responsive | Mobile layout | View lists and forms at 360px width | No horizontal page scroll; tables become stacked cards | Happy | |
| TC-23 | Void | Void and regenerate | Void an issued payslip, edit the salary, generate again | New payslip issued; old one shows `void` | Happy | |
| TC-24 | Admin | Role change | Admin sets `amina.k` to `hr` | On her next request she can open salaries | Happy | |
