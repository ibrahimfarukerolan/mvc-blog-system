<?php

class Router
{
    protected $routes = [];

    public function get($path, $controller, $method)
    {
        $this->routes['GET'][$path] = [$controller, $method];
    }

    public function post($path, $controller, $method)
    {
        $this->routes['POST'][$path] = [$controller, $method];
    }

    public function dispatch($uri, $requestMethod)
{
    $uri = parse_url($uri, PHP_URL_PATH);

    $uri = str_replace('/mvc-blog-system/public/index.php', '', $uri);
    $uri = str_replace('/mvc-blog-system/public', '', $uri);

    $uri = rtrim($uri, '/');

    if ($uri === '' || $uri === '/index.php') {
        $uri = '/';
    }

    if (isset($this->routes[$requestMethod][$uri])) {
        [$controller, $method] = $this->routes[$requestMethod][$uri];

        require_once __DIR__ . '/../app/controllers/' . $controller . '.php';

        $controllerObject = new $controller();
        return $controllerObject->$method();
    }

    http_response_code(404);
    echo "404 - Page Not Found";
}
}