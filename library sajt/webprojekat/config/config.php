<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Application constants
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost/webprojekat/public');
define('APP_NAME', $_ENV['APP_NAME'] ?? 'Biblioteka');
define('ROOT_PATH', dirname(__DIR__));
define('VIEWS_PATH', ROOT_PATH . '/app/Views');

// Database constants
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'library_db');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');

// Mail constants
define('MAIL_HOST', $_ENV['MAIL_HOST'] ?? '');
define('MAIL_PORT', $_ENV['MAIL_PORT'] ?? 2525);
define('MAIL_USERNAME', $_ENV['MAIL_USERNAME'] ?? '');
define('MAIL_PASSWORD', $_ENV['MAIL_PASSWORD'] ?? '');
define('MAIL_FROM', $_ENV['MAIL_FROM'] ?? 'noreply@biblioteka.rs');
define('MAIL_FROM_NAME', $_ENV['MAIL_FROM_NAME'] ?? 'Biblioteka');

// Google Books API
define('GOOGLE_BOOKS_API_KEY', $_ENV['GOOGLE_BOOKS_API_KEY'] ?? '');

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

// Automatska provera rokova za vraćanje knjiga (jednom dnevno po sesiji)
if (isset($_SESSION['user_id'])) {
    \App\Core\LoanReminder::check();
}
