<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, string $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, string $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch(): void
    {
        $url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
        $method = $_SERVER['REQUEST_METHOD'];

        if (isset($this->routes[$method][$url])) {
            $action = $this->routes[$method][$url];
            [$controllerName, $methodName] = explode('@', $action);

            $controllerClass = "App\\Controllers\\{$controllerName}";

            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();
                if (method_exists($controller, $methodName)) {
                    $controller->$methodName();
                    return;
                }
            }
        }

        http_response_code(404);
        $this->render404();
    }

    private function render404(): void
    {
        $pageTitle = 'Stranica nije pronađena';
        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/errors/404.php';
        include VIEWS_PATH . '/layouts/footer.php';
    }
}
