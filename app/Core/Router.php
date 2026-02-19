<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    public function get(string $route, array $action): void
    {
        $this->routes['GET'][] = [$this->pattern($route), $action];
    }
    public function post(string $route, array $action): void
    {
        $this->routes['POST'][] = [$this->pattern($route), $action];
    }
    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes[$method] ?? [] as [$pattern, $action]) {
            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                [$controllerClass, $controllerMethod] = $action;
                $controller = new $controllerClass();
                call_user_func_array([$controller, $controllerMethod], $matches);
                return;
            }
        }
        http_response_code(404);
        echo "404 - rota não encontrada:" . htmlspecialchars($path);
    }
    private function pattern(string $route): string
    {
        $route = preg_replace('#\{[a-zA-Z_][a-zA-Z0-9_]*\}#', '(\d+)', $route);
        return "#^" . $route . "$#";
    }
}
