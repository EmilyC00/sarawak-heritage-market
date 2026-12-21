<?php
declare(strict_types=1);

if (empty($admin)) { http_response_code(403); exit('Access denied.'); }

function productForm(array $product, array $categories): void { ?>
    <form method="post" enctype="multipart/form-data" class="stack" data-product-form>
        <?= token() ?><input type="hidden" name="id" value="<?= (int)($product['id']??0) ?>">
        <?php field('name','Product name','text',$product['name']??''); ?>
        <label>Category <select name="category_id" required>
        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= ($product['category_id']??null)===$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach ?>
        </select></label>
        <label>Description <textarea name="description" minlength="20" maxlength="1000" required><?= e($product['description']??'') ?></textarea></label>
        <label>Specifications <textarea name="specifications" maxlength="500"><?= e($product['specifications']??'') ?></textarea></label>
        <label>Price (RM) <input name="price" type="number" step="0.01" min="0.01" max="99999.99" required value="<?= e($product['price']??'') ?>"></label>
        <label>Stock <input name="stock" type="number" min="0" max="9999" required value="<?= e($product['stock']??'0') ?>"></label>
        <label>Image <input name="image" type="file" accept="image/jpeg,image/png,image/webp"></label>
        <label><input type="checkbox" name="available" value="1" <?= ($product['is_available']??true)?'checked':'' ?>> Available</label>
        <button name="action" value="product">Save product</button>
    </form>
<?php }
function chart(string $label, array $rows, bool $currency=false): void {
    $max=max([1,...array_map(static fn($row)=>(float)$row['value'],$rows)]); ?>
    <article><h3><?= e($label) ?></h3><canvas class="dashboard-chart" data-label="<?= e($label) ?>" data-chart="<?= e(json_encode($rows,JSON_THROW_ON_ERROR)) ?>" aria-label="<?= e($label) ?> chart"></canvas>
        <?php foreach ($rows as $row): ?>
            <p><?= e($row['label']) ?> · <?= $currency?money($row['value']):e($row['value']) ?>
            <meter value="<?= e($row['value']) ?>" min="0" max="<?= $max ?>"><?= e($row['value']) ?></meter></p>
        <?php endforeach ?>
        <?php if (!$rows): ?><p>No data for these filters.</p><?php endif ?>
    </article>
<?php }
$section = is_string($_GET['section'] ?? null) ? $_GET['section'] : 'overview';
$sections = ['overview'=>'Overview', 'transactions'=>'Orders', 'categories'=>'Categories', 'products'=>'Products', 'members'=>'Members', 'audit'=>'Audit log'];
if (!isset($sections[$section])) { $section = 'overview'; }
$days = (int)($_GET['days']??30);
$days = in_array($days,[7,30,90],true)?$days:30;
$filter=(int)($_GET['category']??0);
$name=is_string($_GET['member']??null)?mb_substr(trim($_GET['member']),0,100):'';
$where=" WHERE o.created_at>=CURRENT_DATE - INTERVAL $days DAY";
$args=[];
if ($filter>0) { $where.=' AND p.category_id=?'; $args[]=$filter; }
$from=' FROM orders o JOIN order_items i ON o.id=i.order_id JOIN products p ON i.product_id=p.id JOIN categories c ON p.category_id=c.id';
$paid=$where." AND o.status IN ('confirmed','processing','completed')";
$sales=run('SELECT COALESCE(SUM(i.quantity*i.price),0)'.$from.$paid,$args)->fetchColumn();
$transactions=run('SELECT COUNT(DISTINCT o.id)'.$from.$where,$args)->fetchColumn();
$members=run("SELECT COUNT(*) FROM accounts WHERE role='member'")->fetchColumn();
$productCount=run('SELECT COUNT(*) FROM products')->fetchColumn();
$stock=run('SELECT name,stock FROM products WHERE stock<=3 AND is_available=1 ORDER BY stock,name')->fetchAll();
?>
<section class="admin-page"><div class="admin-heading"><p class="eyebrow">STORE MANAGEMENT</p><h1>Admin dashboard</h1><p>Manage your collection and view store activity.</p></div>
<nav class="admin-nav" aria-label="Admin sections"><?php foreach ($sections as $key=>$label): ?><a href="?page=admin&amp;section=<?= e($key) ?>" <?= $section===$key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a><?php endforeach ?></nav>

<?php if ($section==='overview'): ?><section class="admin-panel" id="overview"><h2>Overview</h2>
<form class="row">
    <input type="hidden" name="page" value="admin">
    <label>Period <select name="days">
    <?php foreach ([7,30,90] as $n): ?><option value="<?= $n ?>" <?= $days===$n?'selected':'' ?>>Last <?= $n ?> days</option><?php endforeach ?>
    </select></label>
    <label>Category <select name="category"><option value="0">All categories</option>
    <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $filter===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach ?>
    </select></label>
    <button>Filter</button>
</form>
<div class="admin-stats"><article><span>Sales</span><strong><?= money($sales) ?></strong></article><article><span>Transactions</span><strong><?= $transactions ?></strong></article><article><span>Members</span><strong><?= $members ?></strong></article><article><span>Products</span><strong><?= $productCount ?></strong></article><article><span>Low stock</span><strong><?= count($stock) ?></strong></article></div>
<div class="grid admin-charts">
    <?php chart('Sales by category',run('SELECT c.name AS label,SUM(i.quantity*i.price) AS value'.$from.$paid.' GROUP BY c.id,c.name ORDER BY value DESC',$args)->fetchAll(),true);
    chart('Sales by day',run('SELECT DATE(o.created_at) AS label,SUM(i.quantity*i.price) AS value'.$from.$paid.' GROUP BY DATE(o.created_at) ORDER BY label DESC LIMIT 14',$args)->fetchAll(),true);
    chart('Orders by status',run('SELECT o.status AS label,COUNT(DISTINCT o.id) AS value'.$from.$where.' GROUP BY o.status ORDER BY label',$args)->fetchAll()); ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
<script src="assets/js/dashboard.js" defer></script>
</section><section class="admin-panel"><h2>Low stock</h2>
<?php foreach ($stock as $p): ?><p><?= e($p['name']) ?> · <span class="badge badge-low">Only <?= (int)$p['stock'] ?> left</span></p><?php endforeach ?>
</section><?php endif ?>

<?php if ($section==='members'): ?><section class="admin-panel" id="members"><h2>Members</h2>
<form class="row"><input type="hidden" name="page" value="admin"><input type="hidden" name="section" value="members"><label>Member name or email <input name="member" value="<?= e($name) ?>"></label><button>Filter</button></form>
<div class="cart-table-wrap">
    <table class="cart-table">
        <thead><tr><th>Name</th><th>Email</th><th>Orders</th></tr></thead>
        <tbody>
        <?php foreach (run("SELECT a.name, a.email, COUNT(o.id) AS order_count FROM accounts a LEFT JOIN orders o ON o.account_id=a.id WHERE a.role='member' AND (LOCATE(?,a.name)>0 OR LOCATE(?,a.email)>0 OR ?='') GROUP BY a.id, a.name, a.email ORDER BY a.name LIMIT 50",[$name,$name,$name])->fetchAll() as $member): ?>
            <tr>
                <td data-label="Name"><?= e($member['name']) ?></td>
                <td data-label="Email"><?= e($member['email']) ?></td>
                <td data-label="Orders"><?= (int)$member['order_count'] ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
</section><?php endif ?>

<?php if ($section==='transactions'): ?><section class="admin-panel" id="transactions"><h2>Transactions and order status</h2>
<div class="cart-table-wrap">
    <table class="cart-table">
        <thead><tr><th>Order</th><th>Status</th><th>Total</th><th>Payment</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach (run('SELECT DISTINCT o.id,o.status,o.total,pm.result FROM payments pm JOIN orders o ON pm.order_id=o.id JOIN order_items i ON o.id=i.order_id JOIN products p ON i.product_id=p.id'.$where.' ORDER BY o.id DESC LIMIT 50',$args)->fetchAll() as $o): ?>
            <tr>
                <td data-label="Order">#<?= (int)$o['id'] ?></td>
                <td data-label="Status"><span class="order-status"><?= e(ucwords(str_replace('_', ' ', $o['status']))) ?></span></td>
                <td data-label="Total"><?= money($o['total']) ?></td>
                <td data-label="Payment"><?= e($o['result']) ?></td>
                <td data-label="Action">
                    <?php if (isset($transitions[$o['status']])): ?>
                        <form method="post" class="cart-actions" style="margin:0;"><?= token() ?><input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                            <select name="status" aria-label="New status for order #<?= (int)$o['id'] ?>">
                                <?php foreach ($transitions[$o['status']] as $next): ?><option><?= e($next) ?></option><?php endforeach ?>
                            </select>
                            <button name="action" value="status">Update</button>
                        </form>
                    <?php else: ?>
                        <small>No actions</small>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
</section><?php endif ?>

<?php if ($section==='categories'): ?><section class="admin-panel" id="categories"><h2>Categories</h2>
<?php foreach ([['id'=>0,'name'=>''],...$categories] as $c): ?>
    <form method="post" class="row"><?= token() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
    <?php field('name',$c['id']?'Edit category':'New category','text',$c['name']); ?>
    <button name="action" value="category">Save category</button></form>
<?php endforeach ?>
</section><?php endif ?>

<?php if ($section==='products'): ?><section class="admin-panel" id="products"><h2>Products</h2>
<form method="get" class="admin-sort"><input type="hidden" name="page" value="admin"><input type="hidden" name="section" value="products"><label>Sort products <select name="product_sort"><option value="name">Name A–Z</option><option value="price_low" <?= ($_GET['product_sort']??'')==='price_low'?'selected':'' ?>>Price low to high</option><option value="price_high" <?= ($_GET['product_sort']??'')==='price_high'?'selected':'' ?>>Price high to low</option><option value="stock" <?= ($_GET['product_sort']??'')==='stock'?'selected':'' ?>>Lowest stock first</option></select></label><button>Sort</button></form>
<details><summary>Add a product</summary><?php productForm([],$categories); ?></details>
<?php $productOrder = match ($_GET['product_sort']??'') { 'price_low'=>'price ASC, name ASC', 'price_high'=>'price DESC, name ASC', 'stock'=>'stock ASC, name ASC', default=>'name ASC' }; ?>
<?php foreach (run('SELECT * FROM products ORDER BY '.$productOrder)->fetchAll() as $p): ?>
    <details class="admin-product"><summary><img src="<?= e(productImage($p)) ?>" alt=""><span><strong><?= e($p['name']) ?></strong><small><?= money($p['price']) ?> · Stock <?= (int)$p['stock'] ?> · <?= $p['is_available'] ? 'Available' : 'Unavailable' ?></small></span></summary>
    <?php productForm($p,$categories); ?></details>
<?php endforeach ?>
</section><?php endif ?>

<?php if ($section==='audit'): ?><section class="admin-panel" id="audit"><h2>Audit log</h2>
<div class="cart-table-wrap">
    <table class="cart-table">
        <thead><tr><th>Date</th><th>Admin</th><th>Action</th><th>Subject</th><th>Change</th></tr></thead>
        <tbody>
        <?php foreach (run('SELECT a.*, u.name FROM audits a JOIN accounts u ON a.admin_id=u.id ORDER BY a.id DESC LIMIT 50')->fetchAll() as $log): ?>
            <tr>
                <td data-label="Date"><?= e($log['created_at']) ?></td>
                <td data-label="Admin"><?= e($log['name']) ?></td>
                <td data-label="Action"><?= e($log['action']) ?></td>
                <td data-label="Subject">#<?= (int)$log['subject'] ?></td>
                <td data-label="Change"><?= e($log['before_value']) ?> → <?= e($log['after_value']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
</section><?php endif ?></section>