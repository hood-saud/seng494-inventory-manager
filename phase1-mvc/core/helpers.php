<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function url(string $route, array $params = []): string
{
    return 'index.php?'.http_build_query(['route' => $route] + $params);
}
function redirect(string $route): never
{
    header('Location: '.url($route), true, 303);
    exit;
}
function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__.'/../views/layout/header.php';
    require __DIR__.'/../views/'.$view.'.php';
    require __DIR__.'/../views/layout/footer.php';
}
function fail(int $code, string $message): never
{
    http_response_code($code);
    render('error', ['title' => 'Request error', 'message' => $message]);
    exit;
}
function text_input(string $key, array $source): string
{
    $value = $source[$key] ?? '';
    if (! is_string($value)) {
        fail(400, 'Invalid input format.');
    }

    return trim($value);
}
function record_id(): int
{
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
    if (! $id) {
        fail(400, 'Invalid record ID.');
    }

    return $id;
}
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">';
}
function check_csrf(): void
{
    $token = $_POST['csrf_token'] ?? null;
    if (! is_string($token) || ! hash_equals(csrf_token(), $token)) {
        fail(419, 'This form expired. Reload the page and try again.');
    }
}
function require_login(): void
{
    if (empty($_SESSION['user'])) {
        redirect('login');
    }
}
function is_admin(): bool
{
    return ($_SESSION['user']['role'] ?? '') === 'admin';
}
function require_admin(): void
{
    require_login();
    if (! is_admin()) {
        fail(403, 'Only administrators can change inventory.');
    }
}
function valid_name(string $name, int $max = 120): bool
{
    return mb_check_encoding($name, 'UTF-8') && mb_strlen($name) >= 2 && mb_strlen($name) <= $max
        && ! preg_match('/[\x00-\x1f\x7f]/u', $name);
}
function page_number(): int
{
    $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]);
    if (! $page) {
        fail(400, 'Invalid page number.');
    }

    return $page;
}
