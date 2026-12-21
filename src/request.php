<?php
declare(strict_types=1);

// Handles everything that happens before any HTML: database, login guards, JSON API, POST actions.
$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'home';
$error = '';

// POST action name => file in src/actions/
$actionFiles = [
    'login'    => 'auth',
    'logout'   => 'auth',
    'register' => 'account',
    'profile'  => 'account',
    'profile_avatar' => 'account',
    'change_password' => 'account',
    'cart'     => 'cart',
    'pay'      => 'checkout',
    'category' => 'admin_category',
    'product'  => 'admin_product',
    'status'   => 'admin_order',
];

try {
    require SRC_PATH.'/database.php';
    $user = isset($_SESSION['uid']) ? run('SELECT * FROM accounts WHERE id=?',[$_SESSION['uid']])->fetch() : false;
    $admin = $user && $user['role'] === 'admin';
    if ($admin && in_array($page,['shop','cart','checkout','orders','receipt'],true) && $_SERVER['REQUEST_METHOD'] === 'GET') { go('admin'); }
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
        if ($admin && in_array($action,['cart','pay'],true)) { http_response_code(403); exit('Access denied.'); }
        if (in_array($action,['category','product','status'],true) && !$admin) { http_response_code(403); exit('Access denied.'); }
        try {
            if (isset($actionFiles[$action])) {
                require SRC_PATH.'/actions/'.$actionFiles[$action].'.php';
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
