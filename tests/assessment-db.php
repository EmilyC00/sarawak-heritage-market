<?php
declare(strict_types=1);
$config = require __DIR__.'/qa-refactor-20261215/config.local.php';
if (!str_contains($config['dsn'], 'dbname=shm_qa_refactor_20261215')) throw new RuntimeException('Refusing non-test database');
$db = new PDO($config['dsn'], $config['user'], $config['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$sql=base64_decode($argv[2],true);
$args=json_decode(base64_decode($argv[3]??'W10=',true),true,512,JSON_THROW_ON_ERROR);
$s=$db->prepare($sql); $s->execute($args);
echo json_encode(['rows'=>$s->columnCount()?$s->fetchAll():[],'affected'=>$s->rowCount(),'id'=>$db->lastInsertId()],JSON_THROW_ON_ERROR);
