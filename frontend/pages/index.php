<?php
    /**
     * @var $user_auth - user is auth
     * @var $email_confirmed - user email is confirmed
     */
?>

<div class="row">
    <div class="col-12 d-flex align-items-center">
        <h2 class="mb-0 ff-heading opacity-0 cssanimation leFlipInTop random" data-animation="heading">Bookmarks.ru</h2>
        <span
                class="badge bg-secondary ff-text p-2 ms-3 fs-3 d-none d-sm-inline opacity-0 cssanimation"
                data-animation="username"
        >
            <?= $_SESSION['user']['fullname'] ?? 'Гость' ?>
        </span>
    </div>
</div>

<div class="row mt-5 ff-text">
    <div class="col-12 col-md-6 col-xxl-3 opacity-0 cssanimation no-animate-on-phone" data-animation="first-block">
        <div class="card text-white bg-dark mb-3">
            <div class="card-header">Храните закладки в удобном месте</div>
            <div class="card-body">
                <h5 class="card-title">Закладки</h5>
                <p class="card-text">Получить доступ к своим закладкам теперь намного проще</p>
                <a
                        class="btn btn-outline-primary<?= $email_confirmed ? '' : ' disabled' ?>"
                        href="<?= $email_confirmed ? '/bookmarks' : ($user_auth ? '/' : '/login') ?>">
                    Начать
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xxl-3 opacity-0 cssanimation no-animate-on-phone" data-animation="second-block">
        <div class="card text-white bg-dark mb-3">
            <div class="card-header">Создавайте свои заметки</div>
            <div class="card-body">
                <h5 class="card-title">Заметки</h5>
                <p class="card-text">Создавайте заметки. Храните и редактируйте их в приложении</p>
                <a
                        class="btn btn-outline-info<?= $email_confirmed ? '' : ' disabled' ?>"
                        href="<?= $email_confirmed ? '/notes' : ($user_auth ? '/' : '/login') ?>">
                    Начать
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xxl-3 opacity-0 cssanimation no-animate-on-phone" data-animation="third-block">
        <div class="card text-white bg-dark mb-3">
            <div class="card-header">Храните важные данные</div>
            <div class="card-body">
                <h5 class="card-title">Важное</h5>
                <p class="card-text">Храните важные данные на Bookmarks бесплатно и безопасно</p>
                <a
                        class="btn btn-outline-danger<?= $email_confirmed ? '' : ' disabled' ?>"
                        href="<?= $email_confirmed ? '/important' : ($user_auth ? '/' : '/login') ?>">
                    Начать
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xxl-3 opacity-0 cssanimation no-animate-on-phone" data-animation="forth-block">
        <div class="card text-white bg-dark mb-3">
            <div class="card-header">Посетите каталог сайтов</div>
            <div class="card-body">
                <h5 class="card-title">Каталог</h5>
                <p class="card-text">Просматривайте интересные веб ресурсы в нашем каталоге</p>
                <a
                        class="btn btn-outline-purple<?= $email_confirmed ? '' : ' disabled' ?>"
                        href="<?= $email_confirmed ? '/catalog' : ($user_auth ? '/' : '/login') ?>">
                    Начать
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5 ff-text-enlarged">
    <div class="accordion accordion-flush opacity-0 cssanimation no-animate-on-phone" id="accordion-first" data-animation="bottom-block">
        <div class="accordion-item bg-dark">
            <h2 class="accordion-header" id="flush-headingOne">
                <button
                    class="accordion-button collapsed bg-dark text-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#flush-collapseOne"
                    aria-expanded="false"
                    aria-controls="flush-collapseOne"
                >
                    Легко и удобно
                </button>
            </h2>
            <div
                id="flush-collapseOne"
                class="accordion-collapse collapse bg-dark"
                aria-labelledby="flush-headingOne"
                data-bs-parent="#accordion-first"
            >
                <div class="accordion-body">
                    Получите доступ к своей информации в одном месте. Распределяйте ее по группам для удобного
                    поиска.
                </div>
            </div>
        </div>
        <div class="accordion-item bg-dark">
            <h2 class="accordion-header" id="flush-headingTwo">
                <button
                    class="accordion-button collapsed bg-dark text-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#flush-collapseTwo"
                    aria-expanded="false"
                    aria-controls="flush-collapseTwo"
                >
                    Бесплатно
                </button>
            </h2>
            <div
                id="flush-collapseTwo"
                class="accordion-collapse collapse bg-dark"
                aria-labelledby="flush-headingTwo"
            >
                <div class="accordion-body">
                    Вы имеете неограниченный бесплатный доступ к приложению. Все, что нужно для этого сделать - это
                    зарегистрироваться на платформе.
                </div>
            </div>
        </div>
        <div class="accordion-item bg-dark">
            <h2 class="accordion-header" id="flush-headingThree">
                <button
                    class="accordion-button collapsed bg-dark text-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#flush-collapseThree"
                    aria-expanded="false"
                    aria-controls="flush-collapseThree"
                >
                    Безопасно
                </button>
            </h2>
            <div
                id="flush-collapseThree"
                class="accordion-collapse collapse bg-dark"
                aria-labelledby="flush-headingThree"
            >
                <div class="accordion-body">
                    Важные данные хранятся в отдельном разделе. Для его защиты предусмотрена двойная аутентификация,
                    защита пин-кодом, хеширование и дополнительные средства безопасности.
                </div>
            </div>
        </div>
        <div class="accordion-item bg-dark">
            <h2 class="accordion-header" id="flush-headingFour">
                <button
                    class="accordion-button collapsed bg-dark text-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#flush-collapseFour"
                    aria-expanded="false"
                    aria-controls="flush-collapseFour"
                >
                    Каталог
                </button>
            </h2>
            <div
                id="flush-collapseFour"
                class="accordion-collapse collapse bg-dark"
                aria-labelledby="flush-headingFour"
            >
                <div class="accordion-body">
                    Посетите наш каталог сайтов и добавьте интересующие ресурсы в закладки! Вы можете оставить заявление
                    на добавление сайта в каталог.
                </div>
            </div>
        </div>
    </div>
</div>
