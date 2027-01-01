<?php

declare(strict_types=1);

namespace Database;

interface Seeder
{
    public function seed(): void;

    public function createRowData(): array;
}