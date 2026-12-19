<?php
/**
 * @var array<int, array<string, mixed>> $entries
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Content</p>
        <h1>Education</h1>
        <p class="page-desc">Degrees, programs and academic details shown on the public education page.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/education/create')) ?>">New entry</a>
    </div>
</div>

<?php if ($entries === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No education entries yet. <a href="<?= e(url('admin/education/create')) ?>">Add the first entry</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Degree / program</th>
                    <th>Institution</th>
                    <th>Dates</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($entries as $entry): ?>
                    <tr>
                        <td>
                            <a class="table-title" href="<?= e(url('admin/education/' . (int) $entry['id'] . '/edit')) ?>"><?= e((string) $entry['degree']) ?></a>
                            <?php if (($entry['field_of_study'] ?? '') !== ''): ?><span class="table-sub"><?= e((string) $entry['field_of_study']) ?></span><?php endif; ?>
                        </td>
                        <td>
                            <?php if (($entry['institution'] ?? '') !== ''): ?>
                                <?= e((string) $entry['institution']) ?>
                            <?php else: ?>
                                <span class="muted-note">Not published</span>
                            <?php endif; ?>
                        </td>
                        <td class="nowrap"><?= e(date_range($entry['start_date'] ?? null, $entry['end_date'] ?? null, false)) ?: '—' ?></td>
                        <td><span class="badge badge-<?= e((string) $entry['publish_status']) ?>"><?= e(status_label((string) $entry['publish_status'])) ?></span></td>
                        <td><?= (int) $entry['sort_order'] ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/education/' . (int) $entry['id'] . '/edit')) ?>">Edit</a>
                                <form method="post" action="<?= e(url('admin/education/' . (int) $entry['id'] . '/delete')) ?>" data-confirm="Delete the education entry “<?= e((string) $entry['degree']) ?>”? This cannot be undone.">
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
