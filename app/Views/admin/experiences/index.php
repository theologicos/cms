<?php
/**
 * @var array<int, array<string, mixed>> $experiences
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Content</p>
        <h1>Experience</h1>
        <p class="page-desc">Work history, internships, responsibilities and contributions.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/experiences/create')) ?>">New experience</a>
    </div>
</div>

<?php if ($experiences === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No experience entries yet. <a href="<?= e(url('admin/experiences/create')) ?>">Add the first entry</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Organization</th>
                    <th>Dates</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($experiences as $item): ?>
                    <tr>
                        <td><a class="table-title" href="<?= e(url('admin/experiences/' . (int) $item['id'] . '/edit')) ?>"><?= e((string) $item['role']) ?></a></td>
                        <td><?= e((string) $item['organization']) ?><?= ($item['location'] ?? '') !== '' ? '<span class="table-sub">' . e((string) $item['location']) . '</span>' : '' ?></td>
                        <td class="nowrap"><?= e(date_range($item['start_date'] ?? null, $item['end_date'] ?? null, (bool) $item['is_current'])) ?: '—' ?></td>
                        <td><span class="badge badge-<?= e((string) $item['publish_status']) ?>"><?= e(status_label((string) $item['publish_status'])) ?></span></td>
                        <td><?= (int) $item['featured'] === 1 ? '<span class="badge badge-featured">Featured</span>' : '—' ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/experiences/' . (int) $item['id'] . '/edit')) ?>">Edit</a>
                                <form method="post" action="<?= e(url('admin/experiences/' . (int) $item['id'] . '/delete')) ?>" data-confirm="Delete the experience entry “<?= e((string) $item['role']) ?>”? This cannot be undone.">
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
