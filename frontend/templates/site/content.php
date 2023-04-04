<?php
    /**
     * @var $page - current page
     * @var $scripts - array of js scripts for the page
     */
?>

<?php require_once 'include/head.php' ?>

<body class="bg-dark text-light">

    <div class="root d-flex flex-column vh-100">

        <?php require_once 'include/header.php' ?>

        <main class="container mt-5 mb-5">
            <?php require_once 'session_notifications/captcha/index.php' ?>
            <?php require_once 'session_notifications/registration/index.php' ?>
            <?php require_once 'session_notifications/login/index.php' ?>
            <?php require_once 'session_notifications/email-verify/index.php' ?>
            <?php require_once 'session_notifications/password-recover/index.php' ?>
            <?php require_once 'session_notifications/changing-password/index.php' ?>
            <?php require_once 'session_notifications/feedback/index.php' ?>
            <?php require_once 'session_notifications/change_data/index.php' ?>
            <?php require_once 'session_notifications/site_proposed/index.php' ?>
            <?php require_once 'session_notifications/site_data/index.php' ?>
            <?php require_once 'session_notifications/upload/index.php' ?>
            <?php require_once 'frontend/pages/' . $page ?>
        </main>

        <?php require_once 'include/footer.php' ?>

    </div>

    <?php if (!empty($scripts)): ?>
        <?php foreach ($scripts as $url): ?>
            <script src="<?= $url ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
