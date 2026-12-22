<?php
declare(strict_types=1);

ini_set('display_errors', '0');
// PHP clears both arrays if the entire request exceeds post_max_size.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !$_POST && !$_FILES
    && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    if (!headers_sent()) {
        http_response_code(413);
    }
    exit('Request could not be read. Check the upload size.');
}
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
set_exception_handler(function (Throwable $error): void {
    error_log(get_class($error) . ' ' . $error->getCode() . ' in ' . basename($error->getFile()) . ' line ' . $error->getLine());
    fail(500, 'Cannot complete this request. Check the database table and server logs.');
});
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

if (!session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
])) {
    fail(500, 'Could not start a session. Check the PHP session folder.');
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function fail(int $status, string $message): never
{
    http_response_code($status);
    exit(h($message) . ' <a href="index.php#courses">Back to modules</a>');
}

function field(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    if (!is_string($value) || !preg_match('//u', $value)) {
        fail(400, 'Invalid field value.');
    }
    return trim($value);
}

function checkPost(): void
{
    if (!hash_equals($_SESSION['csrf'], field($_POST, 'csrf'))) {
        fail(403, 'Form expired. Reload the page and try again.');
    }
}

function moduleId(): int
{
    $id = filter_var(field($_GET, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        fail(400, 'Invalid module ID.');
    }
    return $id;
}

function findModule(PDO $pdo, int $id, bool $lock = false): ?array
{
    $sql = 'SELECT module_id, module_code, title, short_name, description,
                   difficulty, semester_id, module_image
            FROM `module` WHERE module_id = ?';
    $stmt = $pdo->prepare($sql . ($lock ? ' FOR UPDATE' : ''));
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function redirectHome(string $message): never
{
    $_SESSION['message'] = $message;
    header('Location: index.php#courses', true, 303);
    exit;
}

function pageHeader(string $title): void
{
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | Sikai</title>
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<main class="form-shell">
    <a class="wordmark" href="index.php#courses"><span class="wordmark-text">Sikai</span></a>
    <?php
}

function pageFooter(): void
{
    echo '</main></body></html>';
}

function levelOptions(string $selected): void
{
    foreach (LEVELS as $level) {
        echo '<option' . ($level === $selected ? ' selected' : '') . '>' . h($level) . '</option>';
    }
}
