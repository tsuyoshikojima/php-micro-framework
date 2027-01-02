<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/'
        . str_replace('\\', '/', $class)
        . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

$routes = require __DIR__ . '/Routing/routes.php';

$path = parse_url(
    $_SERVER['REQUEST_URI'],
    PHP_URL_PATH
);

if (!is_string($path)) {
    http_response_code(400);
    exit('400 Bad Request');
}

$path = ltrim($path, '/');

if (!isset($routes[$path])) {
    http_response_code(404);
    exit('404 Not Found');
}

try {
    $renderer = $routes[$path]();

    $content = $renderer->getContent();

    foreach ($renderer->getFields() as $name => $value) {
        header("{$name}: {$value}");
    }

    echo $content;

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo '500 Internal Server Error';
}