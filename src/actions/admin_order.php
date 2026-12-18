<?php
    declare(strict_types=1);

    // Admin action: status (order status change). Admin check happens in src/request.php.
    $id=(int)post('id');
    $next=post('status');
    $db->beginTransaction();
    $old=run('SELECT status FROM orders WHERE id=? FOR UPDATE',[$id])->fetchColumn();


    if (!in_array($next,$transitions[$old] ?? [],true)) {
        throw new DomainException('That status change is not allowed.');
    }

    if ($next==='cancelled') {

        foreach (run('SELECT product_id,quantity FROM order_items
            WHERE order_id=?
            ORDER BY product_id',
            [$id])->fetchAll() as $item) {

            run('UPDATE products SET stock=stock+?
                WHERE id=?',
                [$item['quantity'],
                $item['product_id']]);
        }


        run("UPDATE payments SET result='refunded' WHERE order_id=?",[$id]);
    }


    run('UPDATE orders SET status=? WHERE id=?',[$next,$id]);

    audit('status',$id,$old,$next);


    $db->commit();

    go('admin&section=transactions');
?>