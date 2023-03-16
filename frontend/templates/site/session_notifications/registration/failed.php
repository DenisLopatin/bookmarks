<?php if (!empty($_SESSION['registration_failed'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-danger" role="alert">
                <?php foreach ($_SESSION['registration_failed'] as $error): ?>
                    <p class="mb-0">
                        <i class="bi bi-exclamation-square me-2 mb-1 d-inline-block"></i>
                        <?= $error ?>
                    </p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['registration_failed']) ?>
    <?php unset($_SESSION['registration_data']) ?>
<?php endif; ?>
