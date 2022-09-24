<?php if (isset($_SESSION['email_verify_successful'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-success" role="alert">
                <p class="mb-0">
                    <?= $_SESSION['user']['fullname'] ?>, вы успешно подтвердили ваш адрес электронной почты <?= $_SESSION['user']['email'] ?>.
                    Теперь вы можете использовать весь функционал приложения бесплатно и без ограничений!
                </p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['email_verify_successful']) ?>
<?php endif; ?>
