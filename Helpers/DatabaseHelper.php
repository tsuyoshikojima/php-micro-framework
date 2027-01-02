<?php

declare(strict_types=1);

namespace Helpers;

use Database\MySQLWrapper;
use RuntimeException;

class DatabaseHelper
{
    public static function getRandomComputerPart(): array
    {
        $db = new MySQLWrapper();

        $stmt = $db->prepare(
            "SELECT * FROM computer_parts ORDER BY RAND() LIMIT 1"
        );

        $stmt->execute();

        $result = $stmt->get_result();
        $part = $result->fetch_assoc();

        if (!$part) {
            throw new RuntimeException(
                'Could not find a computer part.'
            );
        }

        return $part;
    }

    public static function getComputerPartById(int $id): array
    {
        $db = new MySQLWrapper();

        $stmt = $db->prepare(
            "SELECT * FROM computer_parts WHERE id = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $part = $result->fetch_assoc();

        if (!$part) {
            throw new RuntimeException(
                'Could not find a computer part.'
            );
        }

        return $part;
    }
}