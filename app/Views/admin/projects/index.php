<?php
/**
 * @var array<int, array<string, mixed>> $projects
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Content</p>
        <h1>Projects</h1>
        <p class="page-desc">Portfolio case notes, repositories, live links, images and tags.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/projects/create')) ?>">New project</a>
    </div>
</div>

<?php if ($projects === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No projects yet. <a href="<?= e(url('admin/projects/create')) ?>">Create the first project</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Project</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Project status</th>
                    <th>Featured</th>
                    <th>Updated</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $project): ?>
                    <tr>
                        <td>
                            <div class="table-media">
                                <?php if (($project['cover_image'] ?? '') !== ''): ?>
                                    <img src="<?= e(media_url($project['cover_image'])) ?>" alt="" class="table-thumb" loading="lazy">
                                <?php else: ?>
                                    <span class="table-thumb table-thumb-placeholder" aria-hidden="true"><?= e(mb_substr((string) $project['title'], 0, 1)) ?></span>
                                <?php endif; ?>
                                <div>
                                    <a class="table-title" href="<?= e(url('admin/projects/' . (int) $project['id'] . '/edit')) ?>"><?= e((string) $project['title']) ?></a>
                                    <span class="table-sub mono">/<?= e((string) $project['slug']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td><?= e((string) ($project['category_name'] ?? '—')) ?></td>
                        <td><span class="badge badge-<?= e((string) $project['publish_status']) ?>"><?= e(status_label((string) $project['publish_status'])) ?></span></td>
                        <td><?= e((string) ($project['project_status'] ?? '—')) ?></td>
                        <td><?= (int) $project['featured'] === 1 ? '<span class="badge badge-featured">Featured</span>' : '—' ?></td>
                        <td class="nowrap"><?= e(format_date($project['updated_at'] ?? null, 'M j, Y')) ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/projects/' . (int) $project['id'] . '/edit')) ?>">Edit</a>
                                <a href="<?= e(preview_url('project', $project)) ?>" target="_blank" rel="noopener">View</a>
                                <form method="post" action="<?= e(url('admin/projects/' . (int) $project['id'] . '/delete')) ?>" data-confirm="Delete the project “<?= e((string) $project['title']) ?>”? This cannot be undone.">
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
