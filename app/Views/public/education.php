<?php
/**
 * @var array<int, array<string, mixed>> $entries
 */
?>
<header class="doc-header list-header">
    <p class="eyebrow">Education <span class="eyebrow-sep">/</span> academic background</p>
    <h1 class="article-title">Education</h1>
    <p class="doc-subtitle">Formal studies and the foundations behind my work in computing.</p>
</header>

<?php if ($entries === []): ?>
    <p class="empty-note">No education entries have been published yet.</p>
<?php endif; ?>

<div class="timeline">
    <?php foreach ($entries as $entry): ?>
        <article class="timeline-entry" id="education-<?= (int) $entry['id'] ?>">
            <header class="timeline-head">
                <?php if (($entry['start_date'] ?? '') !== '' || ($entry['end_date'] ?? '') !== ''): ?>
                    <p class="timeline-date"><?= e(date_range($entry['start_date'] ?? null, $entry['end_date'] ?? null, false)) ?></p>
                <?php endif; ?>
                <h2 class="entry-title"><?= e((string) $entry['degree']) ?></h2>
                <p class="timeline-org">
                    <?php if (($entry['institution'] ?? '') !== ''): ?>
                        <strong><?= e((string) $entry['institution']) ?></strong>
                    <?php else: ?>
                        <span class="muted-note">Institution details are kept private.</span>
                    <?php endif; ?>
                    <?php if (($entry['field_of_study'] ?? '') !== ''): ?><span class="timeline-loc"> · <?= e((string) $entry['field_of_study']) ?></span><?php endif; ?>
                    <?php if (($entry['location'] ?? '') !== ''): ?><span class="timeline-loc"> · <?= e((string) $entry['location']) ?></span><?php endif; ?>
                </p>
            </header>
            <div class="timeline-body">
                <?php if (($entry['description'] ?? '') !== ''): ?>
                    <div class="markdown markdown-rendered"><?= markdown((string) $entry['description']) ?></div>
                <?php endif; ?>
                <?php if (($entry['accomplishments'] ?? '') !== ''): ?>
                    <div class="sub-block">
                        <h3 class="sub-block-title">Coursework &amp; activities</h3>
                        <div class="markdown markdown-rendered"><?= markdown((string) $entry['accomplishments']) ?></div>
                    </div>
                <?php endif; ?>
                <?php if (($entry['additional_info'] ?? '') !== ''): ?>
                    <div class="sub-block">
                        <h3 class="sub-block-title">Additional information</h3>
                        <div class="markdown markdown-rendered"><?= markdown((string) $entry['additional_info']) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>
