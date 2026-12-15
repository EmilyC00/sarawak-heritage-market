<?php
declare(strict_types=1);

// Loads config.local.php (and optional mail.local.php) from the project root, then opens PDO.
// Included from src/request.php inside its try block, so any exception becomes the 500 page.
$path = ROOT_PATH.'/config.local.php';
if (!is_file($path)) { throw new RuntimeException('Missing local configuration'); }
$config = require $path;
$mailConfig = ROOT_PATH.'/mail.local.php';
if (is_file($mailConfig)) { $config['mail'] = require $mailConfig; }
$db = new PDO($config['dsn'],$config['user'],$config['password'],[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false,
]);
