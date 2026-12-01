<?php
class Payslip extends Model
{
    private static function buildWhere(?int $employeeId, bool $issuedOnly): array
    {
        $w = [];
        $p = [];
        if ($employeeId !== null) {
            $w[] = 'e.employee_id = ?';
            $p[] = $employeeId;
        }
        if ($issuedOnly) {
            $w[] = "p.status = 'issued'";
        }
        return [$w ? ' WHERE ' . implode(' AND ', $w) : '', $p];
    }

    private const FROM = ' FROM payslips p JOIN salaries s ON s.salary_id = p.salary_id
                           JOIN employees e ON e.employee_id = s.employee_id';

    public static function paginate(?int $employeeId, bool $issuedOnly, int $limit, int $offset): array
    {
        [$where, $p] = self::buildWhere($employeeId, $issuedOnly);
        return static::rows('SELECT p.payslip_id, p.generated_date, p.pdf_path, p.status, s.salary_id, s.`month`,
                             s.net_pay, e.employee_id, e.staff_no, e.full_name' . self::FROM . $where .
                            ' ORDER BY p.generated_date DESC, p.payslip_id DESC LIMIT ? OFFSET ?',
            array_merge($p, [$limit, $offset]));
    }

    public static function count(?int $employeeId, bool $issuedOnly): int
    {
        [$where, $p] = self::buildWhere($employeeId, $issuedOnly);
        return (int)static::one('SELECT COUNT(*) AS c' . self::FROM . $where, $p)['c'];
    }

    public static function find(int $id): ?array
    {
        return static::one('SELECT p.payslip_id, p.generated_date, p.pdf_path, p.status,
                            s.salary_id, s.basic_salary, s.allowances, s.deductions, s.net_pay, s.`month`,
                            e.employee_id, e.staff_no, e.full_name, e.position, e.department, e.hire_date,
                            e.user_id AS employee_user_id' . self::FROM . ' WHERE p.payslip_id = ?', [$id]);
    }

    public static function activeExists(int $salaryId): bool
    {
        return static::one("SELECT 1 AS x FROM payslips WHERE salary_id = ? AND status <> 'void' LIMIT 1", [$salaryId]) !== null;
    }

    public static function createDraft(int $salaryId): int
    {
        static::run("INSERT INTO payslips (salary_id, status) VALUES (?, 'draft')", [$salaryId]);
        return static::insertId();
    }

    public static function markIssued(int $id, string $path): void
    {
        static::run("UPDATE payslips SET pdf_path = ?, status = 'issued' WHERE payslip_id = ?", [$path, $id]);
    }

    public static function setStatus(int $id, string $status): void
    {
        static::run('UPDATE payslips SET status = ? WHERE payslip_id = ?', [$status, $id]);
    }

    public static function countByStatus(): array
    {
        $out = ['draft' => 0, 'issued' => 0, 'void' => 0];
        foreach (static::rows('SELECT status, COUNT(*) AS c FROM payslips GROUP BY status') as $r) {
            $out[$r['status']] = (int)$r['c'];
        }
        return $out;
    }
}
