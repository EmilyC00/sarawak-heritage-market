<?php
declare(strict_types=1);

// Actions: login, logout. Included from src/request.php; $action is already set.
if ($action === 'login') {
    $found = run('SELECT * FROM accounts WHERE email=?',[strtolower(post('email'))])->fetch();
    if (!$found || !password_verify((string)($_POST['password'] ?? ''),$found['password_hash'])) {
        throw new DomainException('Incorrect email or password.');
    }
    session_regenerate_id(true);
    $_SESSION['uid'] = $found['id'];
    $next = $found['role'] === 'admin' ? 'admin' : ($_SESSION['after_login'] ?? 'shop');
    unset($_SESSION['after_login']);
    go($next);
}

// logout
$_SESSION = [];
session_regenerate_id(true);
go('home');
