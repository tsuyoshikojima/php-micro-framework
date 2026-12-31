<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class AddCategoryIdToPosts implements SchemaMigration
{
    public function up(): array
    {
        return [
            "ALTER TABLE posts
                ADD COLUMN category_id BIGINT NOT NULL,
                ADD CONSTRAINT fk_posts_category
                FOREIGN KEY (category_id) REFERENCES categories(category_id)"
        ];
    }

    public function down(): array
    {
        return [
            "ALTER TABLE posts
                DROP FOREIGN KEY fk_posts_category,
                DROP COLUMN category_id"
        ];
    }
}