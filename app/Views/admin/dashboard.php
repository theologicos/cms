<?php
/**
 * @var array<string, int> $counts
 * @var array<int, array<string, mixed>> $recentProjects
 * @var array<int, array<string, mixed>> $recentArticles
 * @var array<int, array<string, mixed>> $recentPages
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">Overview</p>
        <h1>Dashboard</h1>
        <p class="page-desc">Everything published on the portfolio, and recent edits across content types.</p>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('admin/articles/create')) ?>">New article</a>
        <a class="btn btn-primary" href="<?= e(url('admin/projects/create')) ?>">New project</a>
    </div>
</div>

<div class="stat-grid">
    <a class="stat-card" href="<?= e(url('admin/projects')) ?>">
        <span class="stat-label">Projects</span>
        <span class="stat-value"><?= (int) $counts['projects'] ?></span>
        <span class="stat-meta"><?= (int) $counts['projects_published'] ?> published</span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/articles')) ?>">
        <span class="stat-label">Writing</span>
        <span class="stat-value"><?= (int) $counts['articles'] ?></span>
        <span class="stat-meta"><?= (int) $counts['articles_published'] ?> published</span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/pages')) ?>">
        <span class="stat-label">Pages</span>
        <span class="stat-value"><?= (int) $counts['pages'] ?></span>
        <span class="stat-meta"><?= (int) $counts['pages_published'] ?> published</span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/experiences')) ?>">
        <span class="stat-label">Experience</span>
        <span class="stat-value"><?= (int) $counts['experiences'] ?></span>
        <span class="stat-meta">entries</span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/education')) ?>">
        <span class="stat-label">Education</span>
        <span class="stat-value"><?= (int) $counts['education'] ?></span>
        <span class="stat-meta">entries</span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/skills')) ?>">
        <span class="stat-label">Skills</span>
        <span class="stat-value"><?= (int) $counts['skills'] ?></span>
        <span class="stat-meta">listed</span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/media')) ?>">
        <span class="stat-label">Media</span>
        <span class="stat-value"><?= (int) $counts['media'] ?></span>
        <span class="stat-meta">images</span>
    </a>
    <a class="stat-card" href="<?= e(url('admin/tags')) ?>">
        <span class="stat-label">Tags &amp; users</span>
        <span class="stat-value"><?= (int) $counts['tags'] ?> <small>/ <?= (int) $counts['users'] ?></small></span>
        <span class="stat-meta">tags / accounts</span>
    </a>
</div>

<div class="dashboard-grid">
    <section class="panel">
        <div class="panel-head">
            <h2>Recent projects</h2>
            <a class="panel-more" href="<?= e(url('admin/projects')) ?>">View all →</a>
        </div>
        <?php if ($recentProjects === []): ?>
            <p class="empty-note">No projects yet. <a href="<?= e(url('admin/projects/create')) ?>">Create the first one</a>.</p>
        <?php else: ?>
            <ul class="recent-list">
                <?php foreach ($recentProjects as $item): ?>
                    <li>
                        <a class="recent-title" href="<?= e(url('admin/projects/' . (int) $item['id'] . '/edit')) ?>"><?= e((string) $item['title']) ?></a>
                        <span class="recent-meta">
                            <span class="badge badge-<?= e((string) $item['publish_status']) ?>"><?= e(status_label((string) $item['publish_status'])) ?></span>
                            <span><?= e(format_date($item['updated_at'] ?? null, 'M j, Y')) ?></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Recent writing</h2>
            <a class="panel-more" href="<?= e(url('admin/articles')) ?>">View all →</a>
        </div>
        <?php if ($recentArticles === []): ?>
            <p class="empty-note">No articles yet. <a href="<?= e(url('admin/articles/create')) ?>">Write the first one</a>.</p>
        <?php else: ?>
            <ul class="recent-list">
                <?php foreach ($recentArticles as $item): ?>
                    <li>
                        <a class="recent-title" href="<?= e(url('admin/articles/' . (int) $item['id'] . '/edit')) ?>"><?= e((string) $item['title']) ?></a>
                        <span class="recent-meta">
                            <span class="badge badge-<?= e((string) $item['publish_status']) ?>"><?= e(status_label((string) $item['publish_status'])) ?></span>
                            <span><?= e(format_date($item['updated_at'] ?? null, 'M j, Y')) ?></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Pages</h2>
            <a class="panel-more" href="<?= e(url('admin/pages')) ?>">View all →</a>
        </div>
        <?php if ($recentPages === []): ?>
            <p class="empty-note">No pages yet.</p>
        <?php else: ?>
            <ul class="recent-list">
                <?php foreach ($recentPages as $item): ?>
                    <li>
                        <a class="recent-title" href="<?= e(url('admin/pages/' . (int) $item['id'] . '/edit')) ?>"><?= e((string) $item['title']) ?></a>
                        <span class="recent-meta">
                            <span class="badge badge-<?= e((string) $item['publish_status']) ?>"><?= e(status_label((string) $item['publish_status'])) ?></span>
                            <span class="mono">/<?= e((string) $item['slug']) ?></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Quick actions</h2>
        </div>
        <div class="quick-links">
            <a href="<?= e(url('admin/projects/create')) ?>">Add a project</a>
            <a href="<?= e(url('admin/articles/create')) ?>">Write an article</a>
            <a href="<?= e(url('admin/media')) ?>">Upload images</a>
            <a href="<?= e(url('admin/settings')) ?>">Edit site settings</a>
            <a href="<?= e(url('')) ?>" target="_blank" rel="noopener">Open public website ↗</a>
        </div>
    </section>
</div>
