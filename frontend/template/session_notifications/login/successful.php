<?php if (isset($_SESSION['login_successful'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-success" role="alert">
                <p class="mb-0">
                    С возвращением <?= $_SESSION['user']['fullname'] ?>. Рады вновь видеть вас!
                </p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['login_successful']) ?>
<?php endif; ?>
