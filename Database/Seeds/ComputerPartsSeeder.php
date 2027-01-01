<?php

namespace Database\Seeds;

use Database\AbstractSeeder;
use Faker\Factory;

class ComputerPartsSeeder extends AbstractSeeder {
    protected ?string $tableName = 'computer_parts';
    protected array $tableColumns = [
        [
            'data_type' => 'string',
            'column_name' => 'name'
        ],
        [
            'data_type' => 'string',
            'column_name' => 'type'
        ],
        [
            'data_type' => 'string',
            'column_name' => 'brand'
        ],
        [
            'data_type' => 'string',
            'column_name' => 'model_number'
        ],
        [
            'data_type' => 'string',
            'column_name' => 'release_date'
        ],
        [
            'data_type' => 'string',
            'column_name' => 'description'
        ],
        [
            'data_type' => 'int',
            'column_name' => 'performance_score'
        ],
        [
            'data_type' => 'float',
            'column_name' => 'market_price'
        ],
        [
            'data_type' => 'float',
            'column_name' => 'rsm'
        ],
        [
            'data_type' => 'float',
            'column_name' => 'power_consumptionw'
        ],
        [
            'data_type' => 'float',
            'column_name' => 'lengthm'
        ],
        [
            'data_type' => 'float',
            'column_name' => 'widthm'
        ],
        [
            'data_type' => 'float',
            'column_name' => 'heightm'
        ],
        [
            'data_type' => 'int',
            'column_name' => 'lifespan'
        ]
    ];

    private const PART_BRANDS = [
        'CPU' => ['Intel', 'AMD'],
        'GPU' => ['NVIDIA', 'AMD', 'Intel'],
        'SSD' => ['Samsung', 'Crucial', 'Western Digital'],
        'RAM' => ['Corsair', 'Kingston', 'Crucial'],
    ];

    public function createRowData(): array {
        $faker = Factory::create();
        $rows = [];

        for ($i = 0; $i < 10000; $i++) {
            $type = $faker->randomElement(
                array_keys(self::PART_BRANDS)
            );

            $brand = $faker->randomElement(
                self::PART_BRANDS[$type]
            );

            $rows[] = [
                $faker->bothify('Part-????-####'),
                $type,
                $brand,
                $faker->bothify('??-########'),
                $faker->date(),
                $faker->sentence(),
                $faker->numberBetween(1, 100),
                $faker->randomFloat(2, 10, 3000),
                $faker->randomFloat(2, 0.01, 0.1),
                $faker->randomFloat(2, 1, 500),
                $faker->randomFloat(4, 0.01, 0.5),
                $faker->randomFloat(4, 0.01, 0.5),
                $faker->randomFloat(4, 0.001, 0.2),
                $faker->numberBetween(1, 15)
            ];
        }

        return $rows;
    }
}