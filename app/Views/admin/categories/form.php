<?php
/**
 * @var array<string, mixed>|null $category
 * @var array<string, string> $errors
 */
$isEdit = $category !== null;
$action = $isEdit ? url('admin/categories/' . (int) $category['id']) : url('admin/categories');
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit category' : 'New category' ?></p>
        <h1><?= $isEdit ? e((string) $category['name']) : 'Create category' ?></h1>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/categories')) ?>">← All categories</a>
        <?php if ($isEdit): ?><a class="btn" href="<?= e(url('categories/' . rawurlencode((string) $category['slug']))) ?>" target="_blank" rel="noopener">View on site ↗</a><?php endif; ?>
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
                <input type="text" id="name" name="name" value="<?= e(old('name', $category['name'] ?? '')) ?>" required maxlength="120" class="<?= isset($errors['name']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="slug">Slug</label>
                    <input type="text" id="slug" name="slug" value="<?= e(old('slug', $category['slug'] ?? '')) ?>" maxlength="160" placeholder="auto-generated" class="<?= isset($errors['slug']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['slug'])): ?><p class="field-error"><?= e($errors['slug']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="type">Applies to</label>
                    <select id="type" name="type">
                        <option value="general"<?= selected('general', old('type', $category['type'] ?? 'general')) ?>>General (projects &amp; writing)</option>
                        <option value="project"<?= selected('project', old('type', $category['type'] ?? 'general')) ?>>Projects</option>
                        <option value="article"<?= selected('article', old('type', $category['type'] ?? 'general')) ?>>Writing</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?= e(old('description', $category['description'] ?? '')) ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create category' ?></button>
            </div>
        </section>
    </div>
</form>

<?php if ($isEdit): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete category</h2>
            <p class="field-hint">Content using this category will become uncategorized. No content is deleted.</p>
        </div>
        <form method="post" action="<?= e(url('admin/categories/' . (int) $category['id'] . '/delete')) ?>" data-confirm="Delete the category “<?= e((string) $category['name']) ?>”? Content using it will become uncategorized.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete category</button>
        </form>
    </section>
<?php endif; ?>
