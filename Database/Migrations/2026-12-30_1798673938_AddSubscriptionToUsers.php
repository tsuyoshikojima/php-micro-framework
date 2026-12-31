<?php
namespace Database\Migrations;

use Database\SchemaMigration;

class AddSubscriptionToUsers implements SchemaMigration
{
    public function up(): array
    {
        return [
            "ALTER TABLE users
                ADD COLUMN subscription VARCHAR(255),
                ADD COLUMN subscription_status VARCHAR(255),
                ADD COLUMN subscription_created_at DATETIME,
                ADD COLUMN subscription_ends_at DATETIME"
        ];
    }

    public function down(): array
    {
        return [
            "ALTER TABLE users
                DROP COLUMN subscription,
                DROP COLUMN subscription_status,
                DROP COLUMN subscription_created_at,
                DROP COLUMN subscription_ends_at"
        ];
    }
}