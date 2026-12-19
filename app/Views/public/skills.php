<?php
/**
 * @var array<int, array<string, mixed>> $skills
 * @var array<string, array<int, array<string, mixed>>> $grouped
 */
?>
<header class="doc-header list-header">
    <p class="eyebrow">Skills <span class="eyebrow-sep">/</span> tools &amp; concepts</p>
    <h1 class="article-title">Skills</h1>
    <p class="doc-subtitle">Languages, frameworks, tools and concepts I have used in coursework and projects.</p>
</header>

<?php if ($skills === []): ?>
    <p class="empty-note">No skills have been published yet.</p>
<?php endif; ?>

<div class="skill-groups">
    <?php foreach ($grouped as $category => $items): ?>
        <section class="skill-group">
            <h2 class="skill-group-title"><?= e($category) ?></h2>
            <dl class="skill-list">
                <?php foreach ($items as $skill): ?>
                    <div class="skill-row" id="skill-<?= (int) $skill['id'] ?>">
                        <dt class="skill-name"><?= e((string) $skill['name']) ?></dt>
                        <dd class="skill-desc"><?= e((string) ($skill['description'] ?? '')) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
    <?php endforeach; ?>
</div>
