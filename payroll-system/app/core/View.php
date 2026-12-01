<?php
class View
{
    public static function render(string $__view, array $__data = []): void
    {
        extract($__data, EXTR_SKIP);
        $flashes = pull_flash();
        $user = Auth::user();
        require ROOT . '/app/views/layout/header.php';
        require ROOT . '/app/views/' . $__view . '.php';
        require ROOT . '/app/views/layout/footer.php';
    }

    public static function error(int $code, string $message): void
    {
        http_response_code($code);
        self::render('errors/error', ['title' => "Error $code", 'code' => $code, 'message' => $message]);
    }
}
