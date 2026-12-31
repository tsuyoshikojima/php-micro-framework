<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class CreateCommentLikesTable implements SchemaMigration
{
    public function up(): array
    {
        return [
            "CREATE TABLE comment_likes (
                user_id BIGINT,
                comment_id BIGINT,
                PRIMARY KEY (user_id, comment_id),
                FOREIGN KEY (user_id) REFERENCES users(id),
                FOREIGN KEY (comment_id) REFERENCES comments(comment_id)
            )"
        ];
    }

    public function down(): array
    {
        return [
            "DROP TABLE comment_likes"
        ];
    }
}