<?php
/**
 * @var array<string, mixed> $page
 * @var string $pageHtml
 * @var array<int, array<string, mixed>> $tags
 */
?>
<article class="doc-content">
    <header class="doc-header">
        <p class="eyebrow">Page <span class="eyebrow-sep">/</span> <?= e((string) $page['slug']) ?>.md</p>
        <h1 class="article-title"><?= e((string) $page['title']) ?></h1>
        <?php if (($page['excerpt'] ?? '') !== ''): ?>
            <p class="doc-subtitle"><?= e((string) $page['excerpt']) ?></p>
        <?php endif; ?>
        <div class="doc-meta">
            <?php if (($page['publish_status'] ?? '') !== 'published'): ?><span class="badge badge-draft">Draft preview</span><?php endif; ?>
            <span>Updated <?= e(format_date($page['updated_at'] ?? null, 'F j, Y')) ?></span>
        </div>
    </header>
    <div class="markdown markdown-rendered"><?= $pageHtml ?></div>
    <?php if ($tags !== []): ?>
        <footer class="doc-tags">
            <?php foreach ($tags as $tag): ?>
                <a class="tag-pill" href="<?= e(url('tags/' . rawurlencode((string) $tag['slug']))) ?>">#<?= e((string) $tag['name']) ?></a>
            <?php endforeach; ?>
        </footer>
    <?php endif; ?>
</article>
