<?php
/**
 * @var array<string, mixed>|null $user
 * @var array<string, string> $errors
 * @var array<string, mixed>|null $adminUser
 */
$isEdit = $user !== null;
$action = $isEdit ? url('admin/users/' . (int) $user['id']) : url('admin/users');
$isSelf = $isEdit && (int) $user['id'] === (int) ($adminUser['id'] ?? 0);
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit user' : 'New user' ?></p>
        <h1><?= $isEdit ? e((string) $user['name']) : 'Create user' ?></h1>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/users')) ?>">← All users</a>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="flash flash-error"><span>Please review the highlighted fields below.</span></div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="form-layout" novalidate>
    <?= csrf_field() ?>
    <div class="form-main">
        <section class="panel form-panel">
            <div class="field-row">
                <div class="field">
                    <label for="name">Name <span class="req">*</span></label>
                    <input type="text" id="name" name="name" value="<?= e(old('name', $user['name'] ?? '')) ?>" required maxlength="120" class="<?= isset($errors['name']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="<?= e(old('email', $user['email'] ?? '')) ?>" required maxlength="190" autocomplete="off" class="<?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
                </div>
            </div>
            <div class="field">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="editor"<?= selected('editor', old('role', $user['role'] ?? 'editor')) ?>>Editor</option>
                    <option value="admin"<?= selected('admin', old('role', $user['role'] ?? 'editor')) ?>>Administrator</option>
                </select>
                <p class="field-hint">Administrators can manage users. Editors can manage content and settings.</p>
            </div>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title"><?= $isEdit ? 'Change password' : 'Password' ?></h2>
            <div class="field-row">
                <div class="field">
                    <label for="password"><?= $isEdit ? 'New password' : 'Password' ?><?= $isEdit ? '' : ' <span class="req">*</span>' ?></label>
                    <input type="password" id="password" name="password" autocomplete="new-password" class="<?= isset($errors['password']) ? 'has-error' : '' ?>" placeholder="<?= $isEdit ? 'Leave empty to keep current' : 'At least 8 characters' ?>">
                    <?php if (isset($errors['password'])): ?><p class="field-error"><?= e($errors['password']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="<?= isset($errors['password_confirmation']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['password_confirmation'])): ?><p class="field-error"><?= e($errors['password_confirmation']) ?></p><?php endif; ?>
                </div>
            </div>
            <p class="field-hint">Passwords are hashed with PHP’s <code>password_hash()</code> and never stored in plain text.</p>
        </section>
    </div>

    <aside class="form-side">
        <div class="form-actions form-actions-sticky">
            <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Save changes' : 'Create user' ?></button>
            <a class="btn btn-block" href="<?= e(url('admin/users')) ?>">Cancel</a>
        </div>
    </aside>
</form>

<?php if ($isEdit && !$isSelf): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete user</h2>
            <p class="field-hint">The account loses access immediately. The final administrator cannot be deleted.</p>
        </div>
        <form method="post" action="<?= e(url('admin/users/' . (int) $user['id'] . '/delete')) ?>" data-confirm="Delete the user “<?= e((string) $user['name']) ?>” (<?= e((string) $user['email']) ?>)?">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete user</button>
        </form>
    </section>
<?php endif; ?>
