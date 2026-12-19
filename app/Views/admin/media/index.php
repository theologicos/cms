<?php
/**
 * @var array<int, array<string, mixed>> $media
 * @var array<string, string> $errors
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Organize</p>
        <h1>Media library</h1>
        <p class="page-desc">Uploaded images for project covers, galleries and article covers. JPG, PNG, WebP and GIF up to <?= e(format_bytes((int) config('upload.max_size', 5242880))) ?>.</p>
    </div>
</div>

<section class="panel upload-panel">
    <form method="post" action="<?= e(url('admin/media')) ?>" enctype="multipart/form-data" class="upload-form">
        <?= csrf_field() ?>
        <div class="field">
            <label for="files">Upload images</label>
            <input type="file" id="files" name="files[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple required>
        </div>
        <div class="field">
            <label for="alt_text">Alt text <span class="field-hint-inline">(applied to all uploads)</span></label>
            <input type="text" id="alt_text" name="alt_text" maxlength="255" placeholder="Describe the image for accessibility">
        </div>
        <button type="submit" class="btn btn-primary">Upload images</button>
    </form>
</section>

<?php if ($media === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No images uploaded yet. Use the form above to add the first one.</p>
    </div>
<?php else: ?>
    <div class="media-grid">
        <?php foreach ($media as $item): ?>
            <article class="media-card">
                <a class="media-thumb" href="<?= e(media_url((string) $item['path'])) ?>" target="_blank" rel="noopener">
                    <img src="<?= e(media_url((string) $item['path'])) ?>" alt="<?= e((string) ($item['alt_text'] ?: $item['original_name'])) ?>" loading="lazy">
                </a>
                <div class="media-info">
                    <p class="media-name" title="<?= e((string) $item['filename']) ?>"><?= e((string) ($item['original_name'] ?: $item['filename'])) ?></p>
                    <p class="media-meta">
                        <?= (int) ($item['width'] ?? 0) ?>×<?= (int) ($item['height'] ?? 0) ?> · <?= e(format_bytes((int) $item['size_bytes'])) ?> · <?= e(format_date($item['created_at'] ?? null, 'M j, Y')) ?>
                    </p>
                    <div class="media-path-row">
                        <code class="media-path"><?= e((string) $item['path']) ?></code>
                        <button type="button" class="btn btn-sm" data-copy="<?= e(media_url((string) $item['path'])) ?>">Copy URL</button>
                    </div>
                    <form method="post" action="<?= e(url('admin/media/' . (int) $item['id'])) ?>" class="media-alt-form">
                        <?= csrf_field() ?>
                        <label class="sr-only" for="alt-<?= (int) $item['id'] ?>">Alt text</label>
                        <input type="text" id="alt-<?= (int) $item['id'] ?>" name="alt_text" value="<?= e((string) ($item['alt_text'] ?? '')) ?>" maxlength="255" placeholder="Alt text">
                        <button type="submit" class="btn btn-sm">Save alt</button>
                    </form>
                    <form method="post" action="<?= e(url('admin/media/' . (int) $item['id'] . '/delete')) ?>" data-confirm="Delete “<?= e((string) $item['filename']) ?>” from the library and disk? This fails if the image is still in use.">
                        <?= csrf_field() ?>
                        <button type="submit" class="link-danger">Delete image</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
