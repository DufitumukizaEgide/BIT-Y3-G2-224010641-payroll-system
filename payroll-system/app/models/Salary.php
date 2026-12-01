<?php
class Salary extends Model
{
    private const SELECT = "SELECT s.*, e.staff_no, e.full_name,
        (SELECT p.payslip_id FROM payslips p WHERE p.salary_id = s.salary_id AND p.status <> 'void'
          ORDER BY p.payslip_id DESC LIMIT 1) AS payslip_id,
        (SELECT p.status FROM payslips p WHERE p.salary_id = s.salary_id AND p.status <> 'void'
          ORDER BY p.payslip_id DESC LIMIT 1) AS payslip_status
        FROM salaries s JOIN employees e ON e.employee_id = s.employee_id";

    private static function buildWhere(?string $month, ?int $employeeId): array
    {
        $w = [];
        $p = [];
        if ($month) {
            $w[] = 's.`month` = ?';
            $p[] = $month;
        }
        if ($employeeId) {
            $w[] = 's.employee_id = ?';
            $p[] = $employeeId;
        }
        return [$w ? ' WHERE ' . implode(' AND ', $w) : '', $p];
    }

    public static function paginate(?string $month, ?int $employeeId, int $limit, int $offset): array
    {
        [$where, $p] = self::buildWhere($month, $employeeId);
        return static::rows(self::SELECT . $where . ' ORDER BY s.`month` DESC, e.full_name LIMIT ? OFFSET ?',
            array_merge($p, [$limit, $offset]));
    }

    public static function count(?string $month, ?int $employeeId): int
    {
        [$where, $p] = self::buildWhere($month, $employeeId);
        return (int)static::one('SELECT COUNT(*) AS c FROM salaries s' . $where, $p)['c'];
    }

    public static function forEmployee(int $employeeId): array
    {
        return static::rows(self::SELECT . ' WHERE s.employee_id = ? ORDER BY s.`month` DESC', [$employeeId]);
    }

    public static function months(): array
    {
        return array_column(static::rows('SELECT DISTINCT `month` FROM salaries ORDER BY `month` DESC'), 'month');
    }

    public static function find(int $id): ?array
    {
        return static::one('SELECT s.*, e.staff_no, e.full_name FROM salaries s
                            JOIN employees e ON e.employee_id = s.employee_id WHERE s.salary_id = ?', [$id]);
    }

    public static function cents(string $amount): int
    {
        return (int)round(((float)$amount) * 100);
    }

    public static function net(string $basic, string $allow, string $deduct): string
    {
        $c = self::cents($basic) + self::cents($allow) - self::cents($deduct);
        return number_format($c / 100, 2, '.', '');
    }

    public static function monthTaken(int $employeeId, string $month, ?int $exceptId): bool
    {
        return static::one('SELECT 1 AS x FROM salaries WHERE employee_id = ? AND `month` = ? AND salary_id <> ?',
            [$employeeId, $month, (int)$exceptId]) !== null;
    }

    public static function create(array $d): int
    {
        static::run('INSERT INTO salaries (employee_id, basic_salary, allowances, deductions, net_pay, `month`)
                     VALUES (?, ?, ?, ?, ?, ?)',
            [(int)$d['employee_id'], $d['basic_salary'], $d['allowances'], $d['deductions'],
             self::net($d['basic_salary'], $d['allowances'], $d['deductions']), $d['month']]);
        return static::insertId();
    }

    public static function update(int $id, array $d): void
    {
        static::run('UPDATE salaries SET basic_salary = ?, allowances = ?, deductions = ?, net_pay = ?
                     WHERE salary_id = ?',
            [$d['basic_salary'], $d['allowances'], $d['deductions'],
             self::net($d['basic_salary'], $d['allowances'], $d['deductions']), $id]);
    }

    public static function delete(int $id): void
    {
        static::run('DELETE FROM salaries WHERE salary_id = ?', [$id]);
    }

    public static function hasPayslips(int $id): bool
    {
        return static::one('SELECT 1 AS x FROM payslips WHERE salary_id = ? LIMIT 1', [$id]) !== null;
    }

    public static function hasIssuedPayslip(int $id): bool
    {
        return static::one("SELECT 1 AS x FROM payslips WHERE salary_id = ? AND status = 'issued' LIMIT 1", [$id]) !== null;
    }

    public static function latestMonthSummary(): ?array
    {
        return static::one('SELECT `month`, COUNT(*) AS records, SUM(net_pay) AS total_net FROM salaries
                            WHERE `month` = (SELECT MAX(`month`) FROM salaries) GROUP BY `month`');
    }
}
