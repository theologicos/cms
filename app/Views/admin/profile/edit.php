<?php
/**
 * @var array<string, mixed> $user
 * @var array<string, string> $errors
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">System</p>
        <h1>My profile</h1>
        <p class="page-desc">Your account details and password.</p>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="flash flash-error"><span>Please review the highlighted fields below.</span></div>
<?php endif; ?>

<div class="form-layout">
    <div class="form-main">
        <section class="panel form-panel">
            <h2 class="panel-title">Account details</h2>
            <form method="post" action="<?= e(url('admin/profile')) ?>" novalidate>
                <?= csrf_field() ?>
                <div class="field">
                    <label for="name">Name <span class="req">*</span></label>
                    <input type="text" id="name" name="name" value="<?= e(old('name', $user['name'] ?? '')) ?>" required maxlength="120" class="<?= isset($errors['name']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="<?= e(old('email', $user['email'] ?? '')) ?>" required maxlength="190" class="<?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label>Role</label>
                    <p class="static-value"><span class="badge badge-type"><?= e(ucfirst((string) ($user['role'] ?? 'editor'))) ?></span> <span class="field-hint">Role changes are managed under Users.</span></p>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save profile</button>
                </div>
            </form>
        </section>
    </div>

    <aside class="form-side">
        <section class="panel form-panel">
            <h2 class="panel-title">Change password</h2>
            <form method="post" action="<?= e(url('admin/profile/password')) ?>" novalidate>
                <?= csrf_field() ?>
                <div class="field">
                    <label for="current_password">Current password <span class="req">*</span></label>
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" required class="<?= isset($errors['current_password']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['current_password'])): ?><p class="field-error"><?= e($errors['current_password']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="new_password">New password <span class="req">*</span></label>
                    <input type="password" id="new_password" name="password" autocomplete="new-password" required class="<?= isset($errors['password']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['password'])): ?><p class="field-error"><?= e($errors['password']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="confirm_password">Confirm new password <span class="req">*</span></label>
                    <input type="password" id="confirm_password" name="password_confirmation" autocomplete="new-password" required class="<?= isset($errors['password_confirmation']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['password_confirmation'])): ?><p class="field-error"><?= e($errors['password_confirmation']) ?></p><?php endif; ?>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-block">Change password</button>
                </div>
            </form>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Session</h2>
            <p class="field-hint">Signed in as <strong><?= e((string) $user['email']) ?></strong>. Sessions expire after inactivity; signing out regenerates your session and CSRF token.</p>
        </section>
    </aside>
</div>
