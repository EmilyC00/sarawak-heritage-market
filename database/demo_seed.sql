-- Sarawak Heritage Market: synthetic demonstration data, MySQL 8+
-- Select the intended database in phpMyAdmin before importing.
-- BACK UP FIRST. Run ONLY on a dedicated demonstration database.
-- No real emails are sent. Demo accounts have deliberately unusable passwords.
-- Existing products, stock, real accounts and existing orders are not changed.
-- The reserved @demo.invalid accounts and [DEMO SEED ...] deliveries identify
-- simulated records. If the reserved emails already exist, this script does nothing.

START TRANSACTION;
CREATE TEMPORARY TABLE demo_numbers (n INT PRIMARY KEY);
INSERT INTO demo_numbers VALUES (1),(2),(3),(4),(5),(6),(7),(8),(9),(10);

-- Only proceed when at least four categories and twenty products exist and
-- none of our reserved demo email addresses already exist.
CREATE TEMPORARY TABLE demo_guard (ok INT NOT NULL);
INSERT INTO demo_guard
SELECT (SELECT COUNT(*) FROM categories)>=4
   AND (SELECT COUNT(*) FROM products)>=20
   AND NOT EXISTS (SELECT 1 FROM accounts WHERE email LIKE 'shm-demo-%@demo.invalid');

CREATE TEMPORARY TABLE demo_products AS
SELECT id, name, price, ROW_NUMBER() OVER (ORDER BY category_id,id) AS rn
FROM products;

INSERT INTO accounts (name,email,phone,address,postcode,city,state,password_hash,role)
SELECT CONCAT('Demo Member ',CHAR(64+n)), CONCAT('shm-demo-',LPAD(n,2,'0'),'@demo.invalid'),
       '0123456789','123 Jalan Contoh','93000','Kuching','Sarawak',
       '!demo-login-disabled!','member'
FROM demo_numbers CROSS JOIN demo_guard WHERE ok=1;

-- Four orders per synthetic member, 40 in total, spaced over the past 28 days.
-- The label in delivery is an explicit marker, not a real customer address.
INSERT INTO orders (account_id,status,total,delivery,created_at)
SELECT a.id,
  CASE MOD((n.n-1)*4+s.n,10)
    WHEN 0 THEN 'pending_payment' WHEN 1 THEN 'failed'
    WHEN 2 THEN 'cancelled' WHEN 3 THEN 'confirmed'
    WHEN 4 THEN 'confirmed' WHEN 5 THEN 'processing'
    WHEN 6 THEN 'processing' ELSE 'completed' END,
  0.00, CONCAT('[DEMO SEED ',LPAD(n.n,2,'0'),'-',s.n,'] 123 Jalan Contoh, 93000 Kuching, Sarawak'),
  CURRENT_TIMESTAMP - INTERVAL MOD((n.n-1)*4+s.n,28) DAY
FROM demo_numbers n JOIN demo_numbers s ON s.n<=4
JOIN accounts a ON a.email=CONCAT('shm-demo-',LPAD(n.n,2,'0'),'@demo.invalid')
CROSS JOIN demo_guard g WHERE g.ok=1;

-- Two distinct products per order. Snapshot current names and prices.
INSERT INTO order_items (order_id,product_id,name,quantity,price)
SELECT o.id,p.id,p.name,1,p.price
FROM demo_numbers n JOIN demo_numbers s ON s.n<=4
JOIN accounts a ON a.email=CONCAT('shm-demo-',LPAD(n.n,2,'0'),'@demo.invalid')
JOIN orders o ON o.account_id=a.id AND o.delivery=CONCAT('[DEMO SEED ',LPAD(n.n,2,'0'),'-',s.n,'] 123 Jalan Contoh, 93000 Kuching, Sarawak')
JOIN demo_products p ON p.rn IN (MOD((n.n-1)*4+s.n-1,20)+1,MOD((n.n-1)*4+s.n+9,20)+1)
CROSS JOIN demo_guard g WHERE g.ok=1;

UPDATE orders o JOIN accounts a ON a.id=o.account_id
JOIN (SELECT order_id,SUM(quantity*price) AS total FROM order_items GROUP BY order_id) totals ON totals.order_id=o.id
CROSS JOIN demo_guard g
SET o.total=totals.total
WHERE g.ok=1 AND a.email LIKE 'shm-demo-%@demo.invalid' AND o.delivery LIKE '[DEMO SEED %';

-- Pending orders have no payment. Cancelled orders represent refunds.
INSERT INTO payments (order_id,result,amount,created_at)
SELECT o.id,CASE o.status WHEN 'failed' THEN 'failed' WHEN 'cancelled' THEN 'refunded' ELSE 'paid' END,o.total,o.created_at
FROM orders o JOIN accounts a ON a.id=o.account_id CROSS JOIN demo_guard g
WHERE g.ok=1 AND a.email LIKE 'shm-demo-%@demo.invalid' AND o.delivery LIKE '[DEMO SEED %' AND o.status<>'pending_payment';

-- NULL sent_at: demonstration records only, no delivery is claimed.
INSERT INTO notifications (order_id,email,sent_at)
SELECT o.id,a.email,NULL FROM orders o JOIN accounts a ON a.id=o.account_id CROSS JOIN demo_guard g
WHERE g.ok=1 AND a.email LIKE 'shm-demo-%@demo.invalid' AND o.delivery LIKE '[DEMO SEED %'
AND o.status IN ('confirmed','processing','completed','cancelled');
COMMIT;

SELECT CASE WHEN ok=1 THEN 'Demo seed inserted' ELSE 'No changes: requirements not met or demo accounts already exist' END AS result FROM demo_guard;
DROP TEMPORARY TABLE demo_products;
DROP TEMPORARY TABLE demo_guard;
DROP TEMPORARY TABLE demo_numbers;
