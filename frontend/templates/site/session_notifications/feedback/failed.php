<?php if (isset($_SESSION['feedback_failed'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-danger" role="alert">
                <p class="mb-0"><?= $_SESSION['feedback_failed'] ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['feedback_failed']) ?>
<?php endif; ?>
