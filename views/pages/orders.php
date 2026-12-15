<?php declare(strict_types=1); ?>
    <h1>Your orders</h1>
    <?php foreach (run('SELECT * FROM orders WHERE account_id=? ORDER BY id DESC',[$user['id']])->fetchAll() as $o): ?>
        <p><a href="?page=receipt&amp;id=<?= $o['id'] ?>">Order #<?= $o['id'] ?></a> · <?= e($o['status']) ?> · <?= money($o['total']) ?></p>
    <?php endforeach ?>
