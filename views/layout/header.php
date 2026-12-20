<?php declare(strict_types=1); ?>


<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">

        <title>Sarawak Heritage Market</title>
        <link rel="stylesheet" href="assets/css/base.css">
        <link rel="stylesheet" href="assets/css/components.css">
        <link rel="stylesheet" href="assets/css/storefront.css">
        <link rel="stylesheet" href="assets/css/theme.css">
        <link rel="stylesheet" href="assets/css/product.css">
        <link rel="stylesheet" href="assets/css/header-brand.css">
        <link rel="stylesheet" href="assets/css/auth.css">
        <link rel="stylesheet" href="assets/css/enhancements.css?v=2">
        <link rel="stylesheet" href="assets/css/market.css?v=22">

        <script src="assets/js/gallery.js?v=4" defer></script>

    </head>

    <body>
        <header>
            <a class="brand" href="?page=home" aria-label="Sarawak Heritage Market — Home">
                <span class="brand-emblem">
                    <img src="images/brand-logo.jpg" alt="">
                </span>
                <span class="brand-wordmark">
                    <span>Sarawak</span>
                    <small>Heritage Market</small>
                </span></a>

            <nav>
                <?php if (!$admin): ?>
                    <a href="?page=shop#collection">Shop</a>
                    <a href="?page=cart" aria-label="Cart, <?= array_sum($_SESSION['cart']) ?> items"><?= marketIcon('bag') ?> Cart (<?= array_sum($_SESSION['cart']) ?>)</a>
                    <?php if ($user): ?><a href="?page=orders">Orders</a><?php endif ?>
                    <a href="?page=story">Our Story</a>
                <?php else: ?>
                    <a href="?page=admin">Dashboard</a>
                <?php endif ?>

                <?php if ($user): ?>
                    <a href="?page=profile">Profile</a>
                <form method="post"><?= token() ?><button class="sign-out-button" name="action" value="logout"><?= marketIcon('logout') ?> Sign out</button></form>
                <?php else: ?><a href="?page=login"><?= marketIcon('user') ?> Sign in</a><?php endif ?>


            </nav>
        </header>

        <main>
            <?php if ($error): ?>
            <p class="alert" role="alert"><?= e($error) ?></p>
            <?php endif ?>
