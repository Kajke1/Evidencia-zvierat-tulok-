<?php

declare(strict_types=1);

namespace App\Core;


final class Router
{
    /** @var array<string, array{controller: string, action: string, auth: bool}> */
    private array $routes = [];

    public function add(string $method, string $path, string $controller, string $action, bool $requireAuth = false): void
    {
        $key = strtoupper($method) . ':' . $path;
        $this->routes[$key] = [
            'controller' => $controller,
            'action'     => $action,
            'auth'       => $requireAuth,
        ];
    }

    public function get(string $path, string $controller, string $action, bool $requireAuth = false): void
    {
        $this->add('GET', $path, $controller, $action, $requireAuth);
    }

    public function post(string $path, string $controller, string $action, bool $requireAuth = false): void
    {
        $this->add('POST', $path, $controller, $action, $requireAuth);
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $uri    = strtok($uri, '?');
        $uri    = rtrim($uri, '/') ?: '/';

        $key = $method . ':' . $uri;
        if (isset($this->routes[$key])) {
            $this->runRoute($this->routes[$key], []);
            return;
        }

        foreach ($this->routes as $routeKey => $route) {
            [$routeMethod, $routePath] = explode(':', $routeKey, 2);
            if ($routeMethod !== $method) {
                continue;
            }

            $pattern = preg_replace('#:([a-zA-Z_]+)#', '([^/]+)', $routePath);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $this->runRoute($route, $matches);
                return;
            }
        }

        http_response_code(404);
        require __DIR__ . '/../../templates/404.php';
    }

    private function runRoute(array $route, array $params): void
    {
        if ($route['auth'] && !Session::isLoggedIn()) {
            Session::set('redirect_after_login', $_SERVER['REQUEST_URI'] ?? '/admin');
            header('Location: /utulok/public/admin/login');
            exit;
        }

        $controllerClass = 'App\\Controllers\\' . $route['controller'];
        if (!class_exists($controllerClass)) {
            throw new \RuntimeException("Kontrolér '{$controllerClass}' neexistuje.");
        }

        $controller = new $controllerClass();
        $action     = $route['action'];

        if (!method_exists($controller, $action)) {
            throw new \RuntimeException("Akcia '{$action}' neexistuje v kontroléri '{$controllerClass}'.");
        }

        call_user_func_array([$controller, $action], $params);
    }
}
