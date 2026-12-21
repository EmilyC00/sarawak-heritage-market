<?php declare(strict_types=1);
// Cart totals use current server-side prices.
$total = 0;
$items = [];
foreach ($_SESSION['cart'] as $id => $qty) {
    $item = run('SELECT * FROM products WHERE id=?', [$id])->fetch();
    if (!$item) { continue; }
    $item['quantity'] = (int)$qty;
    $item['subtotal'] = (int)str_replace('.', '', $item['price']) * $qty;
    $total += $item['subtotal'];
    $items[] = $item;
}
?>
<section class="cart-page">
    <p class="eyebrow">YOUR HERITAGE COLLECTION</p>
    <h1><?= $page === 'cart' ? 'Your cart' : 'Checkout' ?></h1>
    <?php if (!empty($_SESSION['cart_notice'])): ?>
        <p class="cart-notice" role="status"><?= e($_SESSION['cart_notice']) ?></p>
        <?php unset($_SESSION['cart_notice']); ?>
    <?php endif ?>
    <?php if ($items): ?>
        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead><tr><th>Product</th><th>Unit price</th><th class="quantity-heading">Quantity</th><th>Subtotal</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): $formId = 'cart-item-'.(int)$item['id']; ?>
                    <tr>
                        <td data-label="Product"><div class="cart-product"><img src="<?= e(productImage($item)) ?>" alt="<?= e($item['name']) ?>"><strong><?= e($item['name']) ?></strong></div></td>
                        <td data-label="Unit price"><?= money($item['price']) ?></td>
                        <td class="quantity-cell" data-label="Quantity">
                            <form id="<?= $formId ?>" method="post" action="?page=cart"><?= token() ?><input type="hidden" name="action" value="cart"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><input type="hidden" name="cart_operation" value="update"></form>
                            <div class="quantity-control" role="group" aria-label="Quantity for <?= e($item['name']) ?>">
                                <button type="button" class="quantity-step" data-cart-step="-1" data-quantity-target="<?= $formId ?>-qty" aria-label="Decrease quantity for <?= e($item['name']) ?>" <?= $item['quantity'] <= 1 ? 'disabled' : '' ?>>−</button>
                                <input id="<?= $formId ?>-qty" form="<?= $formId ?>" aria-label="Quantity for <?= e($item['name']) ?>" name="qty" type="number" min="1" max="<?= max(1,(int)$item['stock']) ?>" value="<?= $item['quantity'] ?>">
                                <button type="button" class="quantity-step" data-cart-step="1" data-quantity-target="<?= $formId ?>-qty" aria-label="Increase quantity for <?= e($item['name']) ?>" <?= $item['stock'] < 1 || $item['quantity'] >= $item['stock'] ? 'disabled' : '' ?>>+</button>
                            </div>
                        </td>
                        <td data-label="Subtotal"><?= money($item['subtotal']/100) ?></td>
                        <td data-label="Action"><div class="cart-actions"><button form="<?= $formId ?>">Update</button><button form="<?= $formId ?>" name="qty" value="0" formnovalidate class="remove-item">Remove</button></div></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="cart-summary"><span>Order total</span><strong><?= money($total/100) ?></strong>
            <?php if ($page === 'cart'): ?><a class="button" href="?page=checkout">Checkout</a><?php endif ?>
        </div>
        <?php if ($page === 'checkout'): ?>
            <p>Deliver to <?= e(implode(', ',[$user['address'],$user['postcode'],$user['city'],$user['state']])) ?></p>
            <form method="post" class="row"><?= token() ?><input type="hidden" name="action" value="pay">
                <button name="payment" value="approve">Simulate successful payment</button>
                <button name="payment" value="decline">Simulate failed payment</button>
            </form>
        <?php endif ?>
    <?php else: ?><p>Your cart is empty. <a href="?page=shop">Explore the collection</a>.</p><?php endif ?>
</section>
