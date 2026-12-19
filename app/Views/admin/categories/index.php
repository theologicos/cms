<?php
/**
 * @var array<int, array<string, mixed>> $categories
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Organize</p>
        <h1>Categories</h1>
        <p class="page-desc">Group projects and articles into broad topics.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/categories/create')) ?>">New category</a>
    </div>
</div>

<?php if ($categories === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No categories yet. <a href="<?= e(url('admin/categories/create')) ?>">Create the first category</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Applies to</th>
                    <th>Used by</th>
                    <th>Description</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><a class="table-title" href="<?= e(url('admin/categories/' . (int) $category['id'] . '/edit')) ?>"><?= e((string) $category['name']) ?></a></td>
                        <td><code><?= e((string) $category['slug']) ?></code></td>
                        <td><span class="badge badge-type"><?= e(\App\Models\Category::typeLabel((string) $category['type'])) ?></span></td>
                        <td><?= (int) $category['usage_count'] ?> item<?= (int) $category['usage_count'] === 1 ? '' : 's' ?></td>
                        <td><span class="table-sub clamp"><?= e((string) ($category['description'] ?? '—')) ?></span></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/categories/' . (int) $category['id'] . '/edit')) ?>">Edit</a>
                                <form method="post" action="<?= e(url('admin/categories/' . (int) $category['id'] . '/delete')) ?>" data-confirm="Delete the category “<?= e((string) $category['name']) ?>”? Content using it will become uncategorized.">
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
