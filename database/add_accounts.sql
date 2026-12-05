CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE garments
    ADD COLUMN user_id INT UNSIGNED NULL,
    ADD INDEX garments_user_id_index (user_id),
    ADD CONSTRAINT garments_user_id_fk
        FOREIGN KEY (user_id) REFERENCES users(id);
