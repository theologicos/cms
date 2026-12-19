<?php
/**
 * @var array<string, mixed>|null $home
 * @var string $homeHtml
 * @var array<int, array<string, mixed>> $projects
 * @var array<int, array<string, mixed>> $articles
 * @var array<int, array<string, mixed>> $experiences
 * @var array<int, array<string, mixed>> $skills
 * @var array<string, string> $settings
 */
$ownerName = $settings['owner_name'] ?? 'Theodore V. Adanza';
$ownerRole = $settings['owner_role'] ?? 'BS Computer Science student';
$ownerLocation = $settings['owner_location'] ?? '';
?>
<article class="doc-content home-intro">
    <header class="doc-header home-header">
        <p class="eyebrow">Portfolio <span class="eyebrow-sep">/</span> ~ / index</p>
        <h1 class="article-title"><?= e($home['title'] ?? $ownerName) ?></h1>
        <?php if ($ownerRole !== ''): ?>
            <p class="doc-subtitle"><?= e($ownerRole) ?><?= $ownerLocation !== '' ? ' · ' . e($ownerLocation) : '' ?></p>
        <?php endif; ?>
    </header>
    <?php if ($homeHtml !== ''): ?>
        <div class="markdown markdown-rendered"><?= $homeHtml ?></div>
    <?php else: ?>
        <div class="markdown markdown-rendered">
            <p>Welcome to my portfolio. I am a BS Computer Science student interested in web and backend development, knowledge management, Linux, and Catholic theology.</p>
        </div>
    <?php endif; ?>
    <div class="home-actions">
        <a class="text-link" href="<?= e(url('projects')) ?>">Browse projects <span aria-hidden="true">→</span></a>
        <a class="text-link" href="<?= e(url('writing')) ?>">Read writing <span aria-hidden="true">→</span></a>
        <a class="text-link" href="<?= e(url('about')) ?>">About me <span aria-hidden="true">→</span></a>
    </div>
</article>

<section class="home-section" aria-labelledby="home-projects-title">
    <div class="section-head">
        <h2 id="home-projects-title">Selected projects</h2>
        <a class="section-more" href="<?= e(url('projects')) ?>">All projects →</a>
    </div>
    <div class="index-list">
        <?php foreach ($projects as $i => $project): ?>
            <?php $tech = array_slice(decode_string_list($project['technologies'] ?? null), 0, 4); ?>
            <a class="index-row" href="<?= e(url('projects/' . rawurlencode((string) $project['slug']))) ?>">
                <span class="index-num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span class="index-main">
                    <span class="index-title"><?= e((string) $project['title']) ?></span>
                    <span class="index-desc"><?= e(excerpt((string) ($project['short_description'] ?? ''), 150)) ?></span>
                    <?php if ($tech !== []): ?>
                        <span class="index-meta"><?= e(implode(' · ', $tech)) ?></span>
                    <?php endif; ?>
                </span>
                <span class="index-side">
                    <?php if (($project['category_name'] ?? '') !== ''): ?><span class="meta-tag"><?= e((string) $project['category_name']) ?></span><?php endif; ?>
                    <?php if (($project['project_status'] ?? '') !== ''): ?><span class="status-text"><?= e((string) $project['project_status']) ?></span><?php endif; ?>
                </span>
            </a>
        <?php endforeach; ?>
        <?php if ($projects === []): ?><p class="empty-note">No projects have been published yet.</p><?php endif; ?>
    </div>
</section>

<section class="home-section" aria-labelledby="home-writing-title">
    <div class="section-head">
        <h2 id="home-writing-title">Recent writing</h2>
        <a class="section-more" href="<?= e(url('writing')) ?>">All writing →</a>
    </div>
    <div class="index-list">
        <?php foreach ($articles as $article): ?>
            <a class="index-row" href="<?= e(url('writing/' . rawurlencode((string) $article['slug']))) ?>">
                <span class="index-num"><?= e(format_date($article['published_at'] ?? null, 'm.d')) ?></span>
                <span class="index-main">
                    <span class="index-title"><?= e((string) $article['title']) ?></span>
                    <span class="index-desc"><?= e(excerpt((string) ($article['summary'] ?: $article['content']), 150)) ?></span>
                </span>
                <span class="index-side">
                    <span class="meta-tag"><?= e(format_date($article['published_at'] ?? null, 'Y')) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
        <?php if ($articles === []): ?><p class="empty-note">No articles have been published yet.</p><?php endif; ?>
    </div>
</section>

<?php if ($experiences !== []): ?>
<section class="home-section" aria-labelledby="home-experience-title">
    <div class="section-head">
        <h2 id="home-experience-title">Experience</h2>
        <a class="section-more" href="<?= e(url('experience')) ?>">Full experience →</a>
    </div>
    <div class="snapshot-list">
        <?php foreach ($experiences as $experience): ?>
            <div class="snapshot-row">
                <div class="snapshot-date"><?= e(date_range($experience['start_date'] ?? null, $experience['end_date'] ?? null, (bool) $experience['is_current'])) ?></div>
                <div class="snapshot-main">
                    <div class="snapshot-title"><?= e((string) $experience['role']) ?></div>
                    <div class="snapshot-org"><?= e((string) $experience['organization']) ?><?= ($experience['location'] ?? '') !== '' ? ' · ' . e((string) $experience['location']) : '' ?></div>
                    <?php if (($experience['description'] ?? '') !== ''): ?>
                        <p class="snapshot-desc"><?= e(excerpt((string) $experience['description'], 180)) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($skills !== []): ?>
<section class="home-section" aria-labelledby="home-skills-title">
    <div class="section-head">
        <h2 id="home-skills-title">Toolbox</h2>
        <a class="section-more" href="<?= e(url('skills')) ?>">All skills →</a>
    </div>
    <ul class="skill-chips">
        <?php foreach ($skills as $skill): ?>
            <li><span class="chip-name"><?= e((string) $skill['name']) ?></span><span class="chip-cat"><?= e((string) $skill['category']) ?></span></li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>
