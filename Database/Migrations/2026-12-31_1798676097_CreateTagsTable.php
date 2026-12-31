<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class CreateTagsTable implements SchemaMigration
{
    public function up(): array
    {
        return [
            "CREATE TABLE tags (
                tag_id INT PRIMARY KEY AUTO_INCREMENT,
                tag_name VARCHAR(255) NOT NULL UNIQUE
            )"
        ];
    }

    public function down(): array
    {
        return [
            "DROP TABLE tags"
        ];
    }
}