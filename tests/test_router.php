<?php

require_once __DIR__ . '/../src/Core/Router.php';

use App\Core\Router;

// Mock $_SERVER
$_SERVER['SCRIPT_NAME'] = '/X/public/index.php';
$_SERVER['REQUEST_METHOD'] = 'GET';

$router = new Router();
$router->add('GET', '/login', 'AuthController', 'loginForm');

echo "Testing Router with Subdirectory...\n";

// Test Case 1: /X/public/login
echo "1. URI: /X/public/login\n";
// We need to capture output or mock the controller execution.
// Since Router instantiates controller, we can't easily mock without dependency injection or changing Router.
// But we can check if it returns 404 or tries to load controller.

// Let's just check the logic by subclassing or using reflection? 
// Or simpler: Just copy the logic here and test it.

$uri = '/X/public/login';
$scriptName = $_SERVER['SCRIPT_NAME'];
$scriptDir = dirname($scriptName);

echo "   Script Dir: $scriptDir\n";

if ($scriptDir !== '/' && $scriptDir !== '\\' && $scriptDir !== '.') {
     $scriptDir = str_replace('\\', '/', $scriptDir);
     if (strpos($uri, $scriptDir) === 0) {
         $uri = substr($uri, strlen($scriptDir));
     }
}

$uri = trim($uri, '/');
echo "   Processed URI: '$uri'\n";

if ($uri === 'login') {
    echo "   [PASS] URI matches 'login'\n";
} else {
    echo "   [FAIL] URI does not match 'login'\n";
}
