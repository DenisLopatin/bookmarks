<?php
    $userName = $_SESSION['user']['fullname'] ?? 'Гость';

    if (mb_strlen($userName) > 12) {
        $userName = $_SESSION['user']['name'];
    }
?>

<div class="row align-items-center">
    <div class="col-12 col-md-8 d-flex align-items-center">
        <h2 class="mb-0 ff-heading cssanimation leKickOutFront sequence" data-animation="heading">Каталог сайтов</h2>
        <span
            class="badge bg-secondary ff-text p-2 ms-3 fs-3 d-none d-sm-inline opacity-0 cssanimation"
            data-animation="username"
        >
            <?= $userName ?>
        </span>
    </div>
    <div class="d-flex col-12 col-md-4 mt-3 mt-md-0">
        <input class="form-control" type="search" placeholder="Поиск" aria-label="Поиск">
        <button class="btn btn-outline-warning ms-2">Искать</button>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12">
        <?php if (isset($_SESSION['email_confirmed'])): ?>
            <button
                class="btn btn-success"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#add_site"
            >
                Предложить сайт
            </button>
        <?php else: ?>
            <button
                class="btn btn-success"
                type="button"
                data-user="not-auth"
            >
                Предложить сайт
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="mt-5 overflow-hidden cssanimation blurIn"">
<div class="row top-sites flex-nowrap">
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.ya.ru" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/yandex.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Поисковая система Yandex"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.google.com" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/google.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Поисковая система Google"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.kinopoisk.ru/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/kinopoisk.jpg' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Онлайн кинотеатр"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.reddit.com/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/reddit.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Сеть сообществ, где люди могут погрузиться в свои интересы"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://twitter.com/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/twitter.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Сервис микроблогов и социальная сеть"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://vk.com/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/vk.webp' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Социальная сеть"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://habr.com" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/habr.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Новостной блог"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.youtube.com/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/youtube.jpg' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Смотрите любимые видео, слушайте любимые песни, загружайте собственные ролики"
            >
        </a>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.ya.ru" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/yandex.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Поисковая система Yandex"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.google.com" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/google.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Поисковая система Google"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.kinopoisk.ru/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/kinopoisk.jpg' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Онлайн кинотеатр"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.reddit.com/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/reddit.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Сеть сообществ, где люди могут погрузиться в свои интересы"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://twitter.com/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/twitter.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Сервис микроблогов и социальная сеть"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://vk.com/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/vk.webp' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Социальная сеть"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://habr.com" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/habr.png' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Новостной блог"
            >
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <a class="card d-block h-100 bg-dark" href="https://www.youtube.com/" tabindex="-1" target="_blank">
            <img
                src="<?= PUBLIC_DIR . '/images/catalog/youtube.jpg' ?>"
                class="card-img-top h-100 object-fit-cover"
                alt="Смотрите любимые видео, слушайте любимые песни, загружайте собственные ролики"
            >
        </a>
    </div>
</div>
</div>

<div class="catalog-btn-group mt-5 cssanimation blurInTop">
    <a href="/catalog/blogs" class="btn btn-outline-purple">Блоги</a>
    <a href="/catalog/social-network" class="btn btn-outline-purple">Социальные сети</a>
    <a href="/catalog/video-hosting" class="btn btn-outline-purple">Видеохостинги</a>
    <a href="/catalog/search-engines" class="btn btn-outline-purple">Поисковые системы</a>
    <a href="/catalog/games" class="btn btn-outline-purple">Игры</a>
    <a href="/catalog/online-cinemas" class="btn btn-outline-purple">Онлайн кинотеатры</a>
    <a href="/catalog/news" class="btn btn-outline-purple">Новостные ресурсы</a>
    <a href="/catalog/entertainments" class="btn btn-outline-purple">Развлечения</a>
    <a href="/catalog/business" class="btn btn-outline-purple">Бизнес</a>
    <a href="/catalog/it" class="btn btn-outline-purple">Интернет технологии</a>
    <a href="/catalog/bulletin-boards" class="btn btn-outline-purple">Доски объявлений</a>
    <a href="/catalog/art" class="btn btn-outline-purple">Искусство</a>
    <a href="/catalog/science" class="btn btn-outline-purple">Наука</a>
    <a href="/catalog/culture" class="btn btn-outline-purple">Культура</a>
    <a href="/catalog/state" class="btn btn-outline-purple">Государство</a>
    <a href="/catalog/sport" class="btn btn-outline-purple">Спорт</a>
    <a href="/catalog/technic" class="btn btn-outline-purple">Техника</a>
    <a href="/catalog/work" class="btn btn-outline-purple">Работа</a>
    <a href="/catalog/medicine" class="btn btn-outline-purple">Медицина</a>
    <a href="/catalog/shops" class="btn btn-outline-purple">Магазины</a>
    <a href="/catalog/education" class="btn btn-outline-purple">Образование</a>
    <a href="/catalog/others" class="btn btn-outline-purple">Прочее</a>
</div>

<?php if (isset($_SESSION['email_confirmed'])): ?>
    <div class="offcanvas offcanvas-start bg-dark" tabindex="-1" id="add_site">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Добавить сайт в каталог</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Закрыть"></button>
        </div>
        <div class="offcanvas-body">
            <form method="post" action="<?= $_SERVER['REQUEST_URI'] ?>">
                <div class="mb-3">
                    <label for="heading" class="form-label">Название сайта</label>
                    <input type="text" class="form-control" id="heading" placeholder="Введите название сайта">
                    <div class="form-text">Название сайта должно отражать его содержимое</div>
                </div>
                <div class="mb-3">
                    <label for="url" class="form-label">Адрес сайта</label>
                    <input type="text" class="form-control" id="url" placeholder="Введите адрес сайта">
                    <div class="form-text">
                        Введите полный адрес главной страницы сайта. Лучшим вариантом будет скопировать его из адресной строки.
                        Сайт должен использовать защищенный протокол https
                    </div>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Описание сайта</label>
                    <textarea class="form-control" id="description" placeholder="Введите описание сайта"></textarea>
                </div>
                <select class="form-select" aria-label="Выберите категорию">
                    <option value="1">Блоги</option>
                    <option value="2">Социальные сети</option>
                    <option value="3">Видеохостинги</option>
                    <option value="1">Поисковые системы</option>
                    <option value="2">Игры</option>
                    <option value="3">Онлайн кинотеатры</option>
                    <option value="1">Новостные ресурсы</option>
                    <option value="2">Развлечения</option>
                    <option value="3">Бизнес</option>
                    <option value="1">Интернет технологии</option>
                    <option value="2">Доски объявлений</option>
                    <option value="3">Искусство</option>
                    <option value="1">Наука</option>
                    <option value="2">Культура</option>
                    <option value="3">Государство</option>
                    <option value="1">Спорт</option>
                    <option value="2">Техника</option>
                    <option value="3">Работа</option>
                    <option value="1">Медицина</option>
                    <option value="2">Магазины</option>
                    <option value="3">Образование</option>
                    <option value="3">Прочее</option>
                </select>
                <div class="mb-3 mt-3">
                    <label for="image" class="form-label">Логотип сайта</label>
                    <input type="file" class="form-control" id="image">
                    <div class="form-text">Загрузите изображение. Оно будет являться логотипом сайта</div>
                </div>
                <button type="submit" class="btn btn-primary">Отправить</button>
            </form>
        </div>
    </div>
<?php endif; ?>
