<?php

class Request
{
    private array $routeParams = [];

    public function method(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function path(): string
    {
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    public function body(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }

    public function query(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    public function header(string $key, $default = null)
    {
        $normalized = strtoupper(str_replace('-', '_', $key));
        $serverKey = 'HTTP_' . $normalized;

        if (isset($_SERVER[$serverKey])) {
            return $_SERVER[$serverKey];
        }

        if ($normalized === 'CONTENT_TYPE' && isset($_SERVER['CONTENT_TYPE'])) {
            return $_SERVER['CONTENT_TYPE'];
        }

        return $default;
    }

    public function setRouteParams(array $params): void
    {
        $this->routeParams = $params;
    }

    public function param(string $key, $default = null)
    {
        return $this->routeParams[$key] ?? $default;
    }
}
