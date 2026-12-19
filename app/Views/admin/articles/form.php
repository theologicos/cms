<?php
/**
 * @var array<string, mixed>|null $article
 * @var array<int, array<string, mixed>> $categories
 * @var array<int, array<string, mixed>> $allTags
 * @var array<int, int> $selectedTagIds
 * @var array<string, string> $errors
 */
$isEdit = $article !== null;
$action = $isEdit ? url('admin/articles/' . (int) $article['id']) : url('admin/articles');
$publishedValue = old('published_at', $isEdit && !empty($article['published_at']) ? date('Y-m-d\TH:i', strtotime((string) $article['published_at'])) : '');
$currentCategory = (string) old('category_id', (string) ($article['category_id'] ?? ''));
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit article' : 'New article' ?></p>
        <h1><?= $isEdit ? e((string) $article['title']) : 'Write an article' ?></h1>
        <?php if ($isEdit): ?><p class="page-desc mono">/writing/<?= e((string) $article['slug']) ?></p><?php endif; ?>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/articles')) ?>">← All writing</a>
        <?php if ($isEdit): ?><a class="btn" href="<?= e(preview_url('article', $article)) ?>" target="_blank" rel="noopener">Preview ↗</a><?php endif; ?>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="flash flash-error"><span>Please review the highlighted fields below.</span></div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" class="form-layout" novalidate>
    <?= csrf_field() ?>
    <div class="form-main">
        <section class="panel form-panel">
            <div class="field">
                <label for="title">Title <span class="req">*</span></label>
                <input type="text" id="title" name="title" value="<?= e(old('title', $article['title'] ?? '')) ?>" required maxlength="200" class="<?= isset($errors['title']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['title'])): ?><p class="field-error"><?= e($errors['title']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <div class="input-prefix">
                    <span><?= e(rtrim(url('writing'), '/')) ?>/</span>
                    <input type="text" id="slug" name="slug" value="<?= e(old('slug', $article['slug'] ?? '')) ?>" maxlength="160" placeholder="auto-generated-from-title" class="<?= isset($errors['slug']) ? 'has-error' : '' ?>">
                </div>
                <?php if (isset($errors['slug'])): ?><p class="field-error"><?= e($errors['slug']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="summary">Summary</label>
                <textarea id="summary" name="summary" rows="3" placeholder="Short abstract shown on listings and search."><?= e(old('summary', $article['summary'] ?? '')) ?></textarea>
            </div>
            <div class="field">
                <label for="content">Content <span class="req">*</span></label>
                <?php
                $editorName = 'content';
                $editorId = 'content';
                $editorValue = (string) old('content', $article['content'] ?? '');
                $editorRows = 28;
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
                <label for="publish_status">Visibility</label>
                <select id="publish_status" name="publish_status">
                    <option value="draft"<?= selected('draft', old('publish_status', $article['publish_status'] ?? 'draft')) ?>>Draft</option>
                    <option value="published"<?= selected('published', old('publish_status', $article['publish_status'] ?? 'published')) ?>>Published</option>
                </select>
            </div>
            <div class="field">
                <label for="published_at">Publish date</label>
                <input type="datetime-local" id="published_at" name="published_at" value="<?= e($publishedValue) ?>">
                <p class="field-hint">Leave empty to use the current time when published.</p>
            </div>
            <label class="check-item check-standalone">
                <input type="checkbox" name="featured" value="1"<?= checked('1', (string) old('featured', (string) ($article['featured'] ?? '0'))) ?>>
                <span>Feature on home and writing page</span>
            </label>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Topic &amp; tags</h2>
            <div class="field">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id">
                    <option value="">Uncategorized</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"<?= selected((string) $category['id'], $currentCategory) ?>><?= e((string) $category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category_id'])): ?><p class="field-error"><?= e($errors['category_id']) ?></p><?php endif; ?>
            </div>
            <?php include BASE_DIR . '/app/Views/admin/partials/tag-picker.php'; ?>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Cover image</h2>
            <?php if ($isEdit && ($article['cover_image'] ?? '') !== ''): ?>
                <div class="cover-preview">
                    <img src="<?= e(media_url($article['cover_image'])) ?>" alt="Current cover" loading="lazy">
                    <label class="check-item"><input type="checkbox" name="remove_cover" value="1"> <span>Remove current cover</span></label>
                </div>
            <?php endif; ?>
            <div class="field">
                <label for="cover_image"><?= $isEdit ? 'Replace cover' : 'Upload cover' ?></label>
                <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp,image/gif" class="<?= isset($errors['cover_image']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['cover_image'])): ?><p class="field-error"><?= e($errors['cover_image']) ?></p><?php endif; ?>
            </div>
        </section>

        <div class="form-actions form-actions-sticky">
            <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Save changes' : 'Create article' ?></button>
        </div>
    </aside>
</form>

<?php if ($isEdit): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete article</h2>
            <p class="field-hint">This permanently removes the article and its tag relationships.</p>
        </div>
        <form method="post" action="<?= e(url('admin/articles/' . (int) $article['id'] . '/delete')) ?>" data-confirm="Delete the article “<?= e((string) $article['title']) ?>”? This cannot be undone.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete article</button>
        </form>
    </section>
<?php endif; ?>
