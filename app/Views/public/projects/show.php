<?php
/**
 * @var array<string, mixed> $project
 * @var string $projectHtml
 * @var array<int, string> $technologies
 * @var array<int, string> $gallery
 * @var array<int, array<string, mixed>> $tags
 */
$status = (string) ($project['project_status'] ?? '');
?>
<article class="doc-content project-detail">
    <header class="doc-header detail-header">
        <p class="eyebrow">Project <span class="eyebrow-sep">/</span> <?= e((string) $project['slug']) ?></p>
        <h1 class="article-title"><?= e((string) $project['title']) ?></h1>
        <?php if (($project['short_description'] ?? '') !== ''): ?>
            <p class="doc-subtitle"><?= e((string) $project['short_description']) ?></p>
        <?php endif; ?>
        <div class="doc-meta">
            <?php if (($project['publish_status'] ?? '') !== 'published'): ?><span class="badge badge-draft">Draft preview</span><?php endif; ?>
            <?php if (($project['category_name'] ?? '') !== ''): ?>
                <a class="meta-tag" href="<?= e(url('categories/' . rawurlencode((string) $project['category_slug']))) ?>"><?= e((string) $project['category_name']) ?></a>
            <?php endif; ?>
            <?php if ($status !== ''): ?><span class="status-text"><?= e($status) ?></span><?php endif; ?>
            <?php if (($project['project_date'] ?? '') !== ''): ?><span class="meta-date"><?= e(format_date((string) $project['project_date'], 'F Y')) ?></span><?php endif; ?>
        </div>
    </header>

    <?php if ($technologies !== []): ?>
        <dl class="fact-list">
            <div class="fact-row">
                <dt>Stack</dt>
                <dd><?= e(implode(', ', $technologies)) ?></dd>
            </div>
            <?php if (($project['repo_url'] ?? '') !== '' || ($project['live_url'] ?? '') !== ''): ?>
                <div class="fact-row">
                    <dt>Links</dt>
                    <dd class="fact-links">
                        <?php if (($project['repo_url'] ?? '') !== ''): ?>
                            <a href="<?= e((string) $project['repo_url']) ?>" target="_blank" rel="noopener noreferrer">Repository ↗</a>
                        <?php endif; ?>
                        <?php if (($project['live_url'] ?? '') !== ''): ?>
                            <a href="<?= e((string) $project['live_url']) ?>" target="_blank" rel="noopener noreferrer">Live site ↗</a>
                        <?php endif; ?>
                    </dd>
                </div>
            <?php endif; ?>
            <?php if (($project['cover_image'] ?? '') !== ''): ?>
                <div class="fact-row">
                    <dt>Preview</dt>
                    <dd><a href="<?= e(media_url($project['cover_image'])) ?>" target="_blank" rel="noopener">Open cover image ↗</a></dd>
                </div>
            <?php endif; ?>
        </dl>
    <?php endif; ?>

    <?php if (($project['cover_image'] ?? '') !== ''): ?>
        <figure class="cover-figure">
            <img src="<?= e(media_url($project['cover_image'])) ?>" alt="<?= e((string) $project['title']) ?> cover image" loading="eager">
        </figure>
    <?php endif; ?>

    <div class="markdown markdown-rendered"><?= $projectHtml ?></div>

    <?php if ($gallery !== []): ?>
        <section class="gallery-section" aria-labelledby="gallery-title">
            <h2 id="gallery-title" class="section-subtitle">Gallery</h2>
            <div class="gallery-grid">
                <?php foreach ($gallery as $index => $image): ?>
                    <a class="gallery-item" href="<?= e(media_url($image)) ?>" target="_blank" rel="noopener">
                        <img src="<?= e(media_url($image)) ?>" alt="<?= e((string) $project['title']) ?> screenshot <?= (int) $index + 1 ?>" loading="lazy">
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($tags !== []): ?>
        <footer class="doc-tags">
            <?php foreach ($tags as $tag): ?>
                <a class="tag-pill" href="<?= e(url('tags/' . rawurlencode((string) $tag['slug']))) ?>">#<?= e((string) $tag['name']) ?></a>
            <?php endforeach; ?>
        </footer>
    <?php endif; ?>
</article>
