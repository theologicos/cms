<?php
/**
 * @var array<string, mixed>|null $link
 * @var array<string, string> $errors
 */
$isEdit = $link !== null;
$action = $isEdit ? url('admin/social-links/' . (int) $link['id']) : url('admin/social-links');
$activeValue = (string) old('is_active', (string) ($link['is_active'] ?? '1'));
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit social link' : 'New social link' ?></p>
        <h1><?= $isEdit ? e((string) $link['label']) : 'Add social link' ?></h1>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/social-links')) ?>">← All links</a>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="flash flash-error"><span>Please review the highlighted fields below.</span></div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="form-layout" novalidate>
    <?= csrf_field() ?>
    <div class="form-main">
        <section class="panel form-panel">
            <div class="field">
                <label for="label">Label <span class="req">*</span></label>
                <input type="text" id="label" name="label" value="<?= e(old('label', $link['label'] ?? '')) ?>" required maxlength="100" placeholder="GitHub" class="<?= isset($errors['label']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['label'])): ?><p class="field-error"><?= e($errors['label']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="url">URL <span class="req">*</span></label>
                <input type="text" id="url" name="url" value="<?= e(old('url', $link['url'] ?? '')) ?>" required maxlength="500" placeholder="https://github.com/username" class="<?= isset($errors['url']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['url'])): ?><p class="field-error"><?= e($errors['url']) ?></p><?php endif; ?>
                <p class="field-hint">Use an <code>https://</code> URL or a <code>mailto:</code> address.</p>
            </div>
            <div class="field">
                <label for="icon">Icon keyword</label>
                <input type="text" id="icon" name="icon" value="<?= e(old('icon', $link['icon'] ?? '')) ?>" maxlength="50" list="icon-options" placeholder="github">
                <datalist id="icon-options">
                    <option value="github"></option>
                    <option value="linkedin"></option>
                    <option value="globe"></option>
                    <option value="mail"></option>
                    <option value="file"></option>
                </datalist>
                <p class="field-hint">Optional metadata for future icon rendering; labels are always displayed.</p>
            </div>
        </section>
    </div>

    <aside class="form-side">
        <section class="panel form-panel">
            <h2 class="panel-title">Display</h2>
            <div class="field">
                <label for="sort_order">Sort order</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= e(old('sort_order', $link['sort_order'] ?? '0')) ?>" step="1">
            </div>
            <label class="check-item check-standalone">
                <input type="checkbox" name="is_active" value="1"<?= checked('1', $activeValue) ?>>
                <span>Show on the public site</span>
            </label>
        </section>
        <div class="form-actions form-actions-sticky">
            <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Save changes' : 'Create link' ?></button>
        </div>
    </aside>
</form>

<?php if ($isEdit): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete social link</h2>
            <p class="field-hint">This removes the link from the public site.</p>
        </div>
        <form method="post" action="<?= e(url('admin/social-links/' . (int) $link['id'] . '/delete')) ?>" data-confirm="Delete the social link “<?= e((string) $link['label']) ?>”?">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete link</button>
        </form>
    </section>
<?php endif; ?>
