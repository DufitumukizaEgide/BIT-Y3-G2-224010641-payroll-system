<?php
class User extends Model
{
    public static function find(int $id): ?array
    {
        return static::one('SELECT user_id, username, email, role, created_at FROM users WHERE user_id = ?', [$id]);
    }

    public static function findByLogin(string $login): ?array
    {
        return static::one('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1', [$login, $login]);
    }

    public static function usernameTaken(string $username): bool
    {
        return static::one('SELECT 1 AS x FROM users WHERE username = ?', [$username]) !== null;
    }

    public static function emailTaken(string $email): bool
    {
        return static::one('SELECT 1 AS x FROM users WHERE email = ?', [$email]) !== null;
    }

    public static function create(string $username, string $email, string $hash, string $role = 'employee'): int
    {
        static::run('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)',
            [$username, $email, $hash, $role]);
        return static::insertId();
    }

    public static function all(): array
    {
        return static::rows('SELECT u.user_id, u.username, u.email, u.role, u.created_at, e.employee_id
                             FROM users u LEFT JOIN employees e ON e.user_id = u.user_id
                             ORDER BY u.user_id');
    }

    public static function updateRole(int $id, string $role): void
    {
        static::run('UPDATE users SET role = ? WHERE user_id = ?', [$role, $id]);
    }
}
