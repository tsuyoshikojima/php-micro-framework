<?php

declare(strict_types=1);

use Database\MySQLWrapper;
use function Database\setupDatabase;

require_once __DIR__ . "/vendor/autoload.php";

// クラスのオートロード
spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/'
        . str_replace('\\', '/', $class)
        . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

$opts = getopt('', ['migrate']);

$mysqli = new MySQLWrapper();

if (isset($opts['migrate'])) {
    echo 'Database migration enabled.' . PHP_EOL;

    require_once __DIR__ . '/Database/setup.php';

    setupDatabase($mysqli);

    echo 'Database migration ended.' . PHP_EOL;
}

$charset = $mysqli->get_charset();

if ($charset === null) {
    throw new RuntimeException('Could not read charset.');
}

printf(
    "%s's charset: %s.%s",
    $mysqli->getDatabaseName(),
    $charset->charset,
    PHP_EOL
);

printf(
    "collation: %s.%s",
    $charset->collation,
    PHP_EOL
);

$mysqli->close();