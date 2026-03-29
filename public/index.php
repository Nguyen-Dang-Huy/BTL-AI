<?php

declare(strict_types=1);

session_start();

require dirname(__DIR__) . '/bootstrap.php';

$app = new App\Core\Application();
$app->run();
