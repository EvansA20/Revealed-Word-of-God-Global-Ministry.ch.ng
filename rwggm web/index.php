<?php
/**
 * Revealed Word of God Global Ministry
 * Main Entry Point
 */

// Check if requesting backend API or admin
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove base path if exists
$base_path = dirname($_SERVER['SCRIPT_NAME']);
if ($base_path !== '/' && strpos($request_uri, $base_path) === 0) {
    $request_uri = substr($request_uri, strlen($base_path));
}

// Normalize the request
$request_uri = '/' . trim($request_uri, '/');

// Route to backend if requesting API or admin
if (strpos($request_uri, '/backend') === 0 || strpos($request_uri, '/admin') === 0) {
    // Include backend logic
    require_once __DIR__ . '/rwggm/backend/config.php';
    
    // Handle API routes
    if (preg_match('/^\/backend\/(.*api\.php)$/', $request_uri, $matches)) {
        require_once __DIR__ . '/rwggm/backend/' . $matches[1];
        exit;
    }
    
    // Handle admin routes
    if (strpos($request_uri, '/admin') === 0 || strpos($request_uri, '/backend/admin') === 0) {
        require_once __DIR__ . '/rwggm/backend/admin/index.php';
        exit;
    }
}

// Serve frontend
$frontend_file = __DIR__ . '/rwggm/frontend' . $request_uri;

// If requesting a file that exists, serve it
if (file_exists($frontend_file) && is_file($frontend_file)) {
    // Get MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $frontend_file);
    finfo_close($finfo);
    
    header('Content-Type: ' . $mime_type);
    readfile($frontend_file);
    exit;
}

// Default: serve frontend index.html
require_once __DIR__ . '/rwggm/frontend/index.html';
