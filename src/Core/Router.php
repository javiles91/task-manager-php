<?php

class Router {
    private array $routes = [];

    public function get(string $path, array $handler): void {
        $this->routes[] = ['GET', $path, $handler];
    }

    public function post(string $path, array $handler): void {
        $this->routes[] = ['POST', $path, $handler];
    }

    public function put(string $path, array $handler): void {
        $this->routes[] = ['PUT', $path, $handler];
    }

    public function delete(string $path, array $handler): void {
        $this->routes[] = ['DELETE', $path, $handler];
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        // Support method override via POST field
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = str_replace('/taskflow/public', '', $uri);
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as [$routeMethod, $routePath, $handler]) {
            $pattern = '#^' . $routePath . '$#';
            if ($routeMethod === $method && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                [$class, $action] = $handler;
                $controller = new $class();
                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        http_response_code(404);
        echo $this->render404();
    }

    private function render404(): string {
        return '<!DOCTYPE html><html><head><title>404 Not Found</title>
        <style>body{font-family:sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;background:#0f0f0f;color:#fff;}
        .box{text-align:center;} h1{font-size:6rem;margin:0;color:#e63946;} p{color:#aaa;}</style></head>
        <body><div class="box"><h1>404</h1><p>Page not found.</p><a href="/tasks" style="color:#e63946;">Go Home</a></div></body></html>';
    }
}
