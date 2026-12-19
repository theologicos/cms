<?php
/**
 * @var array<string, mixed>|null $entry
 * @var array<string, string> $errors
 */
$isEdit = $entry !== null;
$action = $isEdit ? url('admin/education/' . (int) $entry['id']) : url('admin/education');
$publishedValue = old('published_at', $isEdit && !empty($entry['published_at']) ? date('Y-m-d\TH:i', strtotime((string) $entry['published_at'])) : '');
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit education' : 'New education entry' ?></p>
        <h1><?= $isEdit ? e((string) $entry['degree']) : 'Add education' ?></h1>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/education')) ?>">← All education</a>
        <?php if ($isEdit): ?><a class="btn" href="<?= e(url('education')) ?>#education-<?= (int) $entry['id'] ?>" target="_blank" rel="noopener">View on site ↗</a><?php endif; ?>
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
                <label for="degree">Degree / program <span class="req">*</span></label>
                <input type="text" id="degree" name="degree" value="<?= e(old('degree', $entry['degree'] ?? '')) ?>" required maxlength="200" placeholder="BS Computer Science" class="<?= isset($errors['degree']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['degree'])): ?><p class="field-error"><?= e($errors['degree']) ?></p><?php endif; ?>
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="institution">Institution</label>
                    <input type="text" id="institution" name="institution" value="<?= e(old('institution', $entry['institution'] ?? '')) ?>" maxlength="200" placeholder="Leave empty to keep private">
                    <?php if (isset($errors['institution'])): ?><p class="field-error"><?= e($errors['institution']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="field_of_study">Field of study</label>
                    <input type="text" id="field_of_study" name="field_of_study" value="<?= e(old('field_of_study', $entry['field_of_study'] ?? '')) ?>" maxlength="200" placeholder="Computer Science">
                </div>
            </div>
            <div class="field">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" value="<?= e(old('location', $entry['location'] ?? '')) ?>" maxlength="255">
            </div>
            <div class="field">
                <label for="description">Description</label>
                <?php
                $editorName = 'description';
                $editorId = 'description';
                $editorValue = (string) old('description', $entry['description'] ?? '');
                $editorRows = 8;
                include BASE_DIR . '/app/Views/admin/partials/markdown-editor.php';
                ?>
            </div>
            <div class="field">
                <label for="accomplishments">Coursework &amp; activities</label>
                <?php
                $editorName = 'accomplishments';
                $editorId = 'accomplishments';
                $editorValue = (string) old('accomplishments', $entry['accomplishments'] ?? '');
                $editorRows = 8;
                include BASE_DIR . '/app/Views/admin/partials/markdown-editor.php';
                ?>
            </div>
            <div class="field">
                <label for="additional_info">Additional information</label>
                <?php
                $editorName = 'additional_info';
                $editorId = 'additional_info';
                $editorValue = (string) old('additional_info', $entry['additional_info'] ?? '');
                $editorRows = 6;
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
                    <option value="draft"<?= selected('draft', old('publish_status', $entry['publish_status'] ?? 'draft')) ?>>Draft</option>
                    <option value="published"<?= selected('published', old('publish_status', $entry['publish_status'] ?? 'published')) ?>>Published</option>
                </select>
            </div>
            <div class="field">
                <label for="published_at">Publish date</label>
                <input type="datetime-local" id="published_at" name="published_at" value="<?= e($publishedValue) ?>">
            </div>
            <div class="field">
                <label for="sort_order">Sort order</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= e(old('sort_order', $entry['sort_order'] ?? '0')) ?>" step="1">
            </div>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Dates</h2>
            <div class="field">
                <label for="start_date">Start date</label>
                <input type="date" id="start_date" name="start_date" value="<?= e(old('start_date', $entry['start_date'] ?? '')) ?>" class="<?= isset($errors['start_date']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['start_date'])): ?><p class="field-error"><?= e($errors['start_date']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="end_date">End date</label>
                <input type="date" id="end_date" name="end_date" value="<?= e(old('end_date', $entry['end_date'] ?? '')) ?>" class="<?= isset($errors['end_date']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['end_date'])): ?><p class="field-error"><?= e($errors['end_date']) ?></p><?php endif; ?>
                <p class="field-hint">Optional. Leave dates empty when they are not publicly known.</p>
            </div>
        </section>

        <div class="form-actions form-actions-sticky">
            <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Save changes' : 'Create entry' ?></button>
        </div>
    </aside>
</form>

<?php if ($isEdit): ?>
    <section class="panel danger-panel">
        <div>
            <h2 class="panel-title">Delete education entry</h2>
            <p class="field-hint">This permanently removes the entry from the public education page.</p>
        </div>
        <form method="post" action="<?= e(url('admin/education/' . (int) $entry['id'] . '/delete')) ?>" data-confirm="Delete the education entry “<?= e((string) $entry['degree']) ?>”? This cannot be undone.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete entry</button>
        </form>
    </section>
<?php endif; ?>
