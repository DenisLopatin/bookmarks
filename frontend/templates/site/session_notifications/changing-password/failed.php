<?php if (isset($_SESSION['changing_password_failed'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-danger" role="alert">
                <p class="mb-0"><?= $_SESSION['changing_password_failed'] ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['changing_password_failed']) ?>
<?php endif; ?>
