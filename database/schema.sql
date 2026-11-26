-- table definitions

CREATE TABLE IF NOT EXISTS garments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('tops', 'bottoms', 'dresses', 'shoes') NOT NULL,
    color VARCHAR(40) NOT NULL,
    subtype VARCHAR(40),
    image_path VARCHAR(255) NOT NULL
);
