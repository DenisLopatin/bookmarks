CREATE TABLE IF NOT EXISTS user_data (
     id INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT,
     userID INT UNSIGNED NOT NULL,
     email_verify_token VARCHAR(255) DEFAULT NULL,
     email_verify TINYINT NOT NULL DEFAULT 0,
     email_verify_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
     password_recover_token VARCHAR(255) DEFAULT NULL,
     password_recover_date TIMESTAMP DEFAULT NULL,
     FOREIGN KEY (userID) REFERENCES users(id)
);
