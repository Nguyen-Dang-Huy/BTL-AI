<?php

declare(strict_types=1);

namespace App\Core;

class Application
{
    public function run(): void
    {
        $router = new Router();
        require dirname(__DIR__) . '/routes/web.php';
        $router->dispatch(Request::method(), Request::path());
    }
}
