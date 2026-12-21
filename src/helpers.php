<?php
declare(strict_types=1);

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function marketIcon(string $name): string {
    $paths = [
        'arrow' => 'M4 12h15m-6-6 6 6-6 6',
        'bag' => 'M4 8h16l1 13H3L4 8Zm4 1V7a4 4 0 0 1 8 0v2',
        'user' => 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21a8 8 0 0 1 16 0',
        'edit' => 'M4 20h4l11-11-4-4L4 16v4Zm9-13 4 4',
        'camera' => 'M3 7h4l2-3h6l2 3h4v13H3V7Zm9 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z',
        'logout' => 'M10 4H4v16h6M14 8l4 4-4 4m4-4H8',
        'mail' => 'M3 5h18v14H3V5Zm0 1 9 7 9-7',
        'phone' => 'M6 3 4 5c0 7 8 15 15 15l2-2-4-4-3 2c-2-1-5-4-6-6l2-3-4-4Z',
        'location' => 'M12 21s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Zm0-15a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z',
        'gift' => 'M3 9h18v4H3zM5 13v8h14v-8M12 9v12m0-12C4 10 5 2 8 4c2 0 4 5 4 5Zm0 0s2-5 4-5c4-1 4 6-4 5Z',
    ];
    return '<svg class="market-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="'.$paths[$name].'"/></svg>';
}


function run(string $sql, array $args = []): PDOStatement {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}


function go(string $page): never {
    header('Location: index.php?page='.$page, true, 303); exit;
}


function money(mixed $value): string {
    return 'RM '.number_format((float)$value, 2);
}


function token(): string {
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}


function productImage(array $product): string {
    $image = (string)($product['image_path'] ?? '');

    if (preg_match('~^images/[\w-]+\.(jpg|jpeg|png|webp)$~iD',$image)
        && is_file(PUBLIC_PATH.'/'.$image))
        return $image;

    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i','-',(string)$product['name']),'-'));
    $flat = 'images/product-'.$slug.'-flat.png';

    if (is_file(PUBLIC_PATH.'/'.$flat)) return $flat;

    $generated = 'images/product-'.$slug.'.png';

    return is_file(PUBLIC_PATH.'/'.$generated) ? $generated : 'images/heritage-hero.png';
}


function field(string $key, string $label, string $type='text', mixed $value=''): void {
    $rules = match ($key) {
        'name' => 'minlength="3" maxlength="100"',
        'email', 'city' => 'maxlength="100"',
        'phone' => 'pattern="(?:01|[+]601)[0-9]{8,9}"',
        'address' => 'minlength="10" maxlength="200"',
        'postcode' => 'pattern="[0-9]{5}" inputmode="numeric" maxlength="5"',
        'password' => 'minlength="10" maxlength="64" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9\\s]).{10,64}" title="Use upper and lower case, a number and a symbol"',
        'confirm' => 'minlength="10" maxlength="64"',
        default => '',
    };
  
    $input = '<input required name="'.e($key).'" type="'.e($type).'" value="'.e($value).'" '.$rules.'>';
    if ($type === 'password') {
        echo '<label>'.e($label).'<span class="password-input">'.$input.'<button type="button" class="password-toggle" data-password-toggle aria-label="Show password" aria-pressed="false"><svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.4 0 10 6 10 6a16 16 0 0 1-3 3.5M6.2 6.2C3.5 8 2 12 2 12s3.6 6 10 6c1.4 0 2.7-.3 3.8-.8M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg><svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.7"/></svg></button></span></label>';
        return;
    }
    echo '<label>'.e($label).$input.'</label>';
}


function post(string $key): string {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}


function audit(string $action, int $subject, mixed $before, mixed $after): void {

    run('INSERT INTO audits(admin_id,action,subject,before_value,after_value)
        VALUES (?,?,?,?,?)',
        [$_SESSION['uid'],
        $action,
        $subject,
        json_encode($before,JSON_THROW_ON_ERROR),
        json_encode($after,JSON_THROW_ON_ERROR)]);
}
