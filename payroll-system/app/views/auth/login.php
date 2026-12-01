<section class="card narrow">
    <h1>Sign in</h1>
    <?php if (!empty($errors['_form'])): ?><div class="alert error"><?= e($errors['_form']) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('auth/login')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="login">Username or email</label>
            <input id="login" name="login" type="text" required maxlength="120" autocomplete="username" value="<?= e($old['login'] ?? '') ?>">
            <?= field_error($errors, 'login') ?>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            <?= field_error($errors, 'password') ?>
        </div>
        <button class="btn primary block" type="submit">Sign in</button>
    </form>
    <p class="muted">No account? <a href="<?= e(url('auth/register')) ?>">Register</a></p>
</section>
