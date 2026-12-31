<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class CreatePostLikesTable implements SchemaMigration
{
    public function up(): array
    {
        return [
            "CREATE TABLE post_likes (
                user_id BIGINT,
                post_id BIGINT,
                PRIMARY KEY (user_id, post_id),
                FOREIGN KEY (user_id) REFERENCES users(id),
                FOREIGN KEY (post_id) REFERENCES posts(id)
            )"
        ];
    }

    public function down(): array
    {
        return [
            "DROP TABLE post_likes"
        ];
    }
}