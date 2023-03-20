<?php
    $user_id = $_SESSION['user']['id'];
    $user_name = $_SESSION['user']['name'];
    $user_surname = $_SESSION['user']['surname'];
    $user_fullname = $_SESSION['user']['fullname'];
    $user_email = $_SESSION['user']['email'];
    $user_registration_date = $_SESSION['user']['registration_date'];
    $admin = $_SESSION['user']['admin'];
?>

<h2 class="mb-5 ff-heading">
    Ваш личный кабинет <span class="badge bg-secondary ff-text"><?= $user_fullname ?></span>
</h2>

<div class="row">
    <div class="col-12 col-md-6">
        <ul class="list-group">
            <li class="list-group-item bg-dark text-light">Имя: <?= $user_name ?></li>
            <li class="list-group-item bg-dark text-light">Фамилия: <?= $user_surname ?></li>
            <li class="list-group-item bg-dark text-light">Дата регистрации: <?= $user_registration_date ?></li>
            <li class="list-group-item bg-dark text-light">Почта: <?= $user_email ?></li>
            <li class="list-group-item bg-dark text-light">Роль: <?= $admin ? 'Администратор' : 'Пользователь' ?></li>
        </ul>

        <form method="post" action="<?= $_SERVER['REQUEST_URI'] ?>">
            <div class="mt-5 mb-3">
                <label for="name" class="form-label">Вы можете изменить имя</label>
                <input name="name" id="name" type="text" class="form-control" placeholder="Введите новое имя" value="<?= $user_name ?>">
            </div>
            <div class="mb-3">
                <label for="surname" class="form-label">Вы можете изменить фамилию</label>
                <input name="surname" id="surname" type="text" class="form-control" placeholder="Введите новую фамилию" value="<?= $user_surname ?>">
            </div>
            <input name="id" type="hidden" value="<?= $user_id ?>">
            <button class="btn btn-outline-warning" type="submit">Применить</button>
        </form>
    </div>
    <div class="col-12 col-md-6 mt-md-0 mt-4">
        <div class="card bg-dark mb-4">
            <div class="card-body">
                Добро пожаловать в ваш личный кабинет!
            </div>
        </div>
        <div class="card bg-dark mb-4">
            <div class="card-body">
                Здесь вы можете изменить некоторые параметры вашего аккаунта.
            </div>
        </div>
        <div class="card bg-dark">
            <div class="card-body">
                Если вам нужен дополнительный функционал, например, изменить адрес электронной почты,
                то напишите об этом через форму обратной связи.
            </div>
        </div>
        <?php if ($admin): ?>
            <a class="btn btn-outline-warning mt-5" href="/admin">Перейти в панель администратора</a>
        <?php endif; ?>
    </div>
</div>
