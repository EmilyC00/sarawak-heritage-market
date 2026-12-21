<?php
declare(strict_types=1);
$lockRemaining = max(0, (int)($_SESSION['login_lock_until'] ?? 0) - time());
?>
<section class="auth-page">
    <h1>Sign in</h1>
    <?php if ($lockRemaining > 0): ?>
        <p class="alert" role="alert" id="login-lock-alert" data-seconds="<?= $lockRemaining ?>">
            Too many failed attempts. Please wait <strong id="lock-countdown"><?= $lockRemaining ?></strong> seconds before trying again.
        </p>
    <?php endif ?>
    <form method="post" class="stack" id="login-form">
        <?= token() ?>
        <?php field('email', 'Email', 'email'); field('password', 'Password', 'password'); ?>
        <button name="action" value="login" id="login-submit" <?= $lockRemaining > 0 ? 'disabled' : '' ?>>Sign in</button>
    </form>
    <p>New here? <a href="?page=register">Create an account</a></p>
</section>

<?php if ($lockRemaining > 0): ?>
<script>
(() => {
    const alertBox = document.getElementById('login-lock-alert');
    const countdown = document.getElementById('lock-countdown');
    const submitBtn = document.getElementById('login-submit');
    let seconds = Number(alertBox?.dataset.seconds || 0);

    if (!alertBox || !countdown || seconds <= 0) return;

    const timer = setInterval(() => {
        seconds -= 1;
        if (seconds <= 0) {
            clearInterval(timer);
            alertBox.remove();
            if (submitBtn) submitBtn.disabled = false;
            return;
        }
        countdown.textContent = String(seconds);
    }, 1000);
})();
</script>
<?php endif ?>