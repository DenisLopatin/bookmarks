<?php if (isset($_SESSION['feedback_successful'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-success" role="alert">
                <p class="mb-0"><?= $_SESSION['feedback_successful'] ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['feedback_successful']) ?>
<?php endif; ?>
