<?php if (isset($_SESSION['password_recover_failed'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-danger" role="alert">
                <p class="mb-0"><?= $_SESSION['password_recover_failed'] ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['password_recover_failed']) ?>
<?php endif; ?>
