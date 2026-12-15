<?php declare(strict_types=1);
$o=run('SELECT * FROM orders WHERE id=? AND account_id=?',[(int)($_GET['id']??0),$user['id']])->fetch();
if (!$o) { echo '<p>Order not found.</p>'; return; } ?>
    <h1>Order #<?= $o['id'] ?></h1><p>Status: <?= e($o['status']) ?></p>
    <p>Delivery: <?= e($o['delivery']) ?></p>
    <?php foreach (run('SELECT * FROM order_items WHERE order_id=?',[$o['id']])->fetchAll() as $item): ?>
        <p><?= e($item['name']) ?> × <?= $item['quantity'] ?> · <?= money($item['price']) ?> each</p>
    <?php endforeach ?>
    <h2>Total <?= money($o['total']) ?></h2>
