<?php
declare(strict_types=1);

// Admin action: product (create / edit, with image upload). Admin check happens in src/request.php.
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
    if (!move_uploaded_file($upload['tmp_name'],PUBLIC_PATH.'/'.$image)) { throw new RuntimeException('Image save failed'); }
    $newImage=PUBLIC_PATH.'/'.$image;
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
go('admin&section=products');
