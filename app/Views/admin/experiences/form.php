<?php
/**
 * @var array<string, mixed>|null $experience
 * @var string $linksText
 * @var array<string, string> $errors
 */
$isEdit = $experience !== null;
$action = $isEdit ? url('admin/experiences/' . (int) $experience['id']) : url('admin/experiences');
$publishedValue = old('published_at', $isEdit && !empty($experience['published_at']) ? date('Y-m-d\TH:i', strtotime((string) $experience['published_at'])) : '');
$isCurrentValue = (string) old('is_current', (string) ($experience['is_current'] ?? '0'));
$featuredValue = (string) old('featured', (string) ($experience['featured'] ?? '0'));
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit experience' : 'New experience' ?></p>
        <h1><?= $isEdit ? e((string) $experience['role']) : 'Add experience' ?></h1>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/experiences')) ?>">← All experience</a>
        <?php if ($isEdit): ?><a class="btn" href="<?= e(url('experience')) ?>#experience-<?= (int) $experience['id'] ?>" target="_blank" rel="noopener">View on site ↗</a><?php endif; ?>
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
                    <label for="role">Role / position <span class="req">*</span></label>
                    <input type="text" id="role" name="role" value="<?= e(old('role', $experience['role'] ?? '')) ?>" required maxlength="200" class="<?= isset($errors['role']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['role'])): ?><p class="field-error"><?= e($errors['role']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="organization">Organization <span class="req">*</span></label>
                    <input type="text" id="organization" name="organization" value="<?= e(old('organization', $experience['organization'] ?? '')) ?>" required maxlength="200" class="<?= isset($errors['organization']) ? 'has-error' : '' ?>">
                    <?php if (isset($errors['organization'])): ?><p class="field-error"><?= e($errors['organization']) ?></p><?php endif; ?>
                </div>
            </div>
            <div class="field">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" value="<?= e(old('location', $experience['location'] ?? '')) ?>" maxlength="255" placeholder="City, Country or Remote">
            </div>
            <div class="field">
                <label for="description">Overview</label>
                <?php
                $editorName = 'description';
                $editorId = 'description';
                $editorValue = (string) old('description', $experience['description'] ?? '');
                $editorRows = 8;
                include BASE_DIR . '/app/Views/admin/partials/markdown-editor.php';
                ?>
            </div>
            <div class="field">
                <label for="responsibilities">Responsibilities</label>
                <?php
                $editorName = 'responsibilities';
                $editorId = 'responsibilities';
                $editorValue = (string) old('responsibilities', $experience['responsibilities'] ?? '');
                $editorRows = 10;
                include BASE_DIR . '/app/Views/admin/partials/markdown-editor.php';
                ?>
            </div>
            <div class="field">
                <label for="accomplishments">Selected contributions</label>
                <?php
                $editorName = 'accomplishments';
                $editorId = 'accomplishments';
                $editorValue = (string) old('accomplishments', $experience['accomplishments'] ?? '');
                $editorRows = 10;
                include BASE_DIR . '/app/Views/admin/partials/markdown-editor.php';
                ?>
            </div>
        </section>
    </div>

    <aside class="form-side">
        <section class="panel form-panel">
            <h2 class="panel-title">Publishing</h2>
            <div class="field">
                <label for="publish_status">Visibility</label>
                <select id="publish_status" name="publish_status">
                    <option value="draft"<?= selected('draft', old('publish_status', $experience['publish_status'] ?? 'draft')) ?>>Draft</option>
                    <option value="published"<?= selected('published', old('publish_status', $experience['publish_status'] ?? 'published')) ?>>Published</option>
                </select>
            </div>
            <div class="field">
                <label for="published_at">Publish date</label>
                <input type="datetime-local" id="published_at" name="published_at" value="<?= e($publishedValue) ?>">
            </div>
            <div class="field">
                <label for="sort_order">Sort order</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= e(old('sort_order', $experience['sort_order'] ?? '0')) ?>" step="1">
            </div>
            <label class="check-item check-standalone">
                <input type="checkbox" name="featured" value="1"<?= checked('1', $featuredValue) ?>>
                <span>Prioritize at the top</span>
            </label>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Dates</h2>
            <div class="field">
                <label for="start_date">Start date</label>
                <input type="date" id="start_date" name="start_date" value="<?= e(old('start_date', $experience['start_date'] ?? '')) ?>" class="<?= isset($errors['start_date']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['start_date'])): ?><p class="field-error"><?= e($errors['start_date']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="end_date">End date</label>
                <input type="date" id="end_date" name="end_date" value="<?= e(old('end_date', $experience['end_date'] ?? '')) ?>" class="<?= isset($errors['end_date']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['end_date'])): ?><p class="field-error"><?= e($errors['end_date']) ?></p><?php endif; ?>
            </div>
            <label class="check-item check-standalone">
                <input type="checkbox" name="is_current" value="1"<?= checked('1', $isCurrentValue) ?>>
                <span>Current role (shows “Present”)</span>
            </label>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Links</h2>
            <div class="field">
                <label for="links_text">Related links</label>
                <textarea id="links_text" name="links_text" rows="5" placeholder="Internship journal | https://interngarden.vercel.app/" class="<?= isset($errors['links_text']) ? 'has-error' : '' ?>"><?= e(old('links_text', $linksText)) ?></textarea>
                <?php if (isset($errors['links_text'])): ?><p class="field-error"><?= e($errors['links_text']) ?></p><?php endif; ?>
                <p class="field-hint">One per line: <code>Label | https://example.com</code></p>
            </div>
        </section>

        <div class="form-actions form-actions-sticky">
            <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Save changes' : 'Create experience' ?></button>
        </div>
    </aside>
</form>

<?php if ($isEdit): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete experience</h2>
            <p class="field-hint">This permanently removes the entry from the public experience page.</p>
        </div>
        <form method="post" action="<?= e(url('admin/experiences/' . (int) $experience['id'] . '/delete')) ?>" data-confirm="Delete the experience entry “<?= e((string) $experience['role']) ?>”? This cannot be undone.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete experience</button>
        </form>
    </section>
<?php endif; ?>
