<?php if (isset($_SESSION['change_data_successful'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-success" role="alert">
                <p class="mb-0"><?= $_SESSION['change_data_successful'] ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['change_data_successful']) ?>
<?php endif; ?>
