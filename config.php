<?php
// Configure DB using env vars on cPanel (preferred), with safe local defaults.
// cPanel tip: set DB_* in your hosting "Environment Variables" (if available),
// or create a `config.local.php` next to this file that returns an array.

$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'teashop';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS');
if ($pass === false) $pass = '';

// Optional local override file (not required). Format:
// <?php return ['host'=>'localhost','db'=>'cpanel_db','user'=>'cpanel_user','pass'=>'secret'];
$localPath = __DIR__ . '/config.local.php';
if (is_file($localPath)) {
    $cfg = require $localPath;
    if (is_array($cfg)) {
        $host = $cfg['host'] ?? $host;
        $db   = $cfg['db']   ?? $db;
        $user = $cfg['user'] ?? $user;
        if (array_key_exists('pass', $cfg)) $pass = $cfg['pass'];
    }
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // `api.php` expects JSON errors; `setup.php` should show a readable message.
    if (defined('CONFIG_JSON_ERRORS') && CONFIG_JSON_ERRORS) {
        http_response_code(500);
        die(json_encode(['error' => 'DB connection failed: ' . $e->getMessage()]));
    }
    throw $e;
}
