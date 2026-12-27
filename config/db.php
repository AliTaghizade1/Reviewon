<?php
$localConfigFile = __DIR__ . '/db.local.php';
$localConfig = is_readable($localConfigFile) ? require $localConfigFile : [];

if (!is_array($localConfig)) {
    error_log('Database configuration file must return an array.');
    http_response_code(500);
    exit('A database error occurred. Please try again later.');
}

$host = getenv('REVIEWON_DB_HOST');
$host = $host !== false && $host !== '' ? $host : ($localConfig['host'] ?? '');
$port = getenv('REVIEWON_DB_PORT');
$port = $port !== false && $port !== '' ? $port : ($localConfig['port'] ?? 3306);
$db = getenv('REVIEWON_DB_NAME');
$db = $db !== false && $db !== '' ? $db : ($localConfig['database'] ?? '');
$user = getenv('REVIEWON_DB_USER');
$user = $user !== false && $user !== '' ? $user : ($localConfig['username'] ?? '');
$pass = getenv('REVIEWON_DB_PASSWORD');
$pass = $pass !== false ? $pass : ($localConfig['password'] ?? '');

$host = is_string($host) ? $host : '';
$db = is_string($db) ? $db : '';
$user = is_string($user) ? $user : '';
$pass = is_string($pass) ? $pass : '';
$port = filter_var($port, FILTER_VALIDATE_INT);

if ($host === '' || $db === '' || $user === '' || $port === false || $port < 1 || $port > 65535) {
    error_log('Database configuration is incomplete or invalid.');
    http_response_code(500);
    exit('A database error occurred. Please try again later.');
}

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('A database error occurred. Please try again later.');
}
?>
