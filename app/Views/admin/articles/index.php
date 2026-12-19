<?php
/**
 * @var array<int, array<string, mixed>> $articles
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Content</p>
        <h1>Writing</h1>
        <p class="page-desc">Articles, notes and essays published under <code>/writing</code>.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/articles/create')) ?>">New article</a>
    </div>
</div>

<?php if ($articles === []): ?>
    <div class="panel empty-panel">
        <p class="empty-note">No articles yet. <a href="<?= e(url('admin/articles/create')) ?>">Write the first article</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Published</th>
                    <th>Updated</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <tr>
                        <td>
                            <div class="table-media">
                                <?php if (($article['cover_image'] ?? '') !== ''): ?>
                                    <img src="<?= e(media_url($article['cover_image'])) ?>" alt="" class="table-thumb" loading="lazy">
                                <?php else: ?>
                                    <span class="table-thumb table-thumb-placeholder" aria-hidden="true"><?= e(mb_substr((string) $article['title'], 0, 1)) ?></span>
                                <?php endif; ?>
                                <div>
                                    <a class="table-title" href="<?= e(url('admin/articles/' . (int) $article['id'] . '/edit')) ?>"><?= e((string) $article['title']) ?></a>
                                    <span class="table-sub mono">/<?= e((string) $article['slug']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td><?= e((string) ($article['category_name'] ?? '—')) ?></td>
                        <td><span class="badge badge-<?= e((string) $article['publish_status']) ?>"><?= e(status_label((string) $article['publish_status'])) ?></span></td>
                        <td><?= (int) $article['featured'] === 1 ? '<span class="badge badge-featured">Featured</span>' : '—' ?></td>
                        <td class="nowrap"><?= e(format_date($article['published_at'] ?? null, 'M j, Y')) ?: '—' ?></td>
                        <td class="nowrap"><?= e(format_date($article['updated_at'] ?? null, 'M j, Y')) ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= e(url('admin/articles/' . (int) $article['id'] . '/edit')) ?>">Edit</a>
                                <a href="<?= e(preview_url('article', $article)) ?>" target="_blank" rel="noopener">View</a>
                                <form method="post" action="<?= e(url('admin/articles/' . (int) $article['id'] . '/delete')) ?>" data-confirm="Delete the article “<?= e((string) $article['title']) ?>”? This cannot be undone.">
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
