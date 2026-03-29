<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    public static function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function path(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);

        if ($path === false || $path === null) {
            return '/';
        }

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path === '' ? '/' : $path;
    }

    public static function all(): array
    {
        return $_POST + $_GET;
    }

    public static function input(string $key, $default = null)
    {
        $data = self::all();
        return array_key_exists($key, $data) ? $data[$key] : $default;
    }
}
