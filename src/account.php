<?php
    declare(strict_types=1);

    // Actions: register, profile. Included from src/request.php; $action is already set.

  if (in_array($action, ['profile', 'profile_avatar', 'change_password'], true) && !$user) { go('login'); }

    function saveProfileAvatar(array $upload): string {
        if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 2097152 || !is_uploaded_file($upload['tmp_name'])) {
            throw new DomainException('Choose an image up to 2 MB.');
        }
        $format = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
        $suffix = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'][$format] ?? null;
        if (!$suffix || !getimagesize($upload['tmp_name'])) { throw new DomainException('Use a JPG, PNG or WebP image.'); }
        $avatar = 'images/avatar-'.bin2hex(random_bytes(16)).'.'.$suffix;
        if (!move_uploaded_file($upload['tmp_name'], PUBLIC_PATH.'/'.$avatar)) { throw new RuntimeException('Avatar upload failed'); }
        return $avatar;
    }

    if ($action === 'profile_avatar') {
        $upload = $_FILES['avatar'] ?? null;
        if (!$upload) { throw new DomainException('Choose a profile photo.'); }
        $avatar = saveProfileAvatar($upload);
        $newImage = PUBLIC_PATH.'/'.$avatar;
        run('UPDATE accounts SET avatar_path=? WHERE id=?', [$avatar, $user['id']]);
        unset($newImage);
        go('profile');
    }

    if ($action === 'change_password') {
        $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if (!password_verify($current, $user['password_hash'])) {
            throw new DomainException('Current password is incorrect.');
        }

        if (strlen($password) < 10
            || strlen($password) > 64
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[0-9]/', $password)
            || !preg_match('/[^A-Za-z0-9\s]/', $password)
            || $password !== ($_POST['confirm'] ?? null)) {
            throw new DomainException('Use 10–64 characters with uppercase, lowercase, number and symbol. Confirm the same password.');
        }

        if (password_verify($password, $user['password_hash'])) {
            throw new DomainException('New password must be different from your current password.');
        }

        run('UPDATE accounts SET password_hash=? WHERE id=?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        session_regenerate_id(true);
        $_SESSION['profile_notice'] = 'Password updated successfully.';
        go('profile');
    }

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

    $avatar = $user['avatar_path'] ?? '';
    $upload = $_FILES['avatar'] ?? null;
    if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
        $avatar = saveProfileAvatar($upload);
        $newImage = PUBLIC_PATH.'/'.$avatar;
    }
    run('UPDATE accounts SET name=?,email=?,phone=?,address=?,postcode=?,city=?,state=?,avatar_path=? WHERE id=?', [...$values,$avatar,$user['id']]);
    unset($newImage);

    go('profile');
?>
