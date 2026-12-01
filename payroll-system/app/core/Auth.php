<?php
class Auth
{
    private const MAX_FAILS = 5;
    private const LOCK_SECONDS = 300;

    public static function check(): bool { return !empty($_SESSION['user']); }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function id(): ?int { return self::check() ? (int)$_SESSION['user']['user_id'] : null; }
    public static function role(): ?string { return $_SESSION['user']['role'] ?? null; }

    public static function hasRole(array $roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    public static function login(array $u): void
    {
        session_regenerate_id(true);
        unset($_SESSION['fails'], $_SESSION['lock_until']);
        $_SESSION['user'] = [
            'user_id'  => (int)$u['user_id'],
            'username' => $u['username'],
            'role'     => $u['role'],
        ];
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    /** Re-reads the user so role changes and deleted accounts take effect immediately. */
    public static function refresh(): bool
    {
        $u = User::find((int)self::id());
        if (!$u) {
            self::logout();
            return false;
        }
        $_SESSION['user']['username'] = $u['username'];
        $_SESSION['user']['role'] = $u['role'];
        return true;
    }

    public static function lockedFor(): int
    {
        return max(0, (int)($_SESSION['lock_until'] ?? 0) - time());
    }

    public static function recordFailure(): void
    {
        $_SESSION['fails'] = (int)($_SESSION['fails'] ?? 0) + 1;
        if ($_SESSION['fails'] >= self::MAX_FAILS) {
            $_SESSION['lock_until'] = time() + self::LOCK_SECONDS;
            $_SESSION['fails'] = 0;
        }
    }
}
