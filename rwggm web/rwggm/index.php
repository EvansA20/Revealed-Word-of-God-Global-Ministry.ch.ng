<?php
$request_uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$request_uri = '/' . trim($request_uri, '/');

if (strpos($request_uri, '/backend') === 0 || strpos($request_uri, '/admin') === 0) {
    if ($request_uri === '/admin' || $request_uri === '/admin/') {
        header('Location: /admin/login.php');
        exit;
    }

    if ($request_uri === '/backend/admin' || $request_uri === '/backend/admin/') {
        header('Location: /backend/admin/login.php');
        exit;
    }

    if (preg_match('/^\/(?:backend\/)?admin\/([A-Za-z0-9_-]+\.php)$/', $request_uri, $matches)) {
        require_once __DIR__ . '/backend/admin/' . $matches[1];
        exit;
    }

    if (preg_match('/^\/(?:backend\/)?admin\/(admin\.css)$/', $request_uri, $matches)) {
        header('Content-Type: text/css');
        readfile(__DIR__ . '/backend/admin/' . $matches[1]);
        exit;
    }

    if (preg_match('/^\/backend\/(.*api\.php)$/', $request_uri, $matches)) {
        require_once __DIR__ . '/backend/' . $matches[1];
        exit;
    }

    if (preg_match('/^\/backend\/([A-Za-z0-9 _-]+\.php)$/', $request_uri, $matches)) {
        require_once __DIR__ . '/backend/' . $matches[1];
        exit;
    }

    http_response_code(404);
    echo 'Not found';
    exit;
}

$frontend_file = __DIR__ . '/frontend' . $request_uri;

if (file_exists($frontend_file) && is_file($frontend_file)) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $frontend_file);
    finfo_close($finfo);

    header('Content-Type: ' . $mime_type);
    readfile($frontend_file);
    exit;
}

require_once __DIR__ . '/frontend/index.html';
