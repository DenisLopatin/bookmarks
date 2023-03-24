<?php if (isset($_SESSION['captcha_color_failed'])): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert bg-danger" role="alert">
                <p class="mb-0"><?= $_SESSION['captcha_color_failed'] ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['captcha_color_failed']) ?>
<?php endif; ?>
