CREATE TABLE IF NOT EXISTS user_settings (
    entry_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    meta_key VARCHAR(50) NOT NULL,
    meta_value VARCHAR(50) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    UNIQUE(user_id, meta_key)
);