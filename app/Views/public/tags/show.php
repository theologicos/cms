<?php
/**
 * @var array<string, mixed> $tag
 * @var array<int, array<string, mixed>> $projects
 * @var array<int, array<string, mixed>> $articles
 */
?>
<header class="doc-header list-header">
    <p class="eyebrow">Tag <span class="eyebrow-sep">/</span> #<?= e((string) $tag['name']) ?></p>
    <h1 class="article-title">#<?= e((string) $tag['name']) ?></h1>
    <p class="doc-subtitle"><?= count($projects) + count($articles) ?> published <?= count($projects) + count($articles) === 1 ? 'entry' : 'entries' ?> with this tag.</p>
</header>

<?php if ($projects !== []): ?>
    <section class="tag-section">
        <h2 class="section-subtitle">Projects</h2>
        <div class="entry-list">
            <?php foreach ($projects as $project): ?>
                <article class="entry-row">
                    <div class="entry-row-meta">
                        <span class="entry-date"><?= e(format_date($project['project_date'] ?? null, 'M Y')) ?></span>
                        <?php if (($project['project_status'] ?? '') !== ''): ?><span class="status-text"><?= e((string) $project['project_status']) ?></span><?php endif; ?>
                    </div>
                    <div class="entry-row-body">
                        <h3 class="entry-title"><a href="<?= e(url('projects/' . rawurlencode((string) $project['slug']))) ?>"><?= e((string) $project['title']) ?></a></h3>
                        <p class="entry-summary"><?= e(excerpt((string) ($project['short_description'] ?? $project['description'] ?? ''), 200)) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($articles !== []): ?>
    <section class="tag-section">
        <h2 class="section-subtitle">Writing</h2>
        <div class="entry-list">
            <?php foreach ($articles as $article): ?>
                <article class="entry-row">
                    <div class="entry-row-meta">
                        <time class="entry-date"><?= e(format_date($article['published_at'] ?? null, 'M j, Y')) ?></time>
                        <span class="reading-time"><?= reading_minutes((string) $article['content']) ?> min</span>
                    </div>
                    <div class="entry-row-body">
                        <h3 class="entry-title"><a href="<?= e(url('writing/' . rawurlencode((string) $article['slug']))) ?>"><?= e((string) $article['title']) ?></a></h3>
                        <p class="entry-summary"><?= e(excerpt((string) (($article['summary'] ?? '') !== '' ? $article['summary'] : $article['content']), 200)) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($projects === [] && $articles === []): ?>
    <p class="empty-note">Nothing has been published with this tag yet.</p>
<?php endif; ?>

<p class="back-link-row"><a class="text-link" href="<?= e(url('tags')) ?>">← All tags</a></p>
