<?php
/**
 * @var array<int, array<string, mixed>> $skills
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Content</p>
        <h1>Skills</h1>
        <p class="page-desc">Languages, frameworks, tools and concepts grouped by category.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/skills/create')) ?>">New skill</a>
    </div>
</div>

<?php if ($skills === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No skills yet. <a href="<?= e(url('admin/skills/create')) ?>">Add the first skill</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Skill</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($skills as $skill): ?>
                    <tr>
                        <td><a class="table-title" href="<?= e(url('admin/skills/' . (int) $skill['id'] . '/edit')) ?>"><?= e((string) $skill['name']) ?></a></td>
                        <td><?= e((string) $skill['category']) ?></td>
                        <td><span class="table-sub clamp"><?= e(excerpt((string) ($skill['description'] ?? ''), 90)) ?></span></td>
                        <td><span class="badge badge-<?= e((string) $skill['publish_status']) ?>"><?= e(status_label((string) $skill['publish_status'])) ?></span></td>
                        <td><?= (int) $skill['sort_order'] ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/skills/' . (int) $skill['id'] . '/edit')) ?>">Edit</a>
                                <form method="post" action="<?= e(url('admin/skills/' . (int) $skill['id'] . '/delete')) ?>" data-confirm="Delete the skill “<?= e((string) $skill['name']) ?>”? This cannot be undone.">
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
