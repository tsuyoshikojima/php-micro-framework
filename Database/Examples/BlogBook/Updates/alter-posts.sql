ALTER TABLE posts
    ADD category_id INT,
    ADD FOREIGN KEY (category_id) REFERENCES categories(category_id);