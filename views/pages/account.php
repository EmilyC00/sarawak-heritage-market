<?php declare(strict_types=1);
// Shared by ?page=register and ?page=profile.
$profile=$page==='profile' ? $user : []; ?>
<section class="auth-page account-page">
    <h1><?= $page==='profile'?'Your profile':'Create an account' ?></h1>
    <form method="post" class="stack" data-account-form><?= token() ?>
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
        <button name="action" value="<?= e($page) ?>">Save</button>
    </form>
</section>
