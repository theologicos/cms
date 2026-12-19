<?php
/**
 * @var array<string, mixed> $article
 * @var string $articleHtml
 * @var array<int, array<string, mixed>> $tags
 */
?>
<article class="doc-content article-detail">
    <header class="doc-header detail-header">
        <p class="eyebrow">Writing <span class="eyebrow-sep">/</span> <?= e((string) $article['slug']) ?></p>
        <h1 class="article-title"><?= e((string) $article['title']) ?></h1>
        <?php if (($article['summary'] ?? '') !== ''): ?>
            <p class="doc-subtitle"><?= e((string) $article['summary']) ?></p>
        <?php endif; ?>
        <div class="doc-meta">
            <?php if (($article['publish_status'] ?? '') !== 'published'): ?><span class="badge badge-draft">Draft preview</span><?php endif; ?>
            <?php if (($article['published_at'] ?? '') !== ''): ?>
                <time datetime="<?= e(format_date($article['published_at'], 'Y-m-d')) ?>"><?= e(format_date($article['published_at'], 'F j, Y')) ?></time>
            <?php endif; ?>
            <span><?= reading_minutes((string) $article['content']) ?> min read</span>
            <?php if (($article['category_name'] ?? '') !== ''): ?>
                <a class="meta-tag" href="<?= e(url('writing?category=' . rawurlencode((string) $article['category_slug']))) ?>"><?= e((string) $article['category_name']) ?></a>
            <?php endif; ?>
        </div>
    </header>

    <div class="markdown markdown-rendered"><?= $articleHtml ?></div>

    <?php if ($tags !== []): ?>
        <footer class="doc-tags">
            <?php foreach ($tags as $tag): ?>
                <a class="tag-pill" href="<?= e(url('tags/' . rawurlencode((string) $tag['slug']))) ?>">#<?= e((string) $tag['name']) ?></a>
            <?php endforeach; ?>
        </footer>
    <?php endif; ?>
</article>
