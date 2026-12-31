<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class CreateUserSettingsTable implements SchemaMigration
{
    public function up(): array
    {
        return [
            "CREATE TABLE user_settings (
                entry_id BIGINT PRIMARY KEY AUTO_INCREMENT,
                user_id BIGINT NOT NULL,
                meta_key VARCHAR(255) NOT NULL,
                meta_value VARCHAR(255) NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id),
                UNIQUE(user_id, meta_key)
            )"
        ];
    }

    public function down(): array
    {
        return [
            "DROP TABLE user_settings"
        ];
    }
}