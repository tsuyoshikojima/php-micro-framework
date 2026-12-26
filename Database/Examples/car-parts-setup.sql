CREATE TABLE IF NOT EXISTS car_parts(
    id INT PRIMARY KEY AUTO_INCREMENT,
    carID INT NOT NULL,
    name VARCHAR(50),
    description VARCHAR(255),
    price FLOAT,
    quantityInStock INT,
    FOREIGN KEY (carID) REFERENCES cars(id)
);