<?php
class Router
{
    private array $routes;

    public function __construct(array $routes) { $this->routes = $routes; }

    public function dispatch(string $route): void
    {
        $route = trim($route, '/');
        $isApi = str_starts_with($route, 'api/');
        $fail = function (int $code, string $msg) use ($isApi): void {
            if ($isApi) {
                json_response(['ok' => false, 'error' => $msg], $code);
            }
            View::error($code, $msg);
            exit;
        };

        $def = $this->routes[$route] ?? null;
        if ($def === null) {
            $fail(404, 'Page not found.');
        }
        [$class, $method, $verbs, $access] = $def;

        if (!in_array($_SERVER['REQUEST_METHOD'], $verbs, true)) {
            $fail(405, 'Method not allowed.');
        }

        if ($access === 'guest') {
            if (Auth::check()) {
                redirect('dashboard');
            }
        } else {
            if (!Auth::check() || !Auth::refresh()) {
                if ($isApi) {
                    json_response(['ok' => false, 'error' => 'Authentication required.'], 401);
                }
                Session::start();
                flash('warning', 'Please sign in to continue.');
                redirect('auth/login');
            }
            if (is_array($access) && !Auth::hasRole($access)) {
                $fail(403, 'You do not have permission to access this page.');
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::verify()) {
            $fail(419, 'Security token missing or expired. Go back, refresh the page and try again.');
        }

        (new $class())->$method();
    }
}
