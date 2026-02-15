<?php

class Response
{
    public static function cors(): void
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }

    public static function json($data, int $status = 200)
    {
        self::cors();
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
