<?php
    /**
     * @var $meta - array with meta information. Title, description and keywords
     */

    extract($meta);

    /**
     * @var $title - page title
     * @var $description - page description
     * @var $keywords - page keywords
     */
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="frontend/public/css/bootstrap.min.css" />
    <link rel="stylesheet" href="frontend/public/bootstrap-icons/icons.css" />
    <link rel="stylesheet" href="frontend/public/css/cssanimation.min.css" />
    <link rel="stylesheet" href="frontend/public/css/style.css" />
    <script src="frontend/public/scripts/bootstrap.bundle.min.js"></script>
    <script src="frontend/public/scripts/letteranimation.min.js"></script>
    <script src="frontend/public/scripts/main.js"></script>
    <meta name="description" content="<?= $description ?>">
    <meta name="keywords" content="<?= $keywords ?>">
    <title><?= $title ?></title>
</head>
