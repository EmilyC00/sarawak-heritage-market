<?php
declare(strict_types=1);
// Run once from CLI: php database/apply-product-details.php <new-backup-file.json>
// This changes descriptions and specifications only; existing prices, stock and orders remain untouched.
if (PHP_SAPI !== 'cli' || empty($argv[1])) { fwrite(STDERR,"Provide a new backup JSON path.\n"); exit(1); }
$config=require dirname(__DIR__).'/config.local.php';
$db=new PDO($config['dsn'],$config['user'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$details=require __DIR__.'/image-based-details.php';
$specifications=require __DIR__.'/product-specifications.php';
$column=$db->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='products' AND column_name='specifications'")->fetchColumn();
$fetch=$db->prepare('SELECT id,name,description'.($column?',specifications':'').' FROM products WHERE name=?');
$before=[];
foreach($details as $name=>$data){$fetch->execute([$name]);$rows=$fetch->fetchAll();if(count($rows)!==1)throw new RuntimeException('Expected exactly one product named '.$name);$before[]=$rows[0];}
$file=fopen($argv[1],'x');if(!$file)throw new RuntimeException('Could not create backup');fwrite($file,json_encode($before,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));fclose($file);
if(!$column)$db->exec("ALTER TABLE products ADD specifications VARCHAR(500) NOT NULL DEFAULT '' AFTER description");
$db->beginTransaction();try{$update=$db->prepare('UPDATE products SET description=?,specifications=? WHERE id=?');foreach($before as $row){$data=$details[$row['name']];$update->execute([$data[0],$specifications[$row['name']]??$data[1],$row['id']]);}$db->commit();}catch(Throwable $e){$db->rollBack();throw $e;}
echo 'Updated '.count($before).' descriptions and specifications; backup created.'.PHP_EOL;
