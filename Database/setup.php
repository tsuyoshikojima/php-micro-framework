<?php

declare(strict_types=1);

namespace Database;

use RuntimeException;

function setupDatabase(MySQLWrapper $mysqli): void
{
    $files = [
        'cars-setup.sql',
        'car-parts-setup.sql',
    ];

    foreach ($files as $file) {
        $path = __DIR__ . '/Examples/' . $file;

        $sql = file_get_contents($path);

        if ($sql === false) {
            throw new RuntimeException(
                "Failed to read SQL file: {$file}"
            );
        }

        $mysqli->query($sql);

        echo "Successfully executed: {$file}" . PHP_EOL;
    }
}