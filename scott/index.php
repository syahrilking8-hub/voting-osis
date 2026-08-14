<?php
// Entry Point & Simple Router for Native PHP MVC Voting Application

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Serve static assets if running via built-in PHP web server
if (preg_match('/\.(?:png|jpg|jpeg|gif|css|js|ico|svg|sqlite)$/', $uri)) {
    return false; // serve requested resource as-is
}

// Route API Requests
if (strpos($uri, '/api/get.php') === 0 || $uri === '/api/get') {
    require_once __DIR__ . '/api/get.php';
    exit();
}

if (strpos($uri, '/api/post.php') === 0 || $uri === '/api/post') {
    require_once __DIR__ . '/api/post.php';
    exit();
}

if (strpos($uri, '/api/put.php') === 0 || $uri === '/api/put') {
    require_once __DIR__ . '/api/put.php';
    exit();
}

if (strpos($uri, '/api/patch.php') === 0 || $uri === '/api/patch') {
    require_once __DIR__ . '/api/patch.php';
    exit();
}

if (strpos($uri, '/api/delete.php') === 0 || $uri === '/api/delete') {
    require_once __DIR__ . '/api/delete.php';
    exit();
}

// Route Web Views
require_once __DIR__ . '/config/Database.php';

// Initialize connection & tables automatically on startup
Database::getConnection();

// Render Home View
require_once __DIR__ . '/views/home.php';
