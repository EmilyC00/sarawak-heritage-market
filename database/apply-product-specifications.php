<?php
declare(strict_types=1);
// Apply mock-store specifications only to unchanged placeholder fields; back up before changes.
if (PHP_SAPI !== 'cli' || empty($argv[1])) { fwrite(STDERR,"Provide a new backup JSON path.\n"); exit(1); }
$config=require dirname(__DIR__).'/config.local.php';
$db=new PDO($config['dsn'],$config['user'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$specs=require __DIR__.'/product-specifications.php';
$find=$db->prepare('SELECT id,name,specifications FROM products WHERE name=?');$before=[];
foreach($specs as $name=>$spec){$find->execute([$name]);$rows=$find->fetchAll();if(count($rows)!==1)throw new RuntimeException('Expected exactly one product named '.$name);$before[]=$rows[0];}
$file=fopen($argv[1],'x');if(!$file)throw new RuntimeException('Could not create backup');fwrite($file,json_encode($before,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));fclose($file);
$placeholder='Materials, dimensions and care: to be confirmed. Product images are AI-generated illustrations.';
$db->beginTransaction();try{$stmt=$db->prepare('UPDATE products SET specifications=? WHERE id=? AND specifications=?');$changed=0;foreach($before as $row){$stmt->execute([$specs[$row['name']],$row['id'],$placeholder]);$changed+=$stmt->rowCount();}$db->commit();}catch(Throwable $e){$db->rollBack();throw $e;}
echo "Updated $changed placeholder specifications; preserved custom entries.\n";
