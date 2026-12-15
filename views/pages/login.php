<?php declare(strict_types=1); ?>
    <section class="auth-page">
        <h1>Sign in</h1>
        <form method="post" class="stack">
            <?= token() ?>
            <?php field('email', 'Email', 'email'); field('password', 'Password', 'password'); ?>
            <button name="action" value="login">Sign in</button>
        </form>
        <p>New here? <a href="?page=register">Create an account</a></p>
    </section>
