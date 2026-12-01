-- ============================================================
-- Employee Payroll System: seed.sql
-- Import AFTER schema.sql:  mysql -u root -p payroll_db < seed.sql
--
-- Test accounts (change these passwords outside of testing):
--   admin       / Admin@123   (role: admin)
--   hr_officer  / Hr@12345    (role: hr)
--   amina.k     / Emp@12345   (role: employee, linked to EMP-003)
--
-- Passwords are stored as bcrypt hashes created for PHP password_verify().
-- Amounts are illustrative values in a single currency.
-- ============================================================

USE payroll_db;

INSERT INTO users (user_id, username, email, password_hash, role) VALUES
  (1, 'admin', 'admin@payroll.test', '$2y$12$G7dNxZir37DbSbKcj/s/7eqFXsvrZ6ZyUlDGlkn3yccSXxPOKmhUK', 'admin'),
  (2, 'hr_officer', 'hr@payroll.test', '$2y$12$IRmyZcFFBJyV45lgbkWDcuEPhvv7wLxYo0039NzQdHudY9Dz8/NgG', 'hr'),
  (3, 'amina.k', 'amina.k@payroll.test', '$2y$12$koD6.lG4zeVDKagNed06Hul7ZqybpToXFFoG9yNCfcKjQbr1JTpHW', 'employee');

INSERT INTO employees (employee_id, staff_no, full_name, position, department, hire_date, user_id) VALUES
  (1, 'EMP-001', 'Grace Uwase', 'HR Manager', 'Human Resources', '2019-03-04', NULL),
  (2, 'EMP-002', 'Jean Claude Habimana', 'Senior Accountant', 'Finance', '2018-07-16', NULL),
  (3, 'EMP-003', 'Amina Kamanzi', 'Software Developer', 'IT', '2021-01-11', 3),
  (4, 'EMP-004', 'John Mugisha', 'Accountant', 'Finance', '2022-05-23', NULL),
  (5, 'EMP-005', 'Aline Mukamana', 'Network Administrator', 'IT', '2020-09-07', NULL),
  (6, 'EMP-006', 'Eric Niyonzima', 'Sales Executive', 'Sales', '2023-02-13', NULL),
  (7, 'EMP-007', 'Diane Ingabire', 'Marketing Officer', 'Sales', '2022-11-01', NULL),
  (8, 'EMP-008', 'Patrick Nsengiyumva', 'Driver', 'Operations', '2017-06-19', NULL),
  (9, 'EMP-009', 'Sandrine Uwimana', 'Operations Supervisor', 'Operations', '2019-10-28', NULL),
  (10, 'EMP-010', 'Kevin Bizimana', 'Junior Developer', 'IT', '2024-03-18', NULL);

-- net_pay = basic_salary + allowances - deductions
INSERT INTO salaries (salary_id, employee_id, basic_salary, allowances, deductions, net_pay, `month`) VALUES
  (1, 1, 1200000.00, 250000.00, 180000.00, 1270000.00, '2026-08'),
  (2, 1, 1200000.00, 250000.00, 180000.00, 1270000.00, '2026-09'),
  (3, 1, 1200000.00, 250000.00, 180000.00, 1270000.00, '2026-10'),
  (4, 2, 1100000.00, 200000.00, 165000.00, 1135000.00, '2026-08'),
  (5, 2, 1100000.00, 200000.00, 165000.00, 1135000.00, '2026-09'),
  (6, 2, 1100000.00, 200000.00, 165000.00, 1135000.00, '2026-10'),
  (7, 3, 950000.00, 150000.00, 140000.00, 960000.00, '2026-08'),
  (8, 3, 950000.00, 150000.00, 140000.00, 960000.00, '2026-09'),
  (9, 3, 950000.00, 170000.00, 140000.00, 980000.00, '2026-10'),
  (10, 4, 800000.00, 120000.00, 110000.00, 810000.00, '2026-08'),
  (11, 4, 800000.00, 120000.00, 110000.00, 810000.00, '2026-09'),
  (12, 4, 800000.00, 120000.00, 110000.00, 810000.00, '2026-10'),
  (13, 5, 900000.00, 140000.00, 125000.00, 915000.00, '2026-08'),
  (14, 5, 900000.00, 140000.00, 125000.00, 915000.00, '2026-09'),
  (15, 5, 900000.00, 140000.00, 125000.00, 915000.00, '2026-10'),
  (16, 6, 650000.00, 100000.00, 85000.00, 665000.00, '2026-08'),
  (17, 6, 650000.00, 100000.00, 85000.00, 665000.00, '2026-09'),
  (18, 6, 650000.00, 120000.00, 85000.00, 685000.00, '2026-10'),
  (19, 7, 700000.00, 90000.00, 92000.00, 698000.00, '2026-08'),
  (20, 7, 700000.00, 90000.00, 92000.00, 698000.00, '2026-09'),
  (21, 7, 700000.00, 90000.00, 92000.00, 698000.00, '2026-10'),
  (22, 8, 420000.00, 60000.00, 45000.00, 435000.00, '2026-08'),
  (23, 8, 420000.00, 60000.00, 45000.00, 435000.00, '2026-09'),
  (24, 8, 420000.00, 60000.00, 45000.00, 435000.00, '2026-10'),
  (25, 9, 780000.00, 110000.00, 105000.00, 785000.00, '2026-08'),
  (26, 9, 780000.00, 110000.00, 105000.00, 785000.00, '2026-09'),
  (27, 9, 780000.00, 130000.00, 105000.00, 805000.00, '2026-10'),
  (28, 10, 600000.00, 80000.00, 70000.00, 610000.00, '2026-08'),
  (29, 10, 600000.00, 80000.00, 70000.00, 610000.00, '2026-09'),
  (30, 10, 600000.00, 80000.00, 70000.00, 610000.00, '2026-10');

INSERT INTO payslips (payslip_id, salary_id, generated_date, pdf_path, status) VALUES
  (1, 1, '2026-09-01 09:00:00', 'storage/payslips/payslip_1.pdf', 'issued'),
  (2, 4, '2026-09-01 09:05:00', 'storage/payslips/payslip_2.pdf', 'issued'),
  (3, 7, '2026-09-01 09:10:00', 'storage/payslips/payslip_3.pdf', 'issued'),
  (4, 8, '2026-10-01 09:10:00', 'storage/payslips/payslip_4.pdf', 'issued'),
  (5, 5, '2026-10-01 09:05:00', 'storage/payslips/payslip_5.pdf', 'void'),
  (6, 5, '2026-10-02 10:30:00', 'storage/payslips/payslip_6.pdf', 'issued'),
  (7, 9, '2026-11-01 09:10:00', NULL, 'draft');
