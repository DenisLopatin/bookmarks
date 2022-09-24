<?php if (isset($_SESSION['registration_successful'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-success" role="alert">
                <p class="mb-0">
                    Вы успешно зарегистрировались на сайте <?= $_SESSION['user']['name'] . ' ' . $_SESSION['user']['surname'] ?>
                </p>
                <p class="mb-0">
                    Подтвердите ваш адрес электронной почты и получите полный доступ к приложению!
                </p>
                <p class="mb-0">
                    Мы отправили письмо с инструкциями на <?= $_SESSION['user']['email'] ?>. Это займет несколько секунд!
                </p>
                <p class="mb-0">
                    Если вы не подтвердите свой адрес электронной почты в течение 10 минут, то ваша учетная запись будет
                    деактивирована и удалена.
                </p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['registration_successful']) ?>
<?php endif; ?>
