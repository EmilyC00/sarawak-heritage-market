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
        <link rel="stylesheet" href="assets/css/auth.css?v=4">
        <link rel="stylesheet" href="assets/css/enhancements.css?v=5">
        <link rel="stylesheet" href="assets/css/market.css?v=22">
        <script src="assets/js/gallery.js?v=4" defer></script>
        <script src="assets/js/cart.js?v=1" defer></script>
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
                </span>
            </a>

            <nav aria-label="Primary navigation">
                <?php if (!$admin): ?>
                    <a href="?page=shop#collection" <?= $page === 'shop' ? 'aria-current="page"' : '' ?>>Shop</a>
                    <a href="?page=cart" <?= in_array($page, ['cart', 'checkout'], true) ? 'aria-current="page"' : '' ?> aria-label="Cart, <?= array_sum($_SESSION['cart']) ?> items"><?= marketIcon('bag') ?> Cart (<?= array_sum($_SESSION['cart']) ?>)</a>
                    <?php if ($user): ?><a href="?page=orders" <?= in_array($page, ['orders', 'receipt'], true) ? 'aria-current="page"' : '' ?>>Orders</a><?php endif ?>
                    <a href="?page=story" <?= $page === 'story' ? 'aria-current="page"' : '' ?>>Our Story</a>
                <?php else: ?>
                    <a href="?page=admin" <?= $page === 'admin' ? 'aria-current="page"' : '' ?>>Dashboard</a>
                <?php endif ?>

                <?php if ($user): ?>
                    <a href="?page=profile" <?= $page === 'profile' ? 'aria-current="page"' : '' ?>>Profile</a>
                    <form method="post"><?= token() ?><button class="sign-out-button" name="action" value="logout"><?= marketIcon('logout') ?> Sign out</button></form>
                <?php else: ?>
                    <a href="?page=login" <?= in_array($page, ['login', 'register'], true) ? 'aria-current="page"' : '' ?>><?= marketIcon('user') ?> Sign in</a>
                <?php endif ?>
            </nav>
        </header>

        <main>
            <?php if ($error): ?>
            <p class="alert" role="alert"><?= e($error) ?></p>
            <?php endif ?>
