<?php if (isset($_SESSION['changing_password_successful'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-success" role="alert">
                <p class="mb-0"><?= $_SESSION['changing_password_successful'] ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['changing_password_successful']) ?>
<?php endif; ?>
