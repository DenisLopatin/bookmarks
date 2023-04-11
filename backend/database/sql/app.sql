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

CREATE TABLE IF NOT EXISTS catalog(
    id INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT,
    category VARCHAR(30) NOT NULL,
    heading VARCHAR(30) NOT NULL,
    description VARCHAR(255) NOT NULL,
    imagePath VARCHAR(255) NOT NULL,
    url VARCHAR(255) NOT NULL,
    date_added DATETIME DEFAULT CURRENT_TIMESTAMP,
    adopted TINYINT NOT NULL DEFAULT 0
);

INSERT INTO users VALUES(1, 'Denis', 'Lopatin', 'www.denis-lopatin@yandex.ru', '$2y$10$fOA095Hit6FdHWf/zZba4OxFbBCuu3L/IYiARRUU4Rjjvq62rN4z.', 1, CURRENT_TIMESTAMP);
INSERT INTO user_data VALUES(1, 1, NULL, 1, CURRENT_TIMESTAMP, NULL, NULL);

INSERT INTO catalog VALUES(1, 'search-engines', 'Яндекс', 'Поисковая система №1 в России. Яндекс владеет одноимённой системой поиска в интернете, интернет-порталом и веб-службами в нескольких странах.', 'frontend/public/images/catalog/search-engines/ya.ru.webp', 'https://ya.ru', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(2, 'search-engines', 'Google', 'Крупнейшая в мире поисковая система интернета, принадлежащая корпорации Google Inc.', 'frontend/public/images/catalog/search-engines/www.google.com.webp', 'https://www.google.com/', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(3, 'social-network', 'Twitter', 'Американский сервис микроблогов и социальная сеть, в которой пользователи публикуют сообщения, известные как «твиты», и взаимодействуют с ними.', 'frontend/public/images/catalog/social-network/twitter.com.webp', 'https://twitter.com/', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(4, 'social-network', 'Вконтакте', 'Российская социальная сеть со штаб-квартирой в Санкт-Петербурге. Сайт доступен на 82 языках; особенно популярен среди русскоязычных пользователей.', 'frontend/public/images/catalog/social-network/vk.com.webp', 'https://vk.com/', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(5, 'blogs', 'Reddit', 'Сайт, сочетающий черты социальной сети и форума, на котором зарегистрированные пользователи могут размещать ссылки на какую-либо понравившуюся информацию в интернете и обсуждать её.', 'frontend/public/images/catalog/blogs/www.reddit.com.webp', 'https://www.reddit.com/', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(6, 'blogs', 'Хабр', 'Русскоязычный веб-сайт в формате системы тематических коллективных блогов (именуемых хабами) с элементами новостного сайта, созданный для публикации новостей, аналитических статей, мыслей, связанных с информационными технологиями, бизнесом и интернетом.', 'frontend/public/images/catalog/blogs/habr.com.webp', 'https://habr.com/', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(7, 'video-hosting', 'YouTube', 'Видеохостинг, предоставляющий пользователям услуги хранения, доставки и показа видео. YouTube стал популярнейшим видеохостингом и вторым сайтом в мире по количеству посетителей.', 'frontend/public/images/catalog/video-hosting/www.youtube.com.webp', 'https://www.youtube.com/', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(8, 'online-cinemas', 'Кинопоиск', 'Русскоязычный интернет-сервис с условно свободно редактируемой базой данных и интернет-издание о кинематографе. С 2018 года — онлайн-кинотеатр.', 'frontend/public/images/catalog/online-cinemas/www.kinopoisk.ru.webp', 'https://www.kinopoisk.ru/', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(9, 'games', 'Steam', 'Онлайн-сервис цифрового распространения компьютерных игр и программ, разработанный и поддерживаемый компанией Valve.', 'frontend/public/images/catalog/games/store.steampowered.com.webp', 'https://store.steampowered.com/', CURRENT_TIMESTAMP, 1);
INSERT INTO catalog VALUES(10, 'news', 'Лента', 'Российское новостное интернет-издание, основанное в 1999 году Антоном Носиком при содействии Фонда эффективной политики.', 'frontend/public/images/catalog/news/lenta.ru.webp', 'https://lenta.ru/', CURRENT_TIMESTAMP, 1);
