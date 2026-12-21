<?php declare(strict_types=1);
$o = run('SELECT * FROM orders WHERE id=? AND account_id=?', [(int)($_GET['id'] ?? 0), $user['id']])->fetch();
if (!$o) { echo '<p>Order not found.</p>'; return; }
$items = run('SELECT * FROM order_items WHERE order_id=?', [$o['id']])->fetchAll();
$steps = ['pending_payment' => 'Pending', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'completed' => 'Completed'];
$stepOrder = array_keys($steps);
$currentIndex = array_search($o['status'], $stepOrder, true);
?>
<section class="orders-page">
    <p class="eyebrow no-print">ORDER RECEIPT</p>
    <article class="order-card receipt-card">
        <div class="receipt-brand">
            <img src="images/brand-logo.jpg" alt="Sarawak Heritage Market" class="receipt-logo">
            <div>
                <div class="receipt-brand-name">Sarawak Heritage Market</div>
                <div class="receipt-brand-sub">Official Order Receipt (Simulated)</div>
            </div>
        </div>

        <div class="order-header">
            <div>
                <h1>Order #<?= (int)$o['id'] ?></h1>
                <p><?= e($o['created_at']) ?></p>
            </div>
            <span class="order-status"><?= e(ucwords(str_replace('_', ' ', $o['status']))) ?></span>
        </div>

        <?php if ($currentIndex !== false): ?>
            <div class="order-progress no-print" aria-label="Order progress" style="display:flex; gap:.5rem; flex-wrap:wrap; margin:1rem 0; font-size:.82rem;">
                <?php foreach ($stepOrder as $i => $key):
                    $done = $i <= $currentIndex;
                ?>
                    <span style="padding:.25rem .65rem; border-radius:2rem; <?= $done ? 'background:#743b27; color:#fff8ee; font-weight:600;' : 'background:#f2e5d2; color:#75665b;' ?>">
                        <?= e($steps[$key]) ?>
                    </span>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <p><strong>Delivery address:</strong> <?= e($o['delivery']) ?></p>

        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Unit price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td data-label="Item"><?= e($item['name']) ?></td>
                            <td data-label="Unit price"><?= money($item['price']) ?></td>
                            <td data-label="Qty"><?= (int)$item['quantity'] ?></td>
                            <td data-label="Subtotal"><?= money((float)$item['price'] * (int)$item['quantity']) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="order-footer">
            <div class="no-print" style="display:flex; gap:.6rem; flex-wrap:wrap;">
                <button type="button" class="button" onclick="window.print()">Print receipt</button>
                <a class="button" href="?page=orders" style="background:transparent; color:#743b27; border:1px solid #9b624c;">Back to orders</a>
            </div>
            <strong>Total <?= money($o['total']) ?></strong>
        </div>
    </article>
</section>