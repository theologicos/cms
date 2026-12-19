<?php
/**
 * @var array<int, array<string, mixed>> $links
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Organize</p>
        <h1>Social links</h1>
        <p class="page-desc">Links shown in the sidebar footer, site footer and contact page.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/social-links/create')) ?>">New link</a>
    </div>
</div>

<?php if ($links === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No social links yet. <a href="<?= e(url('admin/social-links/create')) ?>">Add the first link</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Label</th>
                    <th>URL</th>
                    <th>Icon</th>
                    <th>Order</th>
                    <th>Active</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($links as $link): ?>
                    <tr>
                        <td><a class="table-title" href="<?= e(url('admin/social-links/' . (int) $link['id'] . '/edit')) ?>"><?= e((string) $link['label']) ?></a></td>
                        <td><span class="table-sub mono"><?= e((string) $link['url']) ?></span></td>
                        <td><?= e((string) ($link['icon'] ?? '—')) ?></td>
                        <td><?= (int) $link['sort_order'] ?></td>
                        <td><?= (int) $link['is_active'] === 1 ? '<span class="badge badge-published">Active</span>' : '<span class="badge badge-draft">Hidden</span>' ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/social-links/' . (int) $link['id'] . '/edit')) ?>">Edit</a>
                                <form method="post" action="<?= e(url('admin/social-links/' . (int) $link['id'] . '/delete')) ?>" data-confirm="Delete the social link “<?= e((string) $link['label']) ?>”?">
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
