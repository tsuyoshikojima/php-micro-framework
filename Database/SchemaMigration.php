<?php

declare(strict_types=1);

namespace Database;

interface SchemaMigration
{
    /** @return string[] */
    public function up(): array;

    /** @return string[] */
    public function down(): array;
}