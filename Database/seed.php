<?php

declare(strict_types=1);

namespace Database;

use Faker\Factory;

function seedDatabase(MySQLWrapper $mysqli): void
{
    $faker = Factory::create();

}