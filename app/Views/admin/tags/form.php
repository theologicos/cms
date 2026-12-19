<?php
/**
 * @var array<string, mixed>|null $tag
 * @var array<string, string> $errors
 */
$isEdit = $tag !== null;
$action = $isEdit ? url('admin/tags/' . (int) $tag['id']) : url('admin/tags');
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit tag' : 'New tag' ?></p>
        <h1><?= $isEdit ? '#' . e((string) $tag['name']) : 'Create tag' ?></h1>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/tags')) ?>">← All tags</a>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="flash flash-error"><span>Please review the highlighted fields below.</span></div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="form-layout form-layout-single" novalidate>
    <?= csrf_field() ?>
    <div class="form-main">
        <section class="panel form-panel">
            <div class="field">
                <label for="name">Name <span class="req">*</span></label>
                <input type="text" id="name" name="name" value="<?= e(old('name', $tag['name'] ?? '')) ?>" required maxlength="120" class="<?= isset($errors['name']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="<?= e(old('slug', $tag['slug'] ?? '')) ?>" maxlength="160" placeholder="auto-generated" class="<?= isset($errors['slug']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['slug'])): ?><p class="field-error"><?= e($errors['slug']) ?></p><?php endif; ?>
                <p class="field-hint">Changing a tag slug changes its public URL, but existing links to content stay intact.</p>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create tag' ?></button>
            </div>
        </section>
    </div>
</form>

<?php if ($isEdit): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete tag</h2>
            <p class="field-hint">The tag is removed from every project and article. Content itself is not deleted.</p>
        </div>
        <form method="post" action="<?= e(url('admin/tags/' . (int) $tag['id'] . '/delete')) ?>" data-confirm="Delete the tag “<?= e((string) $tag['name']) ?>”? It will be removed from all content.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete tag</button>
        </form>
    </section>
<?php endif; ?>
