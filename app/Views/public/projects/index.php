<?php
/**
 * @var array<int, array<string, mixed>> $projects
 * @var array<string, mixed>|null $featured
 * @var array<int, array<string, mixed>> $rest
 * @var array<int, array<string, mixed>> $categories
 * @var array<int, array<string, mixed>> $tags
 * @var string $activeCategory
 * @var string $activeTag
 * @var string $activeTagName
 */
$featuredTech = $featured ? decode_string_list($featured['technologies'] ?? null) : [];
?>
<header class="doc-header list-header">
    <p class="eyebrow">Directory <span class="eyebrow-sep">/</span> projects</p>
    <h1 class="article-title">Projects</h1>
    <p class="doc-subtitle">Web systems, tools and personal infrastructure I have designed and built.</p>
</header>

<div class="filter-bar">
    <div class="filter-group">
        <span class="filter-label">Category</span>
        <a class="filter-link<?= $activeCategory === '' && $activeTag === '' ? ' is-active' : '' ?>" href="<?= e(url('projects')) ?>">All</a>
        <?php foreach ($categories as $category): ?>
            <a class="filter-link<?= $activeCategory === $category['slug'] ? ' is-active' : '' ?>" href="<?= e(url('projects?category=' . rawurlencode((string) $category['slug']))) ?>"><?= e((string) $category['name']) ?></a>
        <?php endforeach; ?>
    </div>
    <?php if ($tags !== []): ?>
        <div class="filter-group">
            <span class="filter-label">Tags</span>
            <?php foreach (array_slice($tags, 0, 10) as $tag): ?>
                <a class="filter-link<?= $activeTag === $tag['slug'] ? ' is-active' : '' ?>" href="<?= e(url('projects?tag=' . rawurlencode((string) $tag['slug']))) ?>">#<?= e((string) $tag['name']) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if ($activeCategory !== '' || $activeTag !== ''): ?>
        <p class="filter-active">
            Showing <?= $activeCategory !== '' ? 'category “' . e($activeCategory) . '”' : '' ?><?= $activeCategory !== '' && $activeTag !== '' ? ' and ' : '' ?><?= $activeTag !== '' ? 'tag “' . e($activeTagName) . '”' : '' ?>.
            <a href="<?= e(url('projects')) ?>">Clear filters</a>
        </p>
    <?php endif; ?>
</div>

<?php if ($featured): ?>
    <article class="featured-entry">
        <div class="featured-body">
            <div class="entry-kicker">
                <span class="badge badge-featured">Featured</span>
                <?php if (($featured['category_name'] ?? '') !== ''): ?><span class="meta-tag"><?= e((string) $featured['category_name']) ?></span><?php endif; ?>
                <?php if (($featured['project_status'] ?? '') !== ''): ?><span class="status-text"><?= e((string) $featured['project_status']) ?></span><?php endif; ?>
            </div>
            <h2 class="entry-title"><a href="<?= e(url('projects/' . rawurlencode((string) $featured['slug']))) ?>"><?= e((string) $featured['title']) ?></a></h2>
            <p class="entry-summary"><?= e(excerpt((string) ($featured['short_description'] ?? $featured['description'] ?? ''), 260)) ?></p>
            <?php if ($featuredTech !== []): ?>
                <p class="entry-tech"><?= e(implode(' · ', $featuredTech)) ?></p>
            <?php endif; ?>
            <div class="entry-actions">
                <a class="text-link" href="<?= e(url('projects/' . rawurlencode((string) $featured['slug']))) ?>">Read case notes <span aria-hidden="true">→</span></a>
                <?php if (($featured['repo_url'] ?? '') !== ''): ?><a class="text-link muted" href="<?= e((string) $featured['repo_url']) ?>" target="_blank" rel="noopener noreferrer">Repository ↗</a><?php endif; ?>
                <?php if (($featured['live_url'] ?? '') !== ''): ?><a class="text-link muted" href="<?= e((string) $featured['live_url']) ?>" target="_blank" rel="noopener noreferrer">Live site ↗</a><?php endif; ?>
            </div>
        </div>
        <?php if (($featured['cover_image'] ?? '') !== ''): ?>
            <a class="featured-thumb" href="<?= e(url('projects/' . rawurlencode((string) $featured['slug']))) ?>">
                <img src="<?= e(media_url($featured['cover_image'])) ?>" alt="<?= e((string) $featured['title']) ?>" loading="lazy">
            </a>
        <?php endif; ?>
    </article>
<?php endif; ?>

<div class="entry-list">
    <?php foreach ($rest as $project): ?>
        <?php $tech = array_slice(decode_string_list($project['technologies'] ?? null), 0, 5); ?>
        <article class="entry-row">
            <div class="entry-row-meta">
                <span class="entry-date"><?= e(format_date($project['project_date'] ?? null, 'M Y')) ?></span>
                <?php if (($project['project_status'] ?? '') !== ''): ?><span class="status-text"><?= e((string) $project['project_status']) ?></span><?php endif; ?>
            </div>
            <div class="entry-row-body">
                <h2 class="entry-title"><a href="<?= e(url('projects/' . rawurlencode((string) $project['slug']))) ?>"><?= e((string) $project['title']) ?></a></h2>
                <p class="entry-summary"><?= e(excerpt((string) ($project['short_description'] ?? $project['description'] ?? ''), 220)) ?></p>
                <div class="entry-foot">
                    <?php if (($project['category_name'] ?? '') !== ''): ?><span class="meta-tag"><?= e((string) $project['category_name']) ?></span><?php endif; ?>
                    <?php if ($tech !== []): ?><span class="entry-tech"><?= e(implode(' · ', $tech)) ?></span><?php endif; ?>
                    <?php foreach (($project['tags'] ?? []) as $tag): ?>
                        <a class="tag-pill" href="<?= e(url('tags/' . rawurlencode((string) $tag['slug']))) ?>">#<?= e((string) $tag['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php if ($rest === [] && $featured === null): ?>
    <p class="empty-note">No projects match this filter yet. <a href="<?= e(url('projects')) ?>">View all projects</a>.</p>
<?php endif; ?>
