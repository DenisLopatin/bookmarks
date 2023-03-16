CREATE DATABASE IF NOT EXISTS bookmarks;
USE bookmarks;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT,
    name VARCHAR(15) NOT NULL,
    surname VARCHAR(15) NOT NULL,
    email VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    admin TINYINT NOT NULL DEFAULT 0,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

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

INSERT INTO users VALUES(
    1,
    'Denis',
    'Lopatin',
    'www.denis-lopatin@yandex.ru',
    '$2y$10$cb.WugerVuw4tAfbF0wAleWPWfdO/Gi0Mw1wRpftLS86g8bPb.ee2',
    1,
    CURRENT_TIMESTAMP
);

INSERT INTO user_data VALUES(1, 1, NULL, 1, CURRENT_TIMESTAMP, NULL, NULL);
