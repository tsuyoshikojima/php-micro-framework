<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class CreateCategoriesTable implements SchemaMigration
{
    public function up(): array
    {
        return [
            "CREATE TABLE categories (
                category_id BIGINT PRIMARY KEY AUTO_INCREMENT,
                category_name VARCHAR(255) NOT NULL
            )"
        ];
    }

    public function down(): array
    {
        return [
            "DROP TABLE categories"
        ];
    }
}