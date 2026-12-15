<?php
declare(strict_types=1);


require_once ROOT_PATH.'/mail.php';


ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');


session_name('SarawakHeritage');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();


$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$_SESSION['cart'] ??= [];


require SRC_PATH.'/helpers.php';
require SRC_PATH.'/queries/catalogue.php';


$states = ['Johor','Kedah','Kelantan','Melaka','Negeri Sembilan',
            'Pahang','Penang','Perak','Perlis','Sabah','Sarawak',
            'Selangor','Terengganu','Kuala Lumpur','Labuan','Putrajaya'];

$transitions = ['confirmed'=>['processing','cancelled'],'processing'=>['completed','cancelled']];
