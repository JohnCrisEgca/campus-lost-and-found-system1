<?php
declare(strict_types=1);

// Optional local settings (see config/local.example.php). Real environment variables win.
$localConfig = __DIR__ . '/config/local.php';
if (is_file($localConfig)) {
    foreach (require $localConfig as $key => $value) {
        if (getenv($key) === false) {
            putenv($key . '=' . $value);
        }
    }
}

// Without this, "today" follows the server default and can reject a report dated today.
date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Manila');

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/models/ItemModel.php';
require_once __DIR__ . '/app/controllers/ItemController.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    if (!is_string($submitted) || !hash_equals(csrfToken(), $submitted)) {
        http_response_code(400);
        exit('Your session expired. Please go back and try again.');
    }
}

function flash(string $message, string $kind = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'kind' => $kind];
}

function takeFlash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);

    // Render the view first so it can set $pageTitle before the header prints it.
    ob_start();
    require __DIR__ . '/app/views/' . $view . '.php';
    $content = ob_get_clean();

    $flash = takeFlash();
    require __DIR__ . '/app/views/layout/header.php';
    echo $content;
    require __DIR__ . '/app/views/layout/footer.php';
}

try {
    $controller = new ItemController(new ItemModel((new Database())->connect()));
    $action = $_GET['action'] ?? 'home';
    $controller->handle(is_string($action) ? $action : 'home');
} catch (PDOException $exception) {
    error_log('Campus Lost & Found database request failed: ' . $exception->getMessage());
    http_response_code(503);
    echo '<!doctype html><meta charset="utf-8"><title>Temporarily unavailable</title>';
    echo '<main style="font:16px system-ui;max-width:38rem;margin:10vh auto;padding:2rem">';
    echo '<h1>We’ll be right back</h1><p>The campus lost and found is temporarily unavailable. Please try again later.</p></main>';
}
