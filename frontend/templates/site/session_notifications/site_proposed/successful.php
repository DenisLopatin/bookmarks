<?php if (isset($_SESSION['site_was_proposed_successful'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-success" role="alert">
                <p class="mb-0"><?= $_SESSION['site_was_proposed_successful'] ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['site_was_proposed_successful']) ?>
<?php endif; ?>
