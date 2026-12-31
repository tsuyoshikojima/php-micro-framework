<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class CreateCommentsTable implements SchemaMigration
{
    public function up(): array
    {
        return [
            "CREATE TABLE comments (
                comment_id BIGINT PRIMARY KEY AUTO_INCREMENT,
                comment_text TEXT NOT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                user_id BIGINT NOT NULL,
                post_id BIGINT NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id),
                FOREIGN KEY (post_id) REFERENCES posts(id)
            )"
        ];
    }

    public function down(): array
    {
        return [
            "DROP TABLE comments"
        ];
    }
}