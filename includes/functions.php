<?php
/**
 * Small helpers shared by every page.
 */
declare(strict_types=1);

/** Escape text for safe HTML output. Use on EVERY value printed into a page. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** JSON for embedding in a <script type="application/json"> tag. */
function json_for_script(mixed $data): string
{
    return json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES);
}

/** CSRF token for forms: print csrf_field() inside every POST form. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_is_valid(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}

/** One-time messages shown at the top of the next page view. */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** Trimmed string from $_POST (never an array). */
function post_string(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** True once the back end logs a user in by setting $_SESSION['user_id']. */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function current_user_name(): ?string
{
    return $_SESSION['user_name'] ?? null;
}

/**
 * URL for a file in assets/ with a version stamp, e.g. asset('css/style.css')
 * → "assets/css/style.css?v=1733350000". The stamp is the file's modified
 * time, so browsers can cache assets for a year (see .htaccess) and still
 * fetch the new copy as soon as a deploy changes the file.
 */
function asset(string $path): string
{
    $file = __DIR__ . '/../assets/' . $path;
    $version = is_file($file) ? filemtime($file) : 0;
    return 'assets/' . $path . '?v=' . $version;
}
