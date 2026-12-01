<?php
function config(string $key, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require ROOT . '/config/config.php';
    }
    $val = $cfg;
    foreach (explode('.', $key) as $part) {
        if (!is_array($val) || !array_key_exists($part, $val)) {
            return $default;
        }
        $val = $val[$part];
    }
    return $val;
}

/** Escape for HTML output. */
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function url(string $route, array $params = []): string
{
    return BASE_URL . '/index.php?' . http_build_query(['route' => $route] + $params);
}

function asset(string $path): string
{
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

function redirect(string $route, array $params = []): void
{
    header('Location: ' . url($route, $params));
    exit;
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function pull_flash(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(Csrf::token()) . '">';
}

function field_error(array $errors, string $field): string
{
    return '<span class="field-error" data-for="' . e($field) . '">' . e($errors[$field] ?? '') . '</span>';
}

function money($v): string
{
    return number_format((float)$v, 2);
}

function month_label(string $ym): string
{
    $d = DateTime::createFromFormat('!Y-m', $ym);
    return $d ? $d->format('F Y') : $ym;
}

function selected($a, $b): string
{
    return (string)$a === (string)$b ? ' selected' : '';
}

function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    exit;
}
