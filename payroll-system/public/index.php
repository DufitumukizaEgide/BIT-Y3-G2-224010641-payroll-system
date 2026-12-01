<?php
// Front controller: every request enters here.
define('ROOT', dirname(__DIR__));
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

spl_autoload_register(function (string $class): void {
    foreach (['core', 'controllers', 'models'] as $dir) {
        $file = ROOT . "/app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require ROOT . '/app/core/helpers.php';

error_reporting(E_ALL);
if (config('app.debug')) {
    ini_set('display_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

set_exception_handler(function (Throwable $t): void {
    error_log((string)$t);
    $isApi = isset($_GET['route']) && str_starts_with((string)$_GET['route'], 'api/');
    $msg = config('app.debug') ? $t->getMessage() : 'Something went wrong. Please try again later.';
    if ($isApi) {
        json_response(['ok' => false, 'error' => $msg], 500);
    }
    View::error(500, $msg);
});

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

Session::start();

$router = new Router(require ROOT . '/config/routes.php');
$router->dispatch((string)($_GET['route'] ?? 'dashboard'));
