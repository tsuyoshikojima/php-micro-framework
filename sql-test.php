<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/'
        . str_replace("\\", '/', $class)
        . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

$mysqli = new \Database\MySQLWrapper();

$createTableQuery = "
    CREATE TABLE IF NOT EXISTS students (
      id INT PRIMARY KEY AUTO_INCREMENT,
      name VARCHAR(100),
      age INT,
      major VARCHAR(50)
    )
";

$mysqli->query($createTableQuery);

$studentsData = [
    ['Alice', 20, 'Computer Science'],
    ['Bob', 22, 'Mathematics'],
    ['Charlie', 21, 'Physics'],
    ['David', 23, 'Chemistry'],
    ['Eve', 20, 'Biology'],
    ['Frank', 22, 'History'],
    ['Grace', 21, 'English Literature'],
    ['Hannah', 23, 'Art History'],
    ['Isaac', 20, 'Economics'],
    ['Jack', 24, 'Philosophy']
];

foreach ($studentsData as $student) {
    $insertQuery = "INSERT INTO students (name, age, major) VALUES ('$student[0]', $student[1], '$student[2]')";
    $mysqli->query($insertQuery);
}

function displayStudent(mysqli $mysqli): void
{
    $result = $mysqli->query('SELECT * FROM students ORDER BY id');

    while ($row = $result->fetch_assoc()) {
        printf(
            "ID: %s, Name: %s, Age: %s, Major: %s%s",
            $row['id'], $row['name'], $row['age'], $row['major']
        );
    }

    $result->free();
}