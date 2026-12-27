<?php

declare(strict_types=1);

namespace Database;

use RuntimeException;

function setupDatabase(MySQLWrapper $mysqli): void
{
    $carFiles = [
        'cars-setup.sql',
        'car-parts-setup.sql'
    ];

    $blogFiles = [
        //課題①
        'users.sql',
        'posts.sql',
        'comments.sql',
        'comment-likes.sql',
        'post-likes.sql',
        // 課題②
        'categories.sql',
        'tags.sql',
        'post-tags.sql',
        'user-settings.sql',
    ];

    $blogUpdates = [
        'alter-users.sql',
        'alter-posts.sql'
    ];

    executeSqlFiles($mysqli, 'Cars', $carFiles);
    executeSqlFiles($mysqli, 'BlogBook', $blogFiles);
    executeSqlFiles($mysqli, 'BlogBook/Updates', $blogUpdates);
}

function executeSqlFiles(
    MySQLWrapper $mysqli,
    string $directory,
    array $files
): void {
    foreach ($files as $file) {
        $path = __DIR__ . "/Examples/{$directory}/{$file}";

        $sql = file_get_contents($path);

        if ($sql === false) {
            throw new RuntimeException(
                "Failed to read SQL file: {$path}"
            );
        }

        $mysqli->query($sql);

        echo "Successfully executed: {$file}" . PHP_EOL;
    }
}