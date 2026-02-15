<?php

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler)
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, array $handler)
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function put(string $path, array $handler)
    {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete(string $path, array $handler)
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute(string $method, string $path, array $handler): void
    {
        $this->routes[$method][] = [
            'path' => $path,
            'handler' => $handler,
        ];
    }

    public function resolve(Request $request)
    {
        $method = $request->method();
        $path = $request->path();

        if (!isset($this->routes[$method])) {
            Response::json(['error' => 'Not Found'], 404);
            return;
        }

        foreach ($this->routes[$method] as $route) {
            $params = $this->matchRoute($route['path'], $path);
            if ($params === null) {
                continue;
            }

            $request->setRouteParams($params);
            [$class, $function] = $route['handler'];
            (new $class)->$function($request);
            return;
        }

        Response::json(['error' => 'Not Found'], 404);
    }

    private function matchRoute(string $routePath, string $requestPath): ?array
    {
        $pattern = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function ($matches) {
            return '(?P<' . $matches[1] . '>[^/]+)';
        }, $routePath);

        $pattern = '#^' . $pattern . '$#';

        if (!preg_match($pattern, $requestPath, $matches)) {
            return null;
        }

        $params = [];
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $params[$key] = $value;
            }
        }

        return $params;
    }
}
