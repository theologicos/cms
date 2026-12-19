<?php
/**
 * @var array<string, mixed>|null $page
 * @var array<string, string> $errors
 */
$isEdit = $page !== null;
$action = $isEdit ? url('admin/pages/' . (int) $page['id']) : url('admin/pages');
$publishedValue = old('published_at', $isEdit && !empty($page['published_at']) ? date('Y-m-d\TH:i', strtotime((string) $page['published_at'])) : '');
$slugValue = old('slug', $page['slug'] ?? '');
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit page' : 'New page' ?></p>
        <h1><?= $isEdit ? e((string) $page['title']) : 'Create page' ?></h1>
        <?php if ($isEdit): ?><p class="page-desc"><code>/<?= e((string) $page['slug']) ?></code></p><?php endif; ?>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/pages')) ?>">← All pages</a>
        <?php if ($isEdit): ?>
            <a class="btn" href="<?= e(preview_url('page', $page)) ?>" target="_blank" rel="noopener">Preview ↗</a>
        <?php endif; ?>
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
                <label for="title">Title <span class="req">*</span></label>
                <input type="text" id="title" name="title" value="<?= e(old('title', $page['title'] ?? '')) ?>" required maxlength="200" class="<?= isset($errors['title']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['title'])): ?><p class="field-error"><?= e($errors['title']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <div class="input-prefix">
                    <span><?= e(rtrim(url(''), '/')) ?>/</span>
                    <input type="text" id="slug" name="slug" value="<?= e($slugValue) ?>" maxlength="160" placeholder="auto-generated-from-title" class="<?= isset($errors['slug']) ? 'has-error' : '' ?>">
                </div>
                <?php if (isset($errors['slug'])): ?><p class="field-error"><?= e($errors['slug']) ?></p><?php endif; ?>
                <p class="field-hint">Leave empty to generate from the title. Use <code>pages/{slug}</code> as the URL.</p>
            </div>
            <div class="field">
                <label for="excerpt">Excerpt</label>
                <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" placeholder="Short summary shown in metadata and previews."><?= e(old('excerpt', $page['excerpt'] ?? '')) ?></textarea>
            </div>
            <div class="field">
                <label for="content">Content <span class="req">*</span></label>
                <?php
                $editorName = 'content';
                $editorId = 'content';
                $editorValue = (string) old('content', $page['content'] ?? '');
                $editorRows = 24;
                include BASE_DIR . '/app/Views/admin/partials/markdown-editor.php';
                ?>
                <?php if (isset($errors['content'])): ?><p class="field-error"><?= e($errors['content']) ?></p><?php endif; ?>
            </div>
        </section>
    </div>

    <aside class="form-side">
        <section class="panel form-panel">
            <h2 class="panel-title">Publishing</h2>
            <div class="field">
                <label for="publish_status">Status</label>
                <select id="publish_status" name="publish_status">
                    <option value="draft"<?= selected('draft', old('publish_status', $page['publish_status'] ?? 'draft')) ?>>Draft</option>
                    <option value="published"<?= selected('published', old('publish_status', $page['publish_status'] ?? 'published')) ?>>Published</option>
                </select>
            </div>
            <div class="field">
                <label for="published_at">Publish date</label>
                <input type="datetime-local" id="published_at" name="published_at" value="<?= e($publishedValue) ?>">
                <p class="field-hint">Leave empty to use the current time when published.</p>
            </div>
            <div class="field">
                <label for="sort_order">Sort order</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= e(old('sort_order', $page['sort_order'] ?? '0')) ?>" step="1">
                <?php if (isset($errors['sort_order'])): ?><p class="field-error"><?= e($errors['sort_order']) ?></p><?php endif; ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Save changes' : 'Create page' ?></button>
            </div>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">SEO metadata</h2>
            <div class="field">
                <label for="meta_title">Meta title</label>
                <input type="text" id="meta_title" name="meta_title" value="<?= e(old('meta_title', $page['meta_title'] ?? '')) ?>" maxlength="200">
                <p class="field-hint">Defaults to the page title.</p>
            </div>
            <div class="field">
                <label for="meta_description">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="300"><?= e(old('meta_description', $page['meta_description'] ?? '')) ?></textarea>
            </div>
        </section>
    </aside>
</form>

<?php if ($isEdit && !in_array($page['slug'], ['home', 'about'], true)): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete page</h2>
            <p class="field-hint">This permanently removes the page and its content.</p>
        </div>
        <form method="post" action="<?= e(url('admin/pages/' . (int) $page['id'] . '/delete')) ?>" data-confirm="Delete the page “<?= e((string) $page['title']) ?>”? This cannot be undone.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete page</button>
        </form>
    </section>
<?php endif; ?>
