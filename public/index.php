<?php

declare(strict_types=1);

// Front controller. Logic lives in src/, HTML lives in views/.
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);
define('SRC_PATH', ROOT_PATH.'/src');
define('VIEW_PATH', ROOT_PATH.'/views');

require SRC_PATH.'/bootstrap.php';   // session, CSRF token, helpers, constants
require SRC_PATH.'/request.php';     // database, login guards, JSON API, POST actions

require VIEW_PATH.'/partials/product-card.php';
$categories = run('SELECT * FROM categories ORDER BY name')->fetchAll();

// page name => file in views/pages/
$routes = [
    'home' => 'home',
    'story' => 'story',
    'shop'     => 'shop',
    'product'  => 'product',
    'login'    => 'login',
    'register' => 'account',
    'profile'  => 'account',
    'cart'     => 'cart',
    'checkout' => 'cart',
    'orders'   => 'orders',
    'receipt'  => 'receipt',
    'admin'    => 'admin',
];

$view = $routes[$page] ?? null;
if ($view === null) { http_response_code(404); }

require VIEW_PATH.'/layout/header.php';

if ($view !== null) {
    require VIEW_PATH.'/pages/'.$view.'.php';
}

else { echo '<p>Page not found.</p>'; }

require VIEW_PATH.'/layout/footer.php';
