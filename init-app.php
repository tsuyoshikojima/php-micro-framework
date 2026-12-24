<?php

declare(strict_types=1);

use Database\MySQLWrapper;

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/'
        . str_replace('\\', '/', $class)
        . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

$mysqli = new MySQLWrapper();

$mysqli->set_charset('utf8mb4');

$charset = $mysqli->get_charset();

if ($charset === null) {
    throw new RuntimeException('Could not read charset.');
}

printf(
    "Database: %s\n",
    $mysqli->getDatabaseName()
);

printf(
    "Charset: %s\n",
    $charset->charset
);

printf(
    "Collation: %s\n",
    $charset->collation
);

$mysqli->close();