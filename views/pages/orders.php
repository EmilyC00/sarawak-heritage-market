<?php declare(strict_types=1);
$orders = run('SELECT * FROM orders WHERE account_id=? ORDER BY id DESC', [$user['id']])->fetchAll();
$steps = ['pending_payment' => 'Pending', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'completed' => 'Completed'];
$stepOrder = array_keys($steps);
?>
<section class="orders-page">
    <p class="eyebrow">YOUR ACCOUNT</p>
    <h1>Your orders</h1>
    <?php if (!$orders): ?>
        <div class="empty-orders">
            <p>You have not placed an order yet.</p>
            <a class="button" href="?page=shop">Explore the collection</a>
        </div>
    <?php endif ?>
    <?php foreach ($orders as $order):
        $items = run('SELECT i.name AS purchased_name, i.quantity, i.price AS purchased_price, p.* FROM order_items i JOIN products p ON p.id=i.product_id WHERE i.order_id=? ORDER BY i.product_id', [$order['id']])->fetchAll();
        $currentIndex = array_search($order['status'], $stepOrder, true);
    ?>
        <article class="order-card">
            <div class="order-header">
                <div><strong>Order #<?= (int)$order['id'] ?></strong><p><?= e($order['created_at']) ?></p></div>
                <span class="order-status"><?= e(ucwords(str_replace('_', ' ', $order['status']))) ?></span>
            </div>

            <?php if ($currentIndex !== false): ?>
                <div class="order-progress" aria-label="Order progress" style="display:flex; gap:.5rem; flex-wrap:wrap; margin:1rem 0 .25rem; font-size:.82rem;">
                    <?php foreach ($stepOrder as $i => $key):
                        $done = $i <= $currentIndex;
                    ?>
                        <span style="padding:.25rem .65rem; border-radius:2rem; <?= $done ? 'background:#743b27; color:#fff8ee; font-weight:600;' : 'background:#f2e5d2; color:#75665b;' ?>">
                            <?= e($steps[$key]) ?>
                        </span>
                    <?php endforeach ?>
                </div>
            <?php endif ?>

            <?php foreach ($items as $item): ?>
                <div class="order-product">
                    <img src="<?= e(productImage($item)) ?>" alt="<?= e($item['purchased_name']) ?>">
                    <div><strong><?= e($item['purchased_name']) ?></strong><p>Quantity <?= (int)$item['quantity'] ?> · <?= money($item['purchased_price']) ?> each</p></div>
                </div>
            <?php endforeach ?>
            <div class="order-footer">
                <a href="?page=receipt&amp;id=<?= (int)$order['id'] ?>">View receipt →</a>
                <strong>Total <?= money($order['total']) ?></strong>
            </div>
        </article>
    <?php endforeach ?>
</section>