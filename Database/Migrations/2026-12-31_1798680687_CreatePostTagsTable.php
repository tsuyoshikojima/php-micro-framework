<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class CreatePostTagsTable implements SchemaMigration
{
    public function up(): array
    {
        return [
            "CREATE TABLE post_tags (
                post_id BIGINT,
                tag_id INT,
                PRIMARY KEY (post_id, tag_id),
                FOREIGN KEY (post_id) REFERENCES posts(id),
                FOREIGN KEY (tag_id) REFERENCES tags(tag_id)
            )"
        ];
    }

    public function down(): array
    {
        return [
            "DROP TABLE post_tags"
        ];
    }
}