<?php
declare(strict_types=1);

// Actions: login, logout. Included from src/request.php; $action is already set.
if ($action === 'login') {
    $lockUntil = (int)($_SESSION['login_lock_until'] ?? 0);
    if ($lockUntil > time()) {
        go('login'); 
    }

    $found = run('SELECT * FROM accounts WHERE email=?', [strtolower(post('email'))])->fetch();
    if (!$found || !password_verify((string)($_POST['password'] ?? ''), $found['password_hash'])) {
        $_SESSION['login_attempts'] = (int)($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] >= 3) {
            $_SESSION['login_lock_until'] = time() + 60;
            $_SESSION['login_attempts'] = 0;
            go('login'); 
        }
        throw new DomainException('Incorrect email or password.');
    }

    unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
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