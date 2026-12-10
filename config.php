<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| SwiftTrack - Application Configuration
|--------------------------------------------------------------------------
| Save this file as: SwiftTrack/config.php
| Local setup: XAMPP + MySQL/MariaDB
|--------------------------------------------------------------------------
*/

// Application settings
define('APP_NAME', 'SwiftTrack');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', APP_ENV === 'development');

// Set your local timezone
date_default_timezone_set('Asia/Colombo');

// Base URL:
// Leave empty to detect the project folder automatically.
// Example if needed: define('BASE_URL', '/SwiftTrack');
if (!defined('BASE_URL')) {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $projectFolder = rtrim(dirname($scriptName), '/');
    define('BASE_URL', $projectFolder === '/' ? '' : $projectFolder);
}

// Database settings (XAMPP default settings)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'swifttrack');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

/**
 * Build a URL relative to the SwiftTrack project folder.
 */
function url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');

    return $base . ($path !== '' ? '/' . $path : '/');
}

/**
 * Create and return the shared PDO database connection.
 * The database "swifttrack" must be created in phpMyAdmin first.
 */
function db(): PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $dsn = 'mysql:host=' . DB_HOST
         . ';port=' . DB_PORT
         . ';dbname=' . DB_NAME
         . ';charset=utf8mb4';

    try {
        $connection = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        return $connection;
    } catch (PDOException $exception) {
        error_log('SwiftTrack database connection failed: ' . $exception->getMessage());

        if (APP_DEBUG) {
            throw new RuntimeException(
                'Could not connect to the SwiftTrack database. Check config.php and make sure MySQL is running and the "swifttrack" database exists.',
                0,
                $exception
            );
        }

        throw new RuntimeException(
            'A database connection error occurred. Please try again later.'
        );
    }
}

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');

    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }

    session_start();
}
