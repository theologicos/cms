<?php
/**
 * @var array<string, string> $errors
 */
?>
<div class="auth-head">
    <p class="eyebrow">Admin <span class="eyebrow-sep">/</span> sign in</p>
    <h1>Sign in</h1>
    <p class="auth-sub">Use your administrator or editor account to manage the portfolio.</p>
</div>

<form method="post" action="<?= e(url('admin/login')) ?>" class="auth-form" novalidate>
    <?= csrf_field() ?>
    <div class="field">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" autocomplete="username" required autofocus class="<?= isset($errors['email']) ? 'has-error' : '' ?>">
        <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required class="<?= isset($errors['password']) ? 'has-error' : '' ?>">
        <?php if (isset($errors['password'])): ?><p class="field-error"><?= e($errors['password']) ?></p><?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Sign in</button>
</form>

<div class="auth-help">
    <p>Forgot your password? Reset it from the server with:</p>
    <code>php database/reset-password.php you@example.com</code>
</div>
