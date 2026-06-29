<?php
session_start();

$defaultBaseUrl = '/';
if (!empty($_SERVER['SCRIPT_NAME'])) {
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    $scriptDir = str_replace('\\', '/', $scriptDir);
    if ($scriptDir !== '.' && $scriptDir !== '/') {
        $defaultBaseUrl = rtrim($scriptDir, '/') . '/';
    }
}

$cfg = [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'db_name' => getenv('DB_NAME') ?: 'fitness_tracker',
    'base_url' => getenv('BASE_URL') ?: $defaultBaseUrl
];

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function asset($path) {
    return 'assets/' . ltrim($path, '/');
}

function url($path = '') {
    global $cfg;
    return rtrim($cfg['base_url'], '/') . '/' . ltrim($path, '/');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header('Location: ' . url($path));
    exit;
}
?>
