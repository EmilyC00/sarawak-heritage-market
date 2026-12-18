<?php
declare(strict_types=1);

// Admin action: category (create / rename). Admin check happens in src/request.php.
    $name = post('name');

    if (mb_strlen($name)<3 || mb_strlen($name)>100) {
        throw new DomainException('Enter a category name of 3–100 characters.');
    }


    $id = (int)post('id');
    if ($id) {
        run('UPDATE categories SET name=? WHERE id=?',[$name,$id]);
    }

    else { run('INSERT INTO categories(name)
        VALUES (?)',[$name]);
    }


    go('admin&section=categories');
?>