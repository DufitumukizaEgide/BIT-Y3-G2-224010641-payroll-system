<?php
class Employee extends Model
{
    public static function paginate(int $limit, int $offset): array
    {
        return static::rows('SELECT * FROM employees ORDER BY full_name LIMIT ? OFFSET ?', [$limit, $offset]);
    }

    public static function count(): int
    {
        return (int)static::one('SELECT COUNT(*) AS c FROM employees')['c'];
    }

    /** All employees (for dropdowns). */
    public static function options(): array
    {
        return static::rows('SELECT employee_id, staff_no, full_name, user_id FROM employees ORDER BY full_name');
    }

    public static function find(int $id): ?array
    {
        return static::one('SELECT * FROM employees WHERE employee_id = ?', [$id]);
    }

    public static function findByUserId(int $userId): ?array
    {
        return static::one('SELECT * FROM employees WHERE user_id = ?', [$userId]);
    }

    public static function search(string $q, int $limit = 20): array
    {
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
        return static::rows(
            'SELECT employee_id, staff_no, full_name, position, department, hire_date FROM employees
             WHERE full_name LIKE ? OR staff_no LIKE ? OR department LIKE ? OR position LIKE ?
             ORDER BY full_name LIMIT ?',
            [$like, $like, $like, $like, $limit]
        );
    }

    public static function staffNoTaken(string $staffNo, ?int $exceptId): bool
    {
        return static::one('SELECT 1 AS x FROM employees WHERE staff_no = ? AND employee_id <> ?',
            [$staffNo, (int)$exceptId]) !== null;
    }

    public static function create(array $d): int
    {
        static::run('INSERT INTO employees (staff_no, full_name, position, department, hire_date) VALUES (?, ?, ?, ?, ?)',
            [$d['staff_no'], $d['full_name'], $d['position'], $d['department'], $d['hire_date']]);
        return static::insertId();
    }

    public static function update(int $id, array $d): void
    {
        static::run('UPDATE employees SET staff_no = ?, full_name = ?, position = ?, department = ?, hire_date = ?
                     WHERE employee_id = ?',
            [$d['staff_no'], $d['full_name'], $d['position'], $d['department'], $d['hire_date'], $id]);
    }

    public static function delete(int $id): void
    {
        static::run('DELETE FROM employees WHERE employee_id = ?', [$id]);
    }

    public static function hasSalaries(int $id): bool
    {
        return static::one('SELECT 1 AS x FROM salaries WHERE employee_id = ? LIMIT 1', [$id]) !== null;
    }

    public static function unlinkUser(int $userId): void
    {
        static::run('UPDATE employees SET user_id = NULL WHERE user_id = ?', [$userId]);
    }

    public static function linkUser(int $employeeId, int $userId): void
    {
        static::run('UPDATE employees SET user_id = ? WHERE employee_id = ?', [$userId, $employeeId]);
    }
}
