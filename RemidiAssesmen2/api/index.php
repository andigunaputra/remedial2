<?php
header('Access-Control-Allow-Origin: http://localhost:5173'); // Allow Vite
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once 'config.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/LaporanController.php';

$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME']; // This is e.g. /remidi assesmen/RemidiAssesmen2/api/index.php

// The base directory for the API is the directory containing index.php
$api_base_dir = dirname($script_name); // e.g. /remidi assesmen/RemidiAssesmen2/api

// Get the requested path relative to the API base directory
$path = parse_url($request_uri, PHP_URL_PATH);
$path = rawurldecode($path);

// Remove the API base directory from the start of the path
if (strpos($path, $api_base_dir) === 0) {
    $path = substr($path, strlen($api_base_dir));
}

// If accessed via index.php explicitly, remove it
if (strpos($path, '/index.php') === 0) {
    $path = substr($path, 10);
}

$path = trim($path, '/');

$method = $_SERVER['REQUEST_METHOD'];

// Routing
if ($path === 'auth/login' && $method === 'POST') {
    (new AuthController())->login();
} elseif ($path === 'auth/register' && $method === 'POST') {
    (new AuthController())->register();
} elseif ($path === 'auth/me' && $method === 'GET') {
    (new AuthController())->me();
} elseif ($path === 'auth/logout' && $method === 'POST') {
    (new AuthController())->logout();
} elseif ($path === 'laporan' && $method === 'GET') {
    (new LaporanController())->index();
} elseif ($path === 'laporan' && $method === 'POST') {
    (new LaporanController())->store();
} elseif (preg_match('/^laporan\/(\d+)$/', $path, $matches)) {
    $id = $matches[1];
    $ctrl = new LaporanController();
    if ($method === 'GET') $ctrl->show($id);
    elseif ($method === 'POST') $ctrl->update($id); // Handle update via POST for multipart
    elseif ($method === 'DELETE') $ctrl->delete($id);
} elseif ($path === 'dashboard/stats' && $method === 'GET') {
    (new LaporanController())->stats();
} else {
    jsonResponse(['error' => 'Route not found', 'path' => $path], 404);
}
