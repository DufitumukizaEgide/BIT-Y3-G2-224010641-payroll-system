<section class="card narrow">
    <h1>Create account</h1>
    <?php if (!empty($errors['_form'])): ?><div class="alert error"><?= e($errors['_form']) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('auth/register')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" required minlength="3" maxlength="50"
                   pattern="[A-Za-z0-9_.\-]{3,50}" data-pattern-message="Use 3-50 letters, digits, dot, underscore or hyphen."
                   autocomplete="username" value="<?= e($old['username'] ?? '') ?>">
            <?= field_error($errors, 'username') ?>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required maxlength="120" autocomplete="email" value="<?= e($old['email'] ?? '') ?>">
            <?= field_error($errors, 'email') ?>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required minlength="8" maxlength="72"
                   pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" data-pattern-message="At least 8 characters with a letter and a digit."
                   autocomplete="new-password">
            <?= field_error($errors, 'password') ?>
        </div>
        <div class="field">
            <label for="password_confirm">Confirm password</label>
            <input id="password_confirm" name="password_confirm" type="password" required autocomplete="new-password">
            <?= field_error($errors, 'password_confirm') ?>
        </div>
        <button class="btn primary block" type="submit">Register</button>
    </form>
    <p class="muted">Already registered? <a href="<?= e(url('auth/login')) ?>">Sign in</a></p>
</section>
