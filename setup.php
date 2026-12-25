<?php

declare(strict_types=1);

use Database\MySQLWrapper;

function setupDatabase(MySQLWrapper $mysqli): void
{
    // php8.1以降はデフォルトで mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    // つまりクエリ失敗時に例外をスローする
    $mysqli->query("
        CREATE TABLE IF NOT EXISTS cars (
            id INT PRIMARY KEY AUTO_INCREMENT,
            make VARCHAR(50),
            model VARCHAR(50),
            year INT,
            color VARCHAR(20),
            price FLOAT,
            mileage FLOAT,
            transmission VARCHAR(20),
            engine VARCHAR(20),
            status VARCHAR(10)
        );
    ");

    echo 'Successfully ran all SQL setup queries.';
}