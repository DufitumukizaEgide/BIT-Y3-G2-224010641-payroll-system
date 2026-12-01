-- ============================================================
-- Employee Payroll System: schema.sql
-- Requires MySQL 8.0.16+ or MariaDB 10.2+ (CHECK constraints)
-- Import:  mysql -u root -p < schema.sql
-- WARNING: drops and recreates all tables in payroll_db.
-- ============================================================

CREATE DATABASE IF NOT EXISTS payroll_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE payroll_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS payslips;
DROP TABLE IF EXISTS salaries;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- users
-- ------------------------------------------------------------
CREATE TABLE users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  email         VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','hr','employee') NOT NULL DEFAULT 'employee',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- employees
-- ------------------------------------------------------------
CREATE TABLE employees (
  employee_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  staff_no    VARCHAR(20)  NOT NULL,
  full_name   VARCHAR(100) NOT NULL,
  position    VARCHAR(80)  NOT NULL,
  department  VARCHAR(80)  NOT NULL,
  hire_date   DATE NOT NULL,
  user_id     INT UNSIGNED NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (employee_id),
  UNIQUE KEY uq_employees_staff_no (staff_no),
  UNIQUE KEY uq_employees_user (user_id),
  KEY idx_employees_name (full_name),
  KEY idx_employees_department (department),
  CONSTRAINT fk_employees_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- salaries
-- ------------------------------------------------------------
CREATE TABLE salaries (
  salary_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  employee_id  INT UNSIGNED NOT NULL,
  basic_salary DECIMAL(12,2) NOT NULL,
  allowances   DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  deductions   DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  net_pay      DECIMAL(12,2) NOT NULL,
  `month`      CHAR(7) NOT NULL COMMENT 'Format YYYY-MM',
  PRIMARY KEY (salary_id),
  UNIQUE KEY uq_salary_employee_month (employee_id, `month`),
  KEY idx_salaries_month (`month`),
  CONSTRAINT fk_salaries_employee FOREIGN KEY (employee_id)
    REFERENCES employees (employee_id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_basic_positive CHECK (basic_salary > 0),
  CONSTRAINT chk_allow_nonneg   CHECK (allowances >= 0),
  CONSTRAINT chk_deduct_nonneg  CHECK (deductions >= 0),
  CONSTRAINT chk_net_formula    CHECK (net_pay = basic_salary + allowances - deductions),
  CONSTRAINT chk_net_nonneg     CHECK (net_pay >= 0),
  CONSTRAINT chk_month_format   CHECK (`month` REGEXP '^[0-9]{4}-(0[1-9]|1[0-2])$')
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- payslips
-- ------------------------------------------------------------
CREATE TABLE payslips (
  payslip_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  salary_id      INT UNSIGNED NOT NULL,
  generated_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  pdf_path       VARCHAR(255) NULL,
  status         ENUM('draft','issued','void') NOT NULL DEFAULT 'draft',
  PRIMARY KEY (payslip_id),
  KEY idx_payslips_salary (salary_id),
  KEY idx_payslips_status (status),
  CONSTRAINT fk_payslips_salary FOREIGN KEY (salary_id)
    REFERENCES salaries (salary_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
