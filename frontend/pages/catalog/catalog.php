<?php
    $captcha_color = $_SESSION['captcha_color'];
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
        <button
            class="btn btn-outline-danger ms-2"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#rules_for_add_site"
        >
            Правила
        </button>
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

<div class="offcanvas offcanvas-end bg-dark" tabindex="-1" id="rules_for_add_site">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Правила добавления сайта</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Закрыть"></button>
    </div>
    <div class="offcanvas-body">
        <ol>
            <li>Вы должны быть авторизованы в системе</li>
            <li>Сайт необязательно должен принадлежать вам</li>
            <li>Сайт должен поддерживать защищенный протокол https</li>
            <li>Сайт не должен нарушать действующее законодательство РФ</li>
            <li>Адрес сайта должен вести на главную страницу</li>
            <li>Внимательно заполните поля при добавлении сайта в каталог</li>
            <li>Действует ручная модерация, нет смысла пытаться обмануть систему</li>
            <li>Предложенный сайт будет рассмотрен и добавлен в течение 14 дней</li>
            <li>Вам может прийти уведомление на почту о статусе заявки</li>
        </ol>
    </div>
</div>

<?php if (isset($_SESSION['email_confirmed'])): ?>
    <div class="offcanvas offcanvas-start bg-dark" tabindex="-1" id="add_site">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Добавить сайт в каталог</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Закрыть"></button>
        </div>
        <div class="offcanvas-body">
            <form method="post" action="<?= $_SERVER['REQUEST_URI'] ?>" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="heading" class="form-label">Название сайта</label>
                    <input name="heading" type="text" class="form-control" id="heading" placeholder="Введите название сайта" required>
                    <div class="form-text">Название сайта должно отражать его содержимое</div>
                </div>
                <div class="mb-3">
                    <label for="url" class="form-label">Адрес сайта</label>
                    <input name="url" type="text" class="form-control" id="url" placeholder="Введите адрес сайта" required>
                    <div class="form-text">
                        Введите полный адрес главной страницы сайта. Лучшим вариантом будет скопировать его из адресной строки.
                        Сайт должен использовать защищенный протокол https
                    </div>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Описание сайта</label>
                    <textarea name="description" class="form-control" id="description" placeholder="Введите описание сайта" required></textarea>
                </div>
                <select name="category" class="form-select" aria-label="Выберите категорию" required>
                    <option value="blogs">Блоги</option>
                    <option value="social-network">Социальные сети</option>
                    <option value="video-hosting">Видеохостинги</option>
                    <option value="search-engines">Поисковые системы</option>
                    <option value="games">Игры</option>
                    <option value="online-cinemas">Онлайн кинотеатры</option>
                    <option value="news">Новостные ресурсы</option>
                    <option value="entertainments">Развлечения</option>
                    <option value="business">Бизнес</option>
                    <option value="it">Интернет технологии</option>
                    <option value="bulletin-boards">Доски объявлений</option>
                    <option value="art">Искусство</option>
                    <option value="science">Наука</option>
                    <option value="culture">Культура</option>
                    <option value="state">Государство</option>
                    <option value="sport">Спорт</option>
                    <option value="technic">Техника</option>
                    <option value="work">Работа</option>
                    <option value="medicine">Медицина</option>
                    <option value="shops">Магазины</option>
                    <option value="educations">Образование</option>
                    <option value="others">Прочее</option>
                </select>
                <div class="mb-3 mt-3">
                    <label for="image" class="form-label">Логотип сайта</label>
                    <input name="image" type="file" class="form-control" id="image" required>
                    <input type="hidden" name="MAX_FILE_SIZE" value="500000" />
                    <div class="form-text">Загрузите изображение. Оно будет являться логотипом сайта</div>
                </div>
                <div class="mb-3">
                    <p class="ff-text">Выберите указанный цвет:</p>
                    <p class="h-50px bg-captcha-<?= $captcha_color ?>"></p>
                </div>
                <div class="btn-group d-flex mb-3 gap-3" role="group" aria-label="Выберите нужный цвет">
                    <input type="radio" class="btn-check" name="captcha_color" id="captcha_color_1" autocomplete="off" value="blue" checked>
                    <label class="btn btn-outline-primary h-50px" for="captcha_color_1"></label>

                    <input type="radio" class="btn-check" name="captcha_color" id="captcha_color_2" autocomplete="off" value="red">
                    <label class="btn btn-outline-danger h-50px" for="captcha_color_2"></label>

                    <input type="radio" class="btn-check" name="captcha_color" id="captcha_color_3" autocomplete="off" value="green">
                    <label class="btn btn-outline-success h-50px" for="captcha_color_3"></label>

                    <input type="radio" class="btn-check" name="captcha_color" id="captcha_color_4" autocomplete="off" value="white">
                    <label class="btn btn-outline-light h-50px" for="captcha_color_4"></label>

                    <input type="radio" class="btn-check" name="captcha_color" id="captcha_color_5" autocomplete="off" value="yellow">
                    <label class="btn btn-outline-warning h-50px" for="captcha_color_5"></label>
                </div>
                <button type="submit" class="btn btn-primary">Отправить</button>
            </form>
        </div>
    </div>
<?php endif; ?>
