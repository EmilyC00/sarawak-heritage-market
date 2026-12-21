<?php declare(strict_types=1);
$profile = $page==='profile' ? $user : [];
$editing = $page==='profile' && (($_GET['edit'] ?? '')==='1' || ($_SERVER['REQUEST_METHOD']==='POST' && $error && post('action')==='profile'));
$avatar = (string)($user['avatar_path'] ?? '');
$hasAvatar = preg_match('~^images/avatar-[a-f0-9]{32}\.(jpg|png|webp)$~D', $avatar) && is_file(PUBLIC_PATH.'/'.$avatar);
?>
<section class="<?= $page==='profile' ? 'profile-page' : 'auth-page account-page' ?>">
    <?php if ($page==='profile'): ?>
    <?php if (!empty($_SESSION['profile_notice'])): ?>
        <p class="cart-notice" role="status"><?= e($_SESSION['profile_notice']) ?></p>
        <?php unset($_SESSION['profile_notice']); ?>
    <?php endif ?>
    <div class="profile-intro">
        <form method="post" action="?page=profile" enctype="multipart/form-data" class="avatar-form"><?= token() ?><input type="hidden" name="action" value="profile_avatar">
            <label class="profile-avatar" title="Change profile photo"><?php if ($hasAvatar): ?><img src="<?= e($avatar) ?>" alt=""><?php else: ?><span aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span><?php endif ?><span class="avatar-camera"><?= marketIcon('camera') ?></span><span class="visually-hidden">Choose profile photo</span><input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" data-avatar-input required></label>
            <noscript><button type="submit" class="avatar-save">Save photo</button></noscript>
        </form>
        <div><p class="eyebrow"><?= $admin ? 'ADMINISTRATOR ACCOUNT' : 'MEMBER ACCOUNT' ?></p><h1><?= e($user['name']) ?></h1><p><?= e($user['email']) ?></p></div>
    </div>
    <div class="profile-card">
        <?php if (!$editing): ?>
        <div class="profile-card-heading"><div><h2>Personal details</h2><p>Your account and delivery information.</p></div><a class="button" href="?page=profile&amp;edit=1"><?= marketIcon('edit') ?> Edit profile</a></div>
        <dl class="profile-details"><div><dt><?= marketIcon('user') ?> Full name</dt><dd><?= e($user['name']) ?></dd></div><div><dt><?= marketIcon('mail') ?> Email</dt><dd><?= e($user['email']) ?></dd></div><div><dt><?= marketIcon('phone') ?> Mobile number</dt><dd><?= e($user['phone']) ?></dd></div><div><dt><?= marketIcon('location') ?> Delivery address</dt><dd><?= e($user['address']) ?><br><?= e($user['postcode']) ?> <?= e($user['city']) ?>, <?= e($user['state']) ?></dd></div></dl>
        <?php else: ?><h2>Edit personal details</h2><p>Update your contact and delivery information.</p><?php endif ?>
    <?php else: ?><h1>Create an account</h1><?php endif ?>
    <?php if ($page==='register' || $editing): ?>
    <form method="post" class="stack" data-account-form enctype="multipart/form-data"><?= token() ?>
        <?php if ($page==='profile'): ?><label>Profile photo <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" data-avatar-input><small>JPG, PNG or WebP, up to 2 MB.</small></label><?php endif ?>
        <?php foreach (['name'=>'Full name','email'=>'Email','phone'=>'Malaysian mobile number','address'=>'Delivery address','postcode'=>'Postcode','city'=>'City'] as $key=>$label) {
            field($key,$label,match ($key) {'email'=>'email','phone'=>'tel',default=>'text'},$profile[$key]??'');
        } ?>
        <label>State <select name="state" required><option value="">Select a state</option>
        <?php foreach ($states as $state): ?><option <?= ($profile['state']??'')===$state?'selected':'' ?>><?= e($state) ?></option><?php endforeach ?>
        </select></label>
        <?php if ($page==='register') { ?>
            <?php field('password','Password','password'); ?>
            <small class="password-hint" id="password-rules">10–64 characters · uppercase, lowercase, number &amp; symbol</small>
            <?php field('confirm','Confirm password','password'); ?>
        <?php } ?>
        <button name="action" value="<?= e($page) ?>"><?= $page==='profile' ? 'Save changes' : 'Save' ?></button>
        <?php if ($page==='profile'): ?><a href="?page=profile">Cancel</a><?php endif ?>
    </form>
    <?php endif ?>
    <?php if ($page==='profile'): ?></div><?php endif ?>
    <?php if ($page==='profile' && !$editing): ?>
    <details class="profile-card" <?= ($error && post('action')==='change_password') ? 'open' : '' ?>>
        <summary style="cursor:pointer; font-weight:600;">Change password</summary>
        <form method="post" class="stack" data-account-form style="margin-top:1rem;">
            <?= token() ?>
            <?php field('current_password', 'Current password', 'password'); ?>
            <?php field('password', 'New password', 'password'); ?>
            <small class="password-hint" id="password-rules" aria-live="polite">10–64 characters · uppercase, lowercase, number &amp; symbol</small>
            <?php field('confirm', 'Confirm new password', 'password'); ?>
            <button name="action" value="change_password">Update password</button>
        </form>
    </details>
    <?php endif ?>
</section>
<script>
document.querySelectorAll('[data-avatar-input]').forEach(avatarInput => {
    avatarInput.addEventListener('change', () => {
        const file = avatarInput.files[0];
        const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
        avatarInput.setCustomValidity(file && (file.size > 2 * 1024 * 1024 || !validTypes.includes(file.type)) ? 'Choose a JPG, PNG or WebP image up to 2 MB.' : '');
        if (avatarInput.reportValidity() && file && avatarInput.closest('.avatar-form')) {
            avatarInput.closest('form').requestSubmit();
        }
    });
});
</script>