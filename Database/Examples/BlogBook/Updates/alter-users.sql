ALTER TABLE users ADD (
    subscription VARCHAR(50),
    subscription_status VARCHAR(50),
    subscription_created_at DATETIME,
    subscription_ends_at DATETIME
);