<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public function render(string $view, array $data = []): void
    {
        $viewFile = dirname(__DIR__) . '/Views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo 'View not found: ' . htmlspecialchars($view, ENT_QUOTES, 'UTF-8');
            return;
        }

        $appConfig = require dirname(__DIR__, 2) . '/config/app.php';
        $title = $data['title'] ?? ($appConfig['name'] . ' - Demo MVC');

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require dirname(__DIR__) . '/Views/layouts/main.php';
    }
}
