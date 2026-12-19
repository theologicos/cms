<?php
/**
 * @var array<int, array<string, mixed>> $tags
 */
?>
<header class="doc-header list-header">
    <p class="eyebrow">Tags <span class="eyebrow-sep">/</span> index</p>
    <h1 class="article-title">Tags</h1>
    <p class="doc-subtitle">Browse projects and writing by topic.</p>
</header>

<?php if ($tags === []): ?>
    <p class="empty-note">No tags have been attached to published content yet.</p>
<?php else: ?>
    <ul class="tag-index">
        <?php foreach ($tags as $tag): ?>
            <li>
                <a href="<?= e(url('tags/' . rawurlencode((string) $tag['slug']))) ?>">
                    <span class="tag-hash">#</span><?= e((string) $tag['name']) ?>
                    <span class="tag-count"><?= (int) $tag['content_count'] ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
