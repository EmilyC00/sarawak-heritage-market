<?php
    declare(strict_types=1);

    // Actions: register, profile. Included from src/request.php; $action is already set.

    if ($action === 'profile' && !$user) { go('login'); }

    $name = post('name');
    $email = strtolower(post('email'));
    $phone = post('phone');
    $address = post('address');
    $postcode = post('postcode');
    $city = post('city');
    $state = post('state');


    if (!preg_match("~^[\\p{L} ' .@/\\-]{3,100}$~uD",$name)
        || !filter_var($email,FILTER_VALIDATE_EMAIL)
        || strlen($email)>100
        || !preg_match('/^(?:01|\+601)\d{8,9}$/D',$phone)
        || mb_strlen($address)<10 || mb_strlen($address)>200
        || !preg_match('/^\d{5}$/D',$postcode)
        || $city===''
        || mb_strlen($city)>100
        || !in_array($state,$states,true)) {
        throw new DomainException('Check your name, email, Malaysian mobile number and delivery address.');
    }

    $values = [$name,$email,$phone,$address,$postcode,$city,$state];

    if ($action === 'register') {

        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if (strlen($password)<10
            || strlen($password)>64
            || !preg_match('/[A-Z]/',$password)
            || !preg_match('/[a-z]/',$password)
            || !preg_match('/[0-9]/',$password)
            || !preg_match('/[^A-Za-z0-9\s]/',$password) || $password !== ($_POST['confirm'] ?? null)) {
            throw new DomainException('Use 10–64 characters with uppercase, lowercase, number and symbol. Confirm the same password.');
        }

        run('INSERT INTO accounts(name,email,phone,address,postcode,city,state,password_hash)
            VALUES (?,?,?,?,?,?,?,?)',
            [...$values,password_hash($password,PASSWORD_DEFAULT)]);

        go('login');
    }

    run('UPDATE accounts SET name=?,email=?,phone=?,address=?,postcode=?,city=?,state=?
        WHERE id=?',[...$values,$user['id']]);

    go('profile');
?>
