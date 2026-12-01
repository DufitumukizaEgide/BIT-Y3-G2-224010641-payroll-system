<?php
abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function abort(int $code, string $message): void
    {
        View::error($code, $message);
        exit;
    }

    /** Integer from POST or GET, or null if missing/invalid. */
    protected function intParam(string $key): ?int
    {
        $v = $_POST[$key] ?? $_GET[$key] ?? null;
        $i = filter_var($v, FILTER_VALIDATE_INT);
        return $i === false ? null : (int)$i;
    }

    protected function pager(int $total, string $route, array $params = []): array
    {
        $per = (int)config('app.per_page', 10);
        $pages = max(1, (int)ceil($total / $per));
        $page = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
        return ['page' => $page, 'pages' => $pages, 'per' => $per,
                'offset' => ($page - 1) * $per, 'route' => $route, 'params' => $params];
    }
}
