<?php
/**
 * @var array<string, mixed>|null $project
 * @var array<int, array<string, mixed>> $categories
 * @var array<int, array<string, mixed>> $allTags
 * @var array<int, int> $selectedTagIds
 * @var array<string, string> $errors
 */
$isEdit = $project !== null;
$action = $isEdit ? url('admin/projects/' . (int) $project['id']) : url('admin/projects');
$publishedValue = old('published_at', $isEdit && !empty($project['published_at']) ? date('Y-m-d\TH:i', strtotime((string) $project['published_at'])) : '');
$currentCategory = (string) old('category_id', (string) ($project['category_id'] ?? ''));
$technologiesValue = old('technologies', implode("\n", decode_string_list($project['technologies'] ?? null)));
$existingGallery = $isEdit ? decode_string_list($project['gallery'] ?? null) : [];
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit project' : 'New project' ?></p>
        <h1><?= $isEdit ? e((string) $project['title']) : 'Create project' ?></h1>
        <?php if ($isEdit): ?><p class="page-desc mono">/projects/<?= e((string) $project['slug']) ?></p><?php endif; ?>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/projects')) ?>">← All projects</a>
        <?php if ($isEdit): ?><a class="btn" href="<?= e(preview_url('project', $project)) ?>" target="_blank" rel="noopener">Preview ↗</a><?php endif; ?>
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
                <input type="text" id="title" name="title" value="<?= e(old('title', $project['title'] ?? '')) ?>" required maxlength="200" class="<?= isset($errors['title']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['title'])): ?><p class="field-error"><?= e($errors['title']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <div class="input-prefix">
                    <span><?= e(rtrim(url('projects'), '/')) ?>/</span>
                    <input type="text" id="slug" name="slug" value="<?= e(old('slug', $project['slug'] ?? '')) ?>" maxlength="160" placeholder="auto-generated-from-title" class="<?= isset($errors['slug']) ? 'has-error' : '' ?>">
                </div>
                <?php if (isset($errors['slug'])): ?><p class="field-error"><?= e($errors['slug']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="short_description">Short description</label>
                <textarea id="short_description" name="short_description" rows="3" placeholder="One or two sentences shown on project listings and search results."><?= e(old('short_description', $project['short_description'] ?? '')) ?></textarea>
            </div>
            <div class="field">
                <label for="description">Case notes</label>
                <?php
                $editorName = 'description';
                $editorId = 'description';
                $editorValue = (string) old('description', $project['description'] ?? '');
                $editorRows = 22;
                include BASE_DIR . '/app/Views/admin/partials/markdown-editor.php';
                ?>
            </div>
            <div class="field">
                <label for="technologies">Technologies</label>
                <textarea id="technologies" name="technologies" rows="4" placeholder="PHP&#10;MySQL&#10;Bootstrap 5"><?= e($technologiesValue) ?></textarea>
                <p class="field-hint">One per line or comma-separated. Displayed as the project stack.</p>
            </div>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Gallery</h2>
            <?php if ($existingGallery !== []): ?>
                <div class="gallery-admin">
                    <?php foreach ($existingGallery as $image): ?>
                        <label class="gallery-admin-item">
                            <img src="<?= e(media_url($image)) ?>" alt="" loading="lazy">
                            <span class="gallery-remove"><input type="checkbox" name="remove_gallery[]" value="<?= e($image) ?>"> Remove</span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <p class="field-hint">Tick “Remove” to drop an image when saving; the file stays in the media library.</p>
            <?php endif; ?>
            <div class="field">
                <label for="gallery_files">Add gallery images</label>
                <input type="file" id="gallery_files" name="gallery_files[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                <?php if (isset($errors['gallery_files'])): ?><p class="field-error"><?= e($errors['gallery_files']) ?></p><?php endif; ?>
                <p class="field-hint">JPG, PNG, WebP or GIF. Multiple files allowed.</p>
            </div>
        </section>
    </div>

    <aside class="form-side">
        <section class="panel form-panel">
            <h2 class="panel-title">Publishing</h2>
            <div class="field">
                <label for="publish_status">Visibility</label>
                <select id="publish_status" name="publish_status">
                    <option value="draft"<?= selected('draft', old('publish_status', $project['publish_status'] ?? 'draft')) ?>>Draft</option>
                    <option value="published"<?= selected('published', old('publish_status', $project['publish_status'] ?? 'published')) ?>>Published</option>
                </select>
            </div>
            <div class="field">
                <label for="published_at">Publish date</label>
                <input type="datetime-local" id="published_at" name="published_at" value="<?= e($publishedValue) ?>">
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="project_date">Project date</label>
                    <input type="date" id="project_date" name="project_date" value="<?= e(old('project_date', $project['project_date'] ?? '')) ?>" class="<?= isset($errors['project_date']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['project_date'])): ?><p class="field-error"><?= e($errors['project_date']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input type="number" id="sort_order" name="sort_order" value="<?= e(old('sort_order', $project['sort_order'] ?? '0')) ?>" step="1">
                </div>
            </div>
            <label class="check-item check-standalone">
                <input type="checkbox" name="featured" value="1"<?= checked('1', (string) old('featured', (string) ($project['featured'] ?? '0'))) ?>>
                <span>Feature on home and projects page</span>
            </label>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Details</h2>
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
            <div class="field">
                <label for="project_status">Project status</label>
                <input type="text" id="project_status" name="project_status" value="<?= e(old('project_status', $project['project_status'] ?? '')) ?>" maxlength="50" placeholder="Completed, Ongoing, On hold…" list="project-status-options">
                <datalist id="project-status-options">
                    <option value="Completed"></option>
                    <option value="Ongoing"></option>
                    <option value="In progress"></option>
                    <option value="On hold"></option>
                    <option value="Archived"></option>
                </datalist>
            </div>
            <div class="field">
                <label for="repo_url">Repository URL</label>
                <input type="url" id="repo_url" name="repo_url" value="<?= e(old('repo_url', $project['repo_url'] ?? '')) ?>" placeholder="https://github.com/…" class="<?= isset($errors['repo_url']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['repo_url'])): ?><p class="field-error"><?= e($errors['repo_url']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="live_url">Live URL</label>
                <input type="url" id="live_url" name="live_url" value="<?= e(old('live_url', $project['live_url'] ?? '')) ?>" placeholder="https://…" class="<?= isset($errors['live_url']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['live_url'])): ?><p class="field-error"><?= e($errors['live_url']) ?></p><?php endif; ?>
            </div>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Cover image</h2>
            <?php if ($isEdit && ($project['cover_image'] ?? '') !== ''): ?>
                <div class="cover-preview">
                    <img src="<?= e(media_url($project['cover_image'])) ?>" alt="Current cover" loading="lazy">
                    <label class="check-item"><input type="checkbox" name="remove_cover" value="1"> <span>Remove current cover</span></label>
                </div>
            <?php endif; ?>
            <div class="field">
                <label for="cover_image"><?= $isEdit ? 'Replace cover' : 'Upload cover' ?></label>
                <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp,image/gif" class="<?= isset($errors['cover_image']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['cover_image'])): ?><p class="field-error"><?= e($errors['cover_image']) ?></p><?php endif; ?>
            </div>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Tags</h2>
            <?php include BASE_DIR . '/app/Views/admin/partials/tag-picker.php'; ?>
        </section>

        <div class="form-actions form-actions-sticky">
            <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Save changes' : 'Create project' ?></button>
        </div>
    </aside>
</form>

<?php if ($isEdit): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete project</h2>
            <p class="field-hint">This permanently removes the project and its tag relationships. Uploaded images remain in the media library.</p>
        </div>
        <form method="post" action="<?= e(url('admin/projects/' . (int) $project['id'] . '/delete')) ?>" data-confirm="Delete the project “<?= e((string) $project['title']) ?>”? This cannot be undone.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete project</button>
        </form>
    </section>
<?php endif; ?>
