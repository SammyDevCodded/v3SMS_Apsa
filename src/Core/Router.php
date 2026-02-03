<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function add($method, $path, $controller, $action, $middleware = []) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    public function dispatch($uri, $method) {
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Handle subdirectories
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $scriptDir = dirname($scriptName);
        
        // Ensure scriptDir is not just backslash on Windows or empty
        if ($scriptDir !== '/' && $scriptDir !== '\\' && $scriptDir !== '.') {
             // Normalize slashes
             $scriptDir = str_replace('\\', '/', $scriptDir);
             if (strpos($uri, $scriptDir) === 0) {
                 $uri = substr($uri, strlen($scriptDir));
             }
        }

        $uri = trim($uri, '/');
        if ($uri === '') $uri = '';

        $uri = trim($uri, '/');
        if ($uri === '') $uri = '';

        file_put_contents('C:/wamp64/www/X/debug_router.log', "URI: " . $uri . "\nMethod: " . $method . "\n", FILE_APPEND);

        foreach ($this->routes as $route) {
            $routePath = trim($route['path'], '/');
            $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_]+)', $routePath);
            
            if (preg_match("#^$pattern$#", $uri, $matches) && $route['method'] === $method) {
                array_shift($matches); // Remove full match

                // Handle Middleware
                if (!empty($route['middleware'])) {
                    foreach ($route['middleware'] as $middleware) {
                        $middlewareClass = "App\\Core\\" . $middleware['class'];
                        $middlewareMethod = $middleware['method'] ?? 'handle';
                        $middlewareArgs = $middleware['args'] ?? null;

                        if (class_exists($middlewareClass)) {
                            $mw = new $middlewareClass();
                            $mw->$middlewareMethod($middlewareArgs);
                        }
                    }
                }

                $controllerClass = "App\\Controllers\\" . $route['controller'];
                $action = $route['action'];

                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    if (method_exists($controller, $action)) {
                        return call_user_func_array([$controller, $action], $matches);
                    } else {
                        echo "Method $action not found in controller $controllerClass";
                        return;
                    }
                } else {
                    echo "Controller class $controllerClass not found";
                    return;
                }
            }
        }

        header("HTTP/1.0 404 Not Found");
        header("HTTP/1.0 404 Not Found");
        require_once __DIR__ . '/../Views/errors/404.php';
    }
}
