<?php
declare(strict_types=1);

// Action: cart (add / update / remove). Included from src/request.php.
$id = (int)post('id');
$quantity = filter_var(post('qty'),FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>9999]]);
if ($quantity === 0) { unset($_SESSION['cart'][$id]); $_SESSION['cart_notice']='Item removed from your cart.'; go('cart'); }
$product = run('SELECT stock FROM products WHERE id=? AND is_available=1',[$id])->fetch();
if ($quantity === false || !$product || $quantity > $product['stock']) {
    throw new DomainException('That quantity is unavailable.');
}
$_SESSION['cart'][$id] = $quantity;
if (post('cart_operation') === 'update') { $_SESSION['cart_notice']='Cart updated successfully.'; }
go('cart');
