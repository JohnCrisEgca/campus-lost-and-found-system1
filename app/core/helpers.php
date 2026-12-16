<?php
declare(strict_types=1);

// Small functions shared by the controllers and views.

// ----- Settings -----

function loadLocalConfig(string $file): void
{
    if (!is_file($file)) {
        return;
    }
    foreach (require $file as $key => $value) {
        if (getenv($key) === false) { // real environment variables win
            putenv($key . '=' . $value);
        }
    }
}

// ----- Output -----

/** Escape text before printing it in HTML (prevents XSS attacks). */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatDate(string $value): string
{
    return (new DateTime($value))->format('M j, Y');
}

/** A found item can be claimed; a lost item can be reported as found. */
function claimLabel(string $reportType): string
{
    return $reportType === 'Lost' ? 'I found this' : 'Claim item';
}

/** Show a view file inside the header and footer. */
function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);

    // Load the view first so it can set $pageTitle before the header prints it.
    ob_start();
    require __DIR__ . '/../views/' . $view . '.php';
    $content = ob_get_clean();

    $flash = takeFlash();
    require __DIR__ . '/../views/layout/header.php';
    echo $content;
    require __DIR__ . '/../views/layout/footer.php';
}

function showNotFound(): void
{
    http_response_code(404);
    render('items/not-found');
}

function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

// ----- Input -----

function postString(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

function queryString(string $key): string
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? $value : '';
}

/** Turn text into a positive whole number, or null if it is not one. */
function toId(string $value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

// ----- One-time messages (shown on the next page) -----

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

// ----- Security: CSRF token -----

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input that goes inside every POST form. */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/** A file bigger than the server limit arrives as an empty form. Say so instead of "session expired". */
function rejectOversizedUpload(): void
{
    if (!$_POST && !$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        flash('That file is too large. Choose a photo up to 5 MB.', 'error');
        $id = toId(queryString('id'));
        redirect(queryString('action') === 'claim' && $id ? 'index.php?action=claim&id=' . $id : 'index.php');
    }
}

function verifyCsrf(): void
{
    if (!hash_equals(csrfToken(), postString('csrf_token'))) {
        http_response_code(400);
        exit('Your session expired. Please go back and try again.');
    }
}

// ----- Staff login -----

function isStaff(): bool
{
    return !empty($_SESSION['staff_authenticated']);
}

function requireStaff(): void
{
    if (!isStaff()) {
        flash('Please sign in as staff first.', 'error');
        redirect('index.php?action=staff-login');
    }
}
