<?php
/**
 * @var array<int, array<string, mixed>> $articles
 * @var array<int, array<string, mixed>> $categories
 * @var array<int, array<string, mixed>> $tags
 * @var string $activeCategory
 * @var string $activeTag
 * @var string $activeTagName
 */
?>
<header class="doc-header list-header">
    <p class="eyebrow">Writing <span class="eyebrow-sep">/</span> notes &amp; essays</p>
    <h1 class="article-title">Writing</h1>
    <p class="doc-subtitle">Study notes, technical write-ups, and essays on faith and computing.</p>
</header>

<div class="filter-bar">
    <div class="filter-group">
        <span class="filter-label">Topic</span>
        <a class="filter-link<?= $activeCategory === '' && $activeTag === '' ? ' is-active' : '' ?>" href="<?= e(url('writing')) ?>">All</a>
        <?php foreach ($categories as $category): ?>
            <a class="filter-link<?= $activeCategory === $category['slug'] ? ' is-active' : '' ?>" href="<?= e(url('writing?category=' . rawurlencode((string) $category['slug']))) ?>"><?= e((string) $category['name']) ?></a>
        <?php endforeach; ?>
    </div>
    <?php if ($tags !== []): ?>
        <div class="filter-group">
            <span class="filter-label">Tags</span>
            <?php foreach (array_slice($tags, 0, 12) as $tag): ?>
                <a class="filter-link<?= $activeTag === $tag['slug'] ? ' is-active' : '' ?>" href="<?= e(url('writing?tag=' . rawurlencode((string) $tag['slug']))) ?>">#<?= e((string) $tag['name']) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if ($activeCategory !== '' || $activeTag !== ''): ?>
        <p class="filter-active">
            Showing <?= $activeCategory !== '' ? 'category “' . e($activeCategory) . '”' : '' ?><?= $activeCategory !== '' && $activeTag !== '' ? ' and ' : '' ?><?= $activeTag !== '' ? 'tag “' . e($activeTagName) . '”' : '' ?>.
            <a href="<?= e(url('writing')) ?>">Clear filters</a>
        </p>
    <?php endif; ?>
</div>

<div class="entry-list">
    <?php foreach ($articles as $article): ?>
        <article class="entry-row">
            <div class="entry-row-meta">
                <time class="entry-date" datetime="<?= e(format_date($article['published_at'] ?? null, 'Y-m-d')) ?>"><?= e(format_date($article['published_at'] ?? null, 'M j, Y')) ?></time>
                <span class="reading-time"><?= reading_minutes((string) $article['content']) ?> min</span>
            </div>
            <div class="entry-row-body">
                <h2 class="entry-title">
                    <a href="<?= e(url('writing/' . rawurlencode((string) $article['slug']))) ?>"><?= e((string) $article['title']) ?></a>
                    <?php if ((int) ($article['featured'] ?? 0) === 1): ?><span class="badge badge-featured">Featured</span><?php endif; ?>
                </h2>
                <p class="entry-summary"><?= e(excerpt((string) (($article['summary'] ?? '') !== '' ? $article['summary'] : $article['content']), 230)) ?></p>
                <div class="entry-foot">
                    <?php if (($article['category_name'] ?? '') !== ''): ?><span class="meta-tag"><?= e((string) $article['category_name']) ?></span><?php endif; ?>
                    <?php foreach (($article['tags'] ?? []) as $tag): ?>
                        <a class="tag-pill" href="<?= e(url('tags/' . rawurlencode((string) $tag['slug']))) ?>">#<?= e((string) $tag['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php if ($articles === []): ?>
    <p class="empty-note">No articles match this filter yet. <a href="<?= e(url('writing')) ?>">View all writing</a>.</p>
<?php endif; ?>
