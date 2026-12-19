<?php
/**
 * @var array<int, array<string, mixed>> $tags
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Organize</p>
        <h1>Tags</h1>
        <p class="page-desc">Fine-grained labels applied to projects and writing.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/tags/create')) ?>">New tag</a>
    </div>
</div>

<?php if ($tags === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No tags yet. <a href="<?= e(url('admin/tags/create')) ?>">Create the first tag</a>, or add tags while editing a project or article.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Attached to</th>
                    <th>Created</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tags as $tag): ?>
                    <tr>
                        <td><a class="table-title" href="<?= e(url('admin/tags/' . (int) $tag['id'] . '/edit')) ?>">#<?= e((string) $tag['name']) ?></a></td>
                        <td><code><?= e((string) $tag['slug']) ?></code></td>
                        <td><?= (int) $tag['content_count'] ?> item<?= (int) $tag['content_count'] === 1 ? '' : 's' ?></td>
                        <td class="nowrap"><?= e(format_date($tag['created_at'] ?? null, 'M j, Y')) ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/tags/' . (int) $tag['id'] . '/edit')) ?>">Edit</a>
                                <a href="<?= e(url('tags/' . rawurlencode((string) $tag['slug']))) ?>" target="_blank" rel="noopener">View</a>
                                <form method="post" action="<?= e(url('admin/tags/' . (int) $tag['id'] . '/delete')) ?>" data-confirm="Delete the tag “<?= e((string) $tag['name']) ?>”? It will be removed from all content.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="link-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
