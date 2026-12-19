<?php
/**
 * @var array<string, mixed>|null $skill
 * @var array<int, string> $categories
 * @var array<string, string> $errors
 */
$isEdit = $skill !== null;
$action = $isEdit ? url('admin/skills/' . (int) $skill['id']) : url('admin/skills');
$publishedValue = old('published_at', $isEdit && !empty($skill['published_at']) ? date('Y-m-d\TH:i', strtotime((string) $skill['published_at'])) : '');
$suggested = array_values(array_unique(array_merge(['Programming Languages', 'Web Development', 'Databases', 'Development Tools', 'Operating Systems', 'Other'], $categories)));
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit skill' : 'New skill' ?></p>
        <h1><?= $isEdit ? e((string) $skill['name']) : 'Add skill' ?></h1>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/skills')) ?>">← All skills</a>
        <?php if ($isEdit): ?><a class="btn" href="<?= e(url('skills')) ?>#skill-<?= (int) $skill['id'] ?>" target="_blank" rel="noopener">View on site ↗</a><?php endif; ?>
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
                    <label for="name">Skill name <span class="req">*</span></label>
                    <input type="text" id="name" name="name" value="<?= e(old('name', $skill['name'] ?? '')) ?>" required maxlength="150" placeholder="PHP" class="<?= isset($errors['name']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" value="<?= e(old('category', $skill['category'] ?? 'Other')) ?>" maxlength="100" list="skill-categories" class="<?= isset($errors['category']) ? 'has-error' : '' ?>">
                    <datalist id="skill-categories">
                        <?php foreach ($suggested as $category): ?><option value="<?= e($category) ?>"></option><?php endforeach; ?>
                    </datalist>
                    <?php if (isset($errors['category'])): ?><p class="field-error"><?= e($errors['category']) ?></p><?php endif; ?>
                </div>
            </div>
            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5" placeholder="How this skill is used in practice."><?= e(old('description', $skill['description'] ?? '')) ?></textarea>
                <p class="field-hint">Keep descriptions factual. Proficiency ratings are intentionally not displayed.</p>
            </div>
        </section>
    </div>

    <aside class="form-side">
        <section class="panel form-panel">
            <h2 class="panel-title">Publishing</h2>
            <div class="field">
                <label for="publish_status">Visibility</label>
                <select id="publish_status" name="publish_status">
                    <option value="draft"<?= selected('draft', old('publish_status', $skill['publish_status'] ?? 'draft')) ?>>Draft</option>
                    <option value="published"<?= selected('published', old('publish_status', $skill['publish_status'] ?? 'published')) ?>>Published</option>
                </select>
            </div>
            <div class="field">
                <label for="published_at">Publish date</label>
                <input type="datetime-local" id="published_at" name="published_at" value="<?= e($publishedValue) ?>">
            </div>
            <div class="field">
                <label for="sort_order">Sort order</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= e(old('sort_order', $skill['sort_order'] ?? '0')) ?>" step="1">
            </div>
        </section>

        <div class="form-actions form-actions-sticky">
            <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Save changes' : 'Create skill' ?></button>
        </div>
    </aside>
</form>

<?php if ($isEdit): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete skill</h2>
            <p class="field-hint">This permanently removes the skill from the public skills page.</p>
        </div>
        <form method="post" action="<?= e(url('admin/skills/' . (int) $skill['id'] . '/delete')) ?>" data-confirm="Delete the skill “<?= e((string) $skill['name']) ?>”? This cannot be undone.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete skill</button>
        </form>
    </section>
<?php endif; ?>
