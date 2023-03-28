<?php if (isset($_SESSION['changing_password_failed'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-danger" role="alert">
                <p class="mb-0">
                    <i class="bi bi-exclamation-square me-2 mb-1 d-inline-block"></i>
                    <?= $_SESSION['changing_password_failed'] ?>
                </p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['changing_password_failed']) ?>
<?php endif; ?>
