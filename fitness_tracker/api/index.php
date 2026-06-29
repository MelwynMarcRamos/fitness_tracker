<?php
$rootPath = dirname(__DIR__);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = '/' . trim($requestPath, '/');

if ($requestPath === '/' || $requestPath === '') {
    require $rootPath . '/index.php';
    return;
}

$relativePath = ltrim($requestPath, '/');
$absolutePath = $rootPath . '/' . $relativePath;

if ($relativePath !== '' && is_file($absolutePath)) {
    $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'webp' => 'image/webp',
        'txt' => 'text/plain',
        'html' => 'text/html',
        'php' => 'text/html'
    ];

    if (isset($mimeTypes[$extension])) {
        header('Content-Type: ' . $mimeTypes[$extension]);
    }

    readfile($absolutePath);
    return;
}

$possibleFiles = [];
if (pathinfo($relativePath, PATHINFO_EXTENSION) === '') {
    $possibleFiles[] = $relativePath . '.php';
    $possibleFiles[] = $relativePath . '/index.php';
}
$possibleFiles[] = $relativePath;

foreach ($possibleFiles as $candidate) {
    $candidatePath = $rootPath . '/' . ltrim($candidate, '/');
    if (is_file($candidatePath)) {
        require $candidatePath;
        return;
    }
}

http_response_code(404);
echo 'Page not found.';
