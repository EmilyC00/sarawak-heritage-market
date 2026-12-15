<?php
declare(strict_types=1);

function catalogue(): array {


    $q = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']),0,100) : '';
    $category = (int)($_GET['category'] ?? 0);
    $max = filter_var($_GET['max'] ?? null,FILTER_VALIDATE_FLOAT);
    $order = match ($_GET['sort'] ?? '') {'low'=>'p.price ASC, p.id','high'=>'p.price DESC, p.id',default=>'p.id'};
    $where = ' WHERE p.is_available=1';
    $args = [];


    if ($q !== '') {
        $where .= ' AND (LOCATE(?,p.name)>0 OR LOCATE(?,p.description)>0)';
        $args = [$q,$q];
    }

    if ($category > 0) { $where .= ' AND p.category_id=?';
    $args[] = $category;
    }

    $range = is_string($_GET['range'] ?? null) ? $_GET['range'] : '';
    $ranges = ['0-50'=>[0,50], '50-100'=>[50,100], '100-200'=>[100,200], '200-plus'=>[200,null]];
    if (isset($ranges[$range])) {
        [$lower,$upper] = $ranges[$range];
        $where .= ' AND p.price>?';
        $args[] = $lower;
        if ($upper !== null) { $where .= ' AND p.price<=?'; $args[] = $upper; }
    }

    if ($max !== false && $max !== null && $max > 0) {
        $where .= ' AND p.price<=?';
        $args[] = $max;
    }


    $from = ' FROM products p JOIN categories c ON c.id=p.category_id'.$where;
    $pages = max(1,(int)ceil((int)run('SELECT COUNT(*)'.$from,$args)->fetchColumn()/8));
    $page = min($pages,max(1,(int)($_GET['n'] ?? 1)));
    $offset = ($page-1)*8;
    $items=run('SELECT p.*, c.name AS category'.$from." ORDER BY $order LIMIT 8 OFFSET $offset",$args)->fetchAll();


    foreach ($items as &$item) {
        $item['image_path']=productImage($item);
        $item['scene_image']=sceneImage($item['image_path']);
    }


    return ['items'=>$items,'page'=>$page,'pages'=>$pages];
}
