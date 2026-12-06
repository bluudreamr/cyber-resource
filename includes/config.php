<?php
/**
 * Cyber Resource — global configuration.
 *
 * Every page includes this file first. It starts the session, loads helper
 * functions and sample data, and exposes db() for the back end.
 *
 * Database credentials come from environment variables (set them in the
 * Render dashboard, or in your local Apache/XAMPP environment). Never commit
 * real passwords to GitHub — see .env.example for the variable names.
 */
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure'   => !empty($_SERVER['HTTPS']) || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
    ]);
}

const SITE_NAME    = 'Cyber Resource';
const SITE_TAGLINE = 'Practical cybersecurity help for students and families';
const SITE_EMAIL   = 'group5.cyberresource@example.edu'; // TODO: replace with the team's real contact address

/** Read an environment variable, treating empty values as missing. */
function env_value(string $key, ?string $default = null): ?string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

/**
 * Shared PDO connection to MySQL, or null while no database is configured.
 * Back-end team: use prepared statements only, e.g.
 *   $stmt = db()->prepare('SELECT * FROM resources WHERE topic = ?');
 *   $stmt->execute([$topicSlug]);
 */
function db(): ?PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $host = env_value('DB_HOST');
    if ($host === null) {
        return null; // front end falls back to the sample catalog
    }
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        env_value('DB_PORT', '3306'),
        env_value('DB_NAME', 'cyber_resource')
    );
    $pdo = new PDO($dsn, env_value('DB_USER', 'root'), env_value('DB_PASS', ''), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $pdo;
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/account_data.php';
