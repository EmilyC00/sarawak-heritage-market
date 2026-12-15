<?php
declare(strict_types=1);

// Action: pay (simulated payment). Included from src/request.php.
if (!$user) { $_SESSION['after_login']='checkout'; go('login'); }
$cart = $_SESSION['cart'];
if (!$cart) { throw new DomainException('Your cart is empty.'); }
ksort($cart,SORT_NUMERIC);
$db->beginTransaction();
$items=[]; $total=0;
foreach ($cart as $id=>$quantity) {
    $row=run('SELECT * FROM products WHERE id=? FOR UPDATE',[$id])->fetch();
    if (!$row || !$row['is_available'] || $quantity > $row['stock']) {
        throw new DomainException('Stock changed. Update your cart and try again.');
    }
    $total += (int)str_replace('.','',$row['price'])*$quantity;
    $items[] = [$id,$row['name'],$quantity,$row['price']];
}
$total = sprintf('%d.%02d',intdiv($total,100),$total%100);
$delivery = implode(', ',[$user['address'],$user['postcode'],$user['city'],$user['state']]);
run("INSERT INTO orders(account_id,status,total,delivery) VALUES (?,'pending_payment',?,?)",[$user['id'],$total,$delivery]);
$order = (int)$db->lastInsertId();
$paid = post('payment') === 'approve';
foreach ($items as $item) {
    run('INSERT INTO order_items(order_id,product_id,name,quantity,price) VALUES (?,?,?,?,?)',[$order,...$item]);
    if ($paid) { run('UPDATE products SET stock=stock-? WHERE id=?',[$item[2],$item[0]]); }
}
run('INSERT INTO payments(order_id,result,amount) VALUES (?,?,?)',[$order,$paid?'paid':'failed',$total]);
run('UPDATE orders SET status=? WHERE id=?',[$paid?'confirmed':'failed',$order]);
if ($paid) { run('INSERT INTO notifications(order_id,email) VALUES (?,?)',[$order,$user['email']]); }
$db->commit();
if ($paid) {
    $_SESSION['cart']=[];
    try {
        if (sendReceipt($config,$user['email'],$order,$total)) {
            run('UPDATE notifications SET sent_at=CURRENT_TIMESTAMP WHERE order_id=?',[$order]);
        }
    } catch (Throwable $mailFailure) {
        error_log($mailFailure->getMessage());
    }
}
go('receipt&id='.$order);
