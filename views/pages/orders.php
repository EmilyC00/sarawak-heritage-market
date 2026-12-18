<?php declare(strict_types=1);
$orders = run('SELECT * FROM orders WHERE account_id=? ORDER BY id DESC', [$user['id']])->fetchAll();
?>
<section class="orders-page">
    <p class="eyebrow">YOUR ACCOUNT</p><h1>Your orders</h1>
    <?php if (!$orders): ?><div class="empty-orders"><p>You have not placed an order yet.</p><a class="button" href="?page=shop">Explore the collection</a></div><?php endif ?>
    <?php foreach ($orders as $order):
        $items = run('SELECT i.name AS purchased_name, i.quantity, i.price AS purchased_price, p.* FROM order_items i JOIN products p ON p.id=i.product_id WHERE i.order_id=? ORDER BY i.product_id', [$order['id']])->fetchAll(); ?>
        <article class="order-card">
            <div class="order-header"><div><strong>Order #<?= (int)$order['id'] ?></strong><p><?= e($order['created_at']) ?></p></div><span class="order-status"><?= e(ucwords(str_replace('_', ' ', $order['status']))) ?></span></div>
            <?php foreach ($items as $item): ?><div class="order-product"><img src="<?= e(productImage($item)) ?>" alt="<?= e($item['purchased_name']) ?>"><div><strong><?= e($item['purchased_name']) ?></strong><p>Quantity <?= (int)$item['quantity'] ?> · <?= money($item['purchased_price']) ?> each</p></div></div><?php endforeach ?>
            <div class="order-footer"><a href="?page=receipt&amp;id=<?= (int)$order['id'] ?>">View receipt →</a><strong>Total <?= money($order['total']) ?></strong></div>
        </article>
    <?php endforeach ?>
</section>
