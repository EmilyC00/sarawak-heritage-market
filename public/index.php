<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/mail.php';
ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');
session_name('SarawakHeritage');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$_SESSION['cart'] ??= [];

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function run(string $sql, array $args = []): PDOStatement {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}
function go(string $page): never { header('Location: index.php?page='.$page, true, 303); exit; }
function money(mixed $value): string { return 'RM '.number_format((float)$value, 2); }
function token(): string { return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function productImage(array $product): string {
    $image = (string)($product['image_path'] ?? '');
    if (preg_match('~^images/[\w-]+\.(jpg|jpeg|png|webp)$~iD',$image) && is_file(__DIR__.'/'.$image)) return $image;
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i','-',(string)$product['name']),'-'));
    $flat = 'images/product-'.$slug.'-flat.png';
    if (is_file(__DIR__.'/'.$flat)) return $flat;
    $generated = 'images/product-'.$slug.'.png';
    return is_file(__DIR__.'/'.$generated) ? $generated : 'images/heritage-hero.png';
}
function field(string $key, string $label, string $type='text', mixed $value=''): void {
    $rules = match ($key) {
        'name' => 'minlength="3" maxlength="100"',
        'email', 'city' => 'maxlength="100"',
        'phone' => 'pattern="(?:01|[+]601)[0-9]{8,9}"',
        'address' => 'minlength="10" maxlength="200"',
        'postcode' => 'pattern="[0-9]{5}" inputmode="numeric" maxlength="5"',
        'password' => 'minlength="10" maxlength="64" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9\\s]).{10,64}" title="Use upper and lower case, a number and a symbol"',
        'confirm' => 'minlength="10" maxlength="64"',
        default => '',
    };
    echo '<label>'.e($label).'<input required name="'.e($key).'" type="'.e($type).'" value="'.e($value).'" '.$rules.'></label>';
}
function post(string $key): string {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}
function audit(string $action, int $subject, mixed $before, mixed $after): void {
    run('INSERT INTO audits(admin_id,action,subject,before_value,after_value) VALUES (?,?,?,?,?)',
        [$_SESSION['uid'],$action,$subject,json_encode($before,JSON_THROW_ON_ERROR),json_encode($after,JSON_THROW_ON_ERROR)]);
}
function catalogue(): array {
    $q = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']),0,100) : '';
    $category = (int)($_GET['category'] ?? 0);
    $max = filter_var($_GET['max'] ?? null,FILTER_VALIDATE_FLOAT);
    $order = match ($_GET['sort'] ?? '') {'low'=>'p.price ASC, p.id','high'=>'p.price DESC, p.id',default=>'p.id'};
    $where = ' WHERE p.is_available=1';
    $args = [];
    if ($q !== '') { $where .= ' AND (LOCATE(?,p.name)>0 OR LOCATE(?,p.description)>0)'; $args = [$q,$q]; }
    if ($category > 0) { $where .= ' AND p.category_id=?'; $args[] = $category; }
    if ($max !== false && $max !== null && $max > 0) { $where .= ' AND p.price<=?'; $args[] = $max; }
    $from = ' FROM products p JOIN categories c ON c.id=p.category_id'.$where;
    $pages = max(1,(int)ceil((int)run('SELECT COUNT(*)'.$from,$args)->fetchColumn()/8));
    $page = min($pages,max(1,(int)($_GET['n'] ?? 1)));
    $offset = ($page-1)*8;
    $items=run('SELECT p.*, c.name AS category'.$from." ORDER BY $order LIMIT 8 OFFSET $offset",$args)->fetchAll();
    foreach ($items as &$item) { $item['image_path']=productImage($item); }
    return ['items'=>$items,'page'=>$page,'pages'=>$pages];
}
$states = ['Johor','Kedah','Kelantan','Melaka','Negeri Sembilan','Pahang','Penang','Perak','Perlis','Sabah','Sarawak','Selangor','Terengganu','Kuala Lumpur','Labuan','Putrajaya'];
$transitions = ['confirmed'=>['processing','cancelled'],'processing'=>['completed','cancelled']];
$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'shop';
$error = '';
try {
    $path = dirname(__DIR__).'/config.local.php';
    if (!is_file($path)) { throw new RuntimeException('Missing local configuration'); }
    $config = require $path;
    $mailConfig = dirname(__DIR__).'/mail.local.php';
    if (is_file($mailConfig)) { $config['mail'] = require $mailConfig; }
    $db = new PDO($config['dsn'],$config['user'],$config['password'],[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false,
    ]);
    $user = isset($_SESSION['uid']) ? run('SELECT * FROM accounts WHERE id=?',[$_SESSION['uid']])->fetch() : false;
    $admin = $user && $user['role'] === 'admin';
    if (in_array($page,['profile','orders','receipt','checkout','admin'],true) && !$user) {
        $_SESSION['after_login'] = $page === 'checkout' ? 'checkout' : 'shop';
        go('login');
    }
    if ($page === 'admin' && !$admin) { http_response_code(403); exit('Access denied.'); }
    if ($page === 'api') {
        header('Content-Type: application/json');
        echo json_encode(catalogue(), JSON_THROW_ON_ERROR);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!hash_equals($_SESSION['csrf'],post('csrf'))) { http_response_code(403); exit('Refresh the page and try again.'); }
        $action = post('action');
        if (in_array($action,['category','product','status'],true) && !$admin) { http_response_code(403); exit('Access denied.'); }
        try {
            switch ($action) {
                case 'login':
                    $found = run('SELECT * FROM accounts WHERE email=?',[strtolower(post('email'))])->fetch();
                    if (!$found || !password_verify((string)($_POST['password'] ?? ''),$found['password_hash'])) {
                        throw new DomainException('Incorrect email or password.');
                    }
                    session_regenerate_id(true);
                    $_SESSION['uid'] = $found['id'];
                    $next = $_SESSION['after_login'] ?? 'shop';
                    unset($_SESSION['after_login']);
                    go($next);
                case 'logout':
                    $_SESSION = [];
                    session_regenerate_id(true);
                    go('shop');
                case 'register':
                case 'profile':
                    if ($action === 'profile' && !$user) { go('login'); }
                    $name = post('name'); $email = strtolower(post('email')); $phone = post('phone');
                    $address = post('address'); $postcode = post('postcode'); $city = post('city'); $state = post('state');
                    if (!preg_match("~^[\\p{L} ' .@/\\-]{3,100}$~uD",$name) || !filter_var($email,FILTER_VALIDATE_EMAIL)
                        || strlen($email)>100 || !preg_match('/^(?:01|\+601)\d{8,9}$/D',$phone)
                        || mb_strlen($address)<10 || mb_strlen($address)>200 || !preg_match('/^\d{5}$/D',$postcode)
                        || $city==='' || mb_strlen($city)>100 || !in_array($state,$states,true)) {
                        throw new DomainException('Check your name, email, Malaysian mobile number and delivery address.');
                    }
                    $values = [$name,$email,$phone,$address,$postcode,$city,$state];
                    if ($action === 'register') {
                        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
                        if (strlen($password)<10 || strlen($password)>64 || !preg_match('/[A-Z]/',$password)
                            || !preg_match('/[a-z]/',$password) || !preg_match('/[0-9]/',$password)
                            || !preg_match('/[^A-Za-z0-9\s]/',$password) || $password !== ($_POST['confirm'] ?? null)) {
                            throw new DomainException('Use 10–64 characters with uppercase, lowercase, number and symbol. Confirm the same password.');
                        }
                        run('INSERT INTO accounts(name,email,phone,address,postcode,city,state,password_hash) VALUES (?,?,?,?,?,?,?,?)',
                            [...$values,password_hash($password,PASSWORD_DEFAULT)]);
                        go('login');
                    }
                    run('UPDATE accounts SET name=?,email=?,phone=?,address=?,postcode=?,city=?,state=? WHERE id=?',[...$values,$user['id']]);
                    go('profile');
                case 'cart':
                    $id = (int)post('id');
                    $quantity = filter_var(post('qty'),FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>9999]]);
                    if ($quantity === 0) { unset($_SESSION['cart'][$id]); go('cart'); }
                    $product = run('SELECT stock FROM products WHERE id=? AND is_available=1',[$id])->fetch();
                    if ($quantity === false || !$product || $quantity > $product['stock']) {
                        throw new DomainException('That quantity is unavailable.');
                    }
                    $_SESSION['cart'][$id] = $quantity;
                    go('cart');
                case 'pay':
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
                case 'category':
                    $name = post('name');
                    if (mb_strlen($name)<3 || mb_strlen($name)>100) { throw new DomainException('Enter a category name of 3–100 characters.'); }
                    $id = (int)post('id');
                    if ($id) { run('UPDATE categories SET name=? WHERE id=?',[$name,$id]); }
                    else { run('INSERT INTO categories(name) VALUES (?)',[$name]); }
                    go('admin');
                case 'product':
                    $id=(int)post('id'); $category=(int)post('category_id'); $name=post('name');
                    $description=post('description'); $specifications=post('specifications'); $price=post('price'); $stock=filter_var(post('stock'),FILTER_VALIDATE_INT);
                    if (mb_strlen($name)<3 || mb_strlen($name)>100 || mb_strlen($description)<20 || mb_strlen($description)>1000
                        || mb_strlen($specifications)>500 || !preg_match('/^\d{1,5}(?:\.\d{1,2})?$/D',$price) || (float)$price<=0 || $stock===false || $stock<0 || $stock>9999) {
                        throw new DomainException('Check the name, description, price and stock.');
                    }
                    $db->beginTransaction();
                    $old=$id ? run('SELECT * FROM products WHERE id=? FOR UPDATE',[$id])->fetch() : false;
                    if ($id && !$old) { throw new DomainException('Product not found.'); }
                    $image=$old['image_path'] ?? '';
                    $upload=$_FILES['image'] ?? null;
                    if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
                        if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size']>2097152 || !is_uploaded_file($upload['tmp_name'])) {
                            throw new DomainException('Upload an image up to 2 MB.');
                        }
                        $format = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                        $suffix = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$format] ?? null;
                        if (!$suffix || !getimagesize($upload['tmp_name'])) { throw new DomainException('Use a JPG, PNG or WebP image.'); }
                        $image='images/'.bin2hex(random_bytes(16)).'.'.$suffix;
                        if (!move_uploaded_file($upload['tmp_name'],__DIR__.'/'.$image)) { throw new RuntimeException('Image save failed'); }
                        $newImage=__DIR__.'/'.$image;
                    }
                    $values=[$category,$name,$description,$specifications,$price,$stock,$image,(int)(post('available')==='1')];
                    if ($id) {
                        run('UPDATE products SET category_id=?,name=?,description=?,specifications=?,price=?,stock=?,image_path=?,is_available=? WHERE id=?',[...$values,$id]);
                        if ((float)$old['price'] !== (float)$price) { audit('price',$id,$old['price'],$price); }
                        if ((int)$old['stock'] !== $stock) { audit('stock',$id,$old['stock'],$stock); }
                    } else {
                        run('INSERT INTO products(category_id,name,description,specifications,price,stock,image_path,is_available) VALUES (?,?,?,?,?,?,?,?)',$values);
                    }
                    $db->commit();
                    unset($newImage);
                    go('admin');
                case 'status':
                    $id=(int)post('id'); $next=post('status');
                    $db->beginTransaction();
                    $old=run('SELECT status FROM orders WHERE id=? FOR UPDATE',[$id])->fetchColumn();
                    if (!in_array($next,$transitions[$old] ?? [],true)) { throw new DomainException('That status change is not allowed.'); }
                    if ($next==='cancelled') {
                        foreach (run('SELECT product_id,quantity FROM order_items WHERE order_id=? ORDER BY product_id',[$id])->fetchAll() as $item) {
                            run('UPDATE products SET stock=stock+? WHERE id=?',[$item['quantity'],$item['product_id']]);
                        }
                        run("UPDATE payments SET result='refunded' WHERE order_id=?",[$id]);
                    }
                    run('UPDATE orders SET status=? WHERE id=?',[$next,$id]);
                    audit('status',$id,$old,$next);
                    $db->commit();
                    go('admin');
            }
        } catch (Throwable $failure) {
            if ($db->inTransaction()) { $db->rollBack(); }
            if (isset($newImage)) { unlink($newImage); }
            if ($failure instanceof DomainException) { $error=$failure->getMessage(); }
            elseif ($failure instanceof PDOException && ($failure->errorInfo[1] ?? null) === 1062) { $error='That name or email already exists.'; }
            else { error_log($failure->getMessage()); $error='Could not complete the request. Please try again.'; }
        }
    }
} catch (Throwable $failure) {
    error_log($failure->getMessage());
    http_response_code(500);
    if ($page === 'api') { header('Content-Type: application/json'); exit('{"error":"Could not load products."}'); }
    exit('Could not connect. Check config.local.php and the MySQL service.');
}

function card(array $p): void {
    $image = productImage($p);
    ?>
    <article>
        <?php if (preg_match('~^images/[\w-]+\.(jpg|jpeg|png|webp)$~iD',$image) && is_file(__DIR__.'/'.$image)): ?>
            <button class="image-button" type="button" data-zoom="<?= e($image) ?>" data-alt="<?= e($p['name']) ?>" aria-label="Enlarge image of <?= e($p['name']) ?>"><img src="<?= e($image) ?>" alt="<?= e($p['name']) ?>"></button>
        <?php else: ?>
            <img class="sample-image" src="images/heritage-hero.png" alt="Craft collection illustrative photograph">
        <?php endif ?>
        <small><?= e($p['category']) ?></small>
        <h2><a href="?page=product&amp;id=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></h2>
        <p><?= e($p['description']) ?></p><strong><?= money($p['price']) ?></strong>
        <p><?= (int)$p['stock'] ?> in stock</p>
        <?php if ($p['stock']>0): ?>
            <form method="post" action="?page=cart">
                <?= token() ?><input type="hidden" name="action" value="cart"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="qty" value="1"><button>Add to cart</button>
            </form>
        <?php endif ?>
    </article>
    <?php
}
$categories=run('SELECT * FROM categories ORDER BY name')->fetchAll();
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sarawak Heritage Market</title><link rel="stylesheet" href="style.css"><script src="gallery.js" defer></script></head>
<body>
<header><a class="brand" href="?page=shop" aria-label="Sarawak Heritage Market — Home"><span class="brand-emblem"><img src="images/brand-logo.jpg" alt=""></span><span class="brand-wordmark"><span>Sarawak</span><small>Heritage Market</small></span></a>
<nav><a href="?page=shop">Home</a> <a href="?page=shop#collection">Shop</a> <a href="?page=shop#story">Our Story</a> <a href="?page=cart">Cart (<?= array_sum($_SESSION['cart']) ?>)</a>
<?php if ($user): ?><a href="?page=profile">Profile</a> <a href="?page=orders">Orders</a>
<?php if ($admin): ?><a href="?page=admin">Admin</a><?php endif ?>
<form method="post"><?= token() ?><button name="action" value="logout">Sign out</button></form>
<?php else: ?><a href="?page=login">Sign in</a><?php endif ?></nav></header>
<main>
<?php if ($error): ?><p class="alert" role="alert"><?= e($error) ?></p><?php endif ?>
<?php switch ($page):
case 'shop':
    $catalogue=catalogue(); ?>
    <section class="hero"><div><p class="eyebrow">CRAFTED BY HAND · INSPIRED BY HOME</p><h1>Stories woven<br>into every piece.</h1><p>Discover the beauty of Sarawak through<br>textiles, beadwork, rattan and woodcraft.</p><a class="button" href="#collection">Explore the collection</a></div></section>
    <div class="intro-line"><span>THE HERITAGE COLLECTION</span><span>Thoughtfully made, beautifully kept.</span></div>
    <h2 id="collection">Explore the collection</h2>
    <form id="filters" class="row">
        <label>Search <input name="q" maxlength="100" value="<?= e(is_string($_GET['q'] ?? null) ? $_GET['q'] : '') ?>"></label>
        <label>Category <select name="category"><option value="0">All categories</option>
        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (int)($_GET['category'] ?? 0)===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach ?>
        </select></label>
        <label>Max price (RM) <input name="max" type="number" min="0.01" step="0.01" value="<?= e(is_string($_GET['max'] ?? null) ? $_GET['max'] : '') ?>"></label>
        <label>Sort <select name="sort"><option value="">Featured</option><option value="low" <?= ($_GET['sort']??'')==='low'?'selected':'' ?>>Price low to high</option><option value="high" <?= ($_GET['sort']??'')==='high'?'selected':'' ?>>Price high to low</option></select></label>
        <button>Apply filters</button>
    </form>
    <p id="result" role="status"></p>
    <div id="cards" class="grid" data-csrf="<?= e($_SESSION['csrf']) ?>">
        <?php foreach ($catalogue['items'] as $p) { card($p); } ?>
        <?php if (!$catalogue['items']): ?><p>No matching products.</p><?php endif ?>
    </div>
    <div id="pages" data-page="<?= $catalogue['page'] ?>" data-pages="<?= $catalogue['pages'] ?>"></div>
    <section class="story" id="story"><p class="eyebrow">SENI KRAF, WARISAN SARAWAK</p><h2>Heritage, held close.</h2><p>From woven textures to intricate beadwork, each craft carries a sense of place. Explore pieces inspired by the materials, artistry and enduring traditions of Sarawak.</p></section>
    <script src="catalogue.js" defer></script>
    <?php break;
case 'product':
    $p=run('SELECT p.*,c.name AS category FROM products p JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.is_available=1',[(int)($_GET['id']??0)])->fetch();
    if ($p) {
        // Show the existing primary image only; alternate image files remain available.
        $mainImage=productImage($p);
        $views=[$mainImage];
        ?>
        <a class="back-link" href="?page=shop#collection">Back to collection</a>
        <section class="product-detail">
          <div class="gallery" data-gallery data-images="<?= e(json_encode($views,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)) ?>" data-name="<?= e($p['name']) ?>">
            <div class="gallery-stage">
              <button type="button" class="image-button gallery-image" data-zoom="<?= e($mainImage) ?>" data-alt="<?= e($p['name']) ?>" aria-label="Enlarge image of <?= e($p['name']) ?>"><img src="<?= e($mainImage) ?>" alt="<?= e($p['name']) ?>"></button>
              <?php if(count($views)>1): ?><button type="button" class="gallery-arrow previous" data-gallery-move="-1" aria-label="Previous image"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5 8 12l7 7"/></svg></button><button type="button" class="gallery-arrow next" data-gallery-move="1" aria-label="Next image"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button><?php endif ?>
            </div>
            <?php if(count($views)>1): ?><p class="gallery-counter" aria-live="polite">1 / <?= count($views) ?></p><?php endif ?>
            <p class="image-note">Select the image to enlarge.</p>
          </div>
          <div class="product-copy"><p class="eyebrow"><?= e($p['category']) ?></p><h1><?= e($p['name']) ?></h1><strong class="product-price"><?= money($p['price']) ?></strong><p><?= e($p['description']) ?></p>
            <?php if (!empty($p['specifications'])): ?><h2>Product details</h2><ul class="spec-list"><?php foreach(explode(' · ',$p['specifications']) as $spec): ?><li><?= e($spec) ?></li><?php endforeach ?></ul><?php endif ?>
            <p><?= (int)$p['stock'] ?> in stock</p>
            <?php if($p['stock']>0): ?><form method="post" action="?page=cart"><?= token() ?><input type="hidden" name="action" value="cart"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="qty" value="1"><button>Add to cart</button></form><?php else: ?><p>Currently out of stock.</p><?php endif ?>
          </div>
        </section>
        <?php
    } else { echo '<p>Product unavailable.</p>'; }
    break;
case 'login': ?>
    <section class="auth-page">
        <h1>Sign in</h1>
        <form method="post" class="stack">
            <?= token() ?>
            <?php field('email', 'Email', 'email'); field('password', 'Password', 'password'); ?>
            <button name="action" value="login">Sign in</button>
        </form>
        <p>New here? <a href="?page=register">Create an account</a></p>
    </section>
    <?php break;
case 'register':
case 'profile':
    $profile=$page==='profile' ? $user : []; ?>
    <h1><?= $page==='profile'?'Your profile':'Create an account' ?></h1>
    <form method="post" class="stack" data-account-form><?= token() ?>
        <?php foreach (['name'=>'Full name','email'=>'Email','phone'=>'Malaysian mobile number','address'=>'Delivery address','postcode'=>'Postcode','city'=>'City'] as $key=>$label) {
            field($key,$label,match ($key) {'email'=>'email','phone'=>'tel',default=>'text'},$profile[$key]??'');
        } ?>
        <label>State <select name="state" required><option value="">Select a state</option>
        <?php foreach ($states as $state): ?><option <?= ($profile['state']??'')===$state?'selected':'' ?>><?= e($state) ?></option><?php endforeach ?>
        </select></label>
        <?php if ($page==='register') { field('password','Password (10–64 characters)','password'); field('confirm','Confirm password','password'); } ?>
        <button name="action" value="<?= e($page) ?>">Save</button>
    </form>
    <?php break;
case 'cart':
case 'checkout':
    $total=0; ?>
    <h1><?= $page==='cart'?'Your cart':'Checkout' ?></h1>
    <?php foreach ($_SESSION['cart'] as $id=>$qty):
        $item=run('SELECT name, price FROM products WHERE id=?',[$id])->fetch();
        if (!$item) { continue; }
        $total += (int)str_replace('.','',$item['price'])*$qty; ?>
        <form method="post" action="?page=cart" class="row">
            <?= token() ?><input type="hidden" name="action" value="cart"><input type="hidden" name="id" value="<?= (int)$id ?>">
            <strong><?= e($item['name']) ?></strong> <span><?= money($item['price']) ?> each</span>
            <label>Quantity <input name="qty" type="number" min="0" max="9999" value="<?= (int)$qty ?>"></label>
            <button>Update (0 removes)</button>
        </form>
    <?php endforeach ?>
    <h2>Total <?= money($total/100) ?></h2>
    <?php if ($_SESSION['cart'] && $page==='cart'): ?><a class="button" href="?page=checkout">Checkout</a>
    <?php elseif ($_SESSION['cart']): ?>
        <p>Deliver to <?= e(implode(', ',[$user['address'],$user['postcode'],$user['city'],$user['state']])) ?></p>
        <form method="post" class="row"><?= token() ?><input type="hidden" name="action" value="pay">
            <button name="payment" value="approve">Simulate successful payment</button>
            <button name="payment" value="decline">Simulate failed payment</button>
        </form>
    <?php else: ?><p>Your cart is empty.</p><?php endif ?>
    <?php break;
case 'orders': ?>
    <h1>Your orders</h1>
    <?php foreach (run('SELECT * FROM orders WHERE account_id=? ORDER BY id DESC',[$user['id']])->fetchAll() as $o): ?>
        <p><a href="?page=receipt&amp;id=<?= $o['id'] ?>">Order #<?= $o['id'] ?></a> · <?= e($o['status']) ?> · <?= money($o['total']) ?></p>
    <?php endforeach ?>
    <?php break;
case 'receipt':
    $o=run('SELECT * FROM orders WHERE id=? AND account_id=?',[(int)($_GET['id']??0),$user['id']])->fetch();
    if (!$o) { echo '<p>Order not found.</p>'; break; } ?>
    <h1>Order #<?= $o['id'] ?></h1><p>Status: <?= e($o['status']) ?></p>
    <p>Delivery: <?= e($o['delivery']) ?></p>
    <?php foreach (run('SELECT * FROM order_items WHERE order_id=?',[$o['id']])->fetchAll() as $item): ?>
        <p><?= e($item['name']) ?> × <?= $item['quantity'] ?> · <?= money($item['price']) ?> each</p>
    <?php endforeach ?>
    <h2>Total <?= money($o['total']) ?></h2>
    <?php break;
case 'admin':
    require __DIR__.'/admin.php';
    break;
default:
    http_response_code(404); echo '<p>Page not found.</p>';
endswitch ?>
</main><footer><div><strong>Sarawak Heritage Market</strong><p>Seni Kraf, Warisan Sarawak</p></div><div><span>MADE TO BE TREASURED</span><p>A coursework demonstration celebrating Sarawak craft.</p></div></footer><dialog id="image-viewer" class="image-viewer"><button type="button" class="close-image" aria-label="Close image">×</button><img alt=""><p></p></dialog>
</body></html>
