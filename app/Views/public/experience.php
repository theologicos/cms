<?php
/**
 * @var array<int, array<string, mixed>> $experiences
 */
?>
<header class="doc-header list-header">
    <p class="eyebrow">Experience <span class="eyebrow-sep">/</span> work &amp; internship</p>
    <h1 class="article-title">Experience</h1>
    <p class="doc-subtitle">Practical work, internship responsibilities, and the systems delivered along the way.</p>
</header>

<?php if ($experiences === []): ?>
    <p class="empty-note">No experience entries have been published yet.</p>
<?php endif; ?>

<div class="timeline">
    <?php foreach ($experiences as $experience): ?>
        <article class="timeline-entry" id="experience-<?= (int) $experience['id'] ?>">
            <header class="timeline-head">
                <?php
                $startLabel = !empty($experience['start_date']) ? format_date((string) $experience['start_date'], 'M j, Y') : '';
                $endLabel = !empty($experience['is_current']) ? 'Present' : (!empty($experience['end_date']) ? format_date((string) $experience['end_date'], 'M j, Y') : '');
                $rangeLabel = $startLabel !== '' && $endLabel !== '' ? $startLabel . ' – ' . $endLabel : ($startLabel !== '' ? $startLabel : $endLabel);
                ?>
                <?php if ($rangeLabel !== ''): ?><p class="timeline-date"><?= e($rangeLabel) ?></p><?php endif; ?>
                <h2 class="entry-title"><?= e((string) $experience['role']) ?></h2>
                <p class="timeline-org">
                    <strong><?= e((string) $experience['organization']) ?></strong>
                    <?php if (($experience['location'] ?? '') !== ''): ?><span class="timeline-loc"> · <?= e((string) $experience['location']) ?></span><?php endif; ?>
                </p>
            </header>
            <div class="timeline-body">
                <?php if (($experience['description'] ?? '') !== ''): ?>
                    <div class="markdown markdown-rendered"><?= markdown((string) $experience['description']) ?></div>
                <?php endif; ?>
                <?php if (($experience['responsibilities'] ?? '') !== ''): ?>
                    <div class="sub-block">
                        <h3 class="sub-block-title">Responsibilities</h3>
                        <div class="markdown markdown-rendered"><?= markdown((string) $experience['responsibilities']) ?></div>
                    </div>
                <?php endif; ?>
                <?php if (($experience['accomplishments'] ?? '') !== ''): ?>
                    <div class="sub-block">
                        <h3 class="sub-block-title">Selected contributions</h3>
                        <div class="markdown markdown-rendered"><?= markdown((string) $experience['accomplishments']) ?></div>
                    </div>
                <?php endif; ?>
                <?php $links = decode_links($experience['links'] ?? null); ?>
                <?php if ($links !== []): ?>
                    <p class="timeline-links">
                        <?php foreach ($links as $link): ?>
                            <a class="text-link" href="<?= e($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($link['label']) ?> ↗</a>
                        <?php endforeach; ?>
                    </p>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>
