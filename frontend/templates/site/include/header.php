<?php
    /**
     * @var $page - current page
     */

    $disabled = empty($_SESSION['email_confirmed']) ? 'disabled' : '';
    $user_auth = isset($_SESSION['user_is_auth']);
    $email_confirmed = isset($_SESSION['email_confirmed']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-warning">
    <div class="container-fluid">
        <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarTogglerDemo01"
                aria-controls="navbarTogglerDemo01"
                aria-expanded="false"
                aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse mt-2 mt-lg-0" id="navbarTogglerDemo01">
            <h1 class="m-0 d-flex align-items-center">
                <a class="navbar-brand p-1 ff-header" href="/">
                    <i class="bi bi-bookmarks"></i>
                    Bookmarks
                </a>
            </h1>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ff-info">
                <li class="nav-item">
                    <a
                            class="<?= $page === 'index.php' ? 'nav-link active not-move' : 'nav-link not-move' ?>"
                            href="/"
                    >
                        На главную
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center me-lg-2 me-0 animation:hover">
                    <a
                            class="<?= $page === 'bookmarks.php' ? 'nav-link active' : 'nav-link' ?> <?= $disabled ?>"
                            href="/bookmarks"
                    >
                        Закладки
                    </a>
                    <?php if ($email_confirmed): ?>
                        <span class="badge bg-primary ms-2 ms-lg-0 cssanimation heartbeatSlow">5</span>
                    <?php endif; ?>
                </li>
                <li class="nav-item d-flex align-items-center me-lg-2 me-0 animation:hover">
                    <a
                            class="<?= $page === 'notes.php' ? 'nav-link active' : 'nav-link' ?> <?= $disabled ?>"
                            href="/notes"
                    >
                        Заметки
                    </a>
                    <?php if ($email_confirmed): ?>
                        <span class="badge bg-info ms-2 ms-lg-0 cssanimation heartbeatSlow">15</span>
                    <?php endif; ?>
                </li>
                <li class="nav-item d-flex align-items-center me-lg-2 me-0 animation:hover">
                    <a
                            class="nav-link text-warning not-move <?= $disabled ?>"
                            href="/important"
                    >
                        Важное
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center me-lg-2 me-0 animation:hover">

                    <a
                            class="<?= $page === 'catalog/catalog.php' ? 'nav-link active not-move' : 'nav-link not-move' ?>"
                            href="/catalog"
                    >
                        Каталог
                    </a>
                    <?php if ($email_confirmed): ?>
                        <span class="badge bg-purple ms-2 ms-lg-0 cssanimation heartbeatSlow">178</span>
                    <?php endif; ?>
                </li>
            </ul>
            <?php if ($email_confirmed): ?>
                <a
                    class="btn btn-outline-warning ff-info me-2"
                    href="/profile"
                >
                    Профиль
                </a>
            <?php endif; ?>
            <a
                    class="btn btn-outline-info ff-info"
                    href="<?= isset($_SESSION['user_is_auth']) ? '/logout' : '/login' ?>"
            >
                <?= isset($_SESSION['user_is_auth']) ? 'Выйти' : 'Войти' ?>
            </a>
        </div>
    </div>
</nav>
