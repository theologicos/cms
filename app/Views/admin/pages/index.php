<?php
/**
 * @var array<int, array<string, mixed>> $pages
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Content</p>
        <h1>Pages</h1>
        <p class="page-desc">Standalone pages such as the home page, about, and any custom Markdown pages.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/pages/create')) ?>">New page</a>
    </div>
</div>

<?php if ($pages === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No pages yet. <a href="<?= e(url('admin/pages/create')) ?>">Create the first page</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th>Updated</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pages as $page): ?>
                    <tr>
                        <td>
                            <a class="table-title" href="<?= e(url('admin/pages/' . (int) $page['id'] . '/edit')) ?>"><?= e((string) $page['title']) ?></a>
                            <?php if (($page['excerpt'] ?? '') !== ''): ?><span class="table-sub"><?= e(excerpt((string) $page['excerpt'], 80)) ?></span><?php endif; ?>
                        </td>
                        <td><code>/<?= e((string) $page['slug']) ?></code></td>
                        <td><span class="badge badge-<?= e((string) $page['publish_status']) ?>"><?= e(status_label((string) $page['publish_status'])) ?></span></td>
                        <td><?= (int) $page['sort_order'] ?></td>
                        <td class="nowrap"><?= e(format_date($page['updated_at'] ?? null, 'M j, Y')) ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/pages/' . (int) $page['id'] . '/edit')) ?>">Edit</a>
                                <a href="<?= e(preview_url('page', $page)) ?>" target="_blank" rel="noopener">View</a>
                                <?php if (!in_array($page['slug'], ['home', 'about'], true)): ?>
                                    <form method="post" action="<?= e(url('admin/pages/' . (int) $page['id'] . '/delete')) ?>" data-confirm="Delete the page “<?= e((string) $page['title']) ?>”? This cannot be undone.">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="link-danger">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
