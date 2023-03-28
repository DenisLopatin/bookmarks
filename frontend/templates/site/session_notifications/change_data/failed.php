<?php if (isset($_SESSION['change_data_failed'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-danger" role="alert">
                <?php foreach ($_SESSION['change_data_failed'] as $value): ?>
                    <p class="mb-0">
                        <i class="bi bi-exclamation-square me-2 mb-1 d-inline-block"></i>
                        <?= $value ?>
                    </p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['change_data_failed']) ?>
<?php endif; ?>
