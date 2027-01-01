<?php

declare(strict_types=1);

namespace Database;

use Exception;
use InvalidArgumentException;

abstract class AbstractSeeder implements Seeder
{
    protected ?string $tableName = null;
    protected array $tableColumns = [];

    const AVAILABLE_TYPES = [
        'int' => 'i',
        'float' => 'd',
        'string'=> 's'
    ];

    public function __construct(
        protected MySQLWrapper $conn
    ) {}

    public function seed(): void
    {
        if ($this->tableName === null) {
            throw new Exception('Class requires a table name');
        }

        if (empty($this->tableColumns)) {
            throw new Exception('Class requires a columns');
        }

        $data = $this->createRowData();

        foreach ($data as $row) {
            $this->validateRow($row);
            $this->insertRow($row);
        }
    }

    protected function validateRow(array $row): void
    {
        if (count($row) !== count($this->tableColumns)) {
            throw new Exception('Row does not match the number of columns.');
        }

        foreach ($row as $i => $value) {
            $columnDataType = $this->tableColumns[$i]['data_type'];
            $columnName = $this->tableColumns[$i]['column_name'];

            if (!isset(static::AVAILABLE_TYPES[$columnDataType])) {
                throw new InvalidArgumentException(sprintf("The data type %s is not an available data type.", $columnDataType));
            }

            if (get_debug_type($value) !== $columnDataType) {
                throw new InvalidArgumentException(sprintf("Value for %s should be of type %s. Here is the current value: %s", $columnName, $columnDataType, json_encode($value)));
            }
        }
    }

    protected function insertRow(array $row): void
    {
        $columnNames = array_map(function ($columnInfo) {
            return $columnInfo['column_name'];
        }, $this->tableColumns);

        $placeholders = str_repeat('?,', count($row) - 1) . '?';

        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->tableName,
            implode(',', $columnNames),
            $placeholders
        );

        $stmt = $this->conn->prepare($sql);

        $dataTypes = implode(array_map(function ($columnInfo) {
            return static::AVAILABLE_TYPES[$columnInfo['data_type']];
        }, $this->tableColumns));

        $stmt->bind_param($dataTypes, ...array_values($row));
        $stmt->execute();
    }
}