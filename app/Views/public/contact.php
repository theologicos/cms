<?php
/**
 * @var string $contactHtml
 * @var array<int, array<string, mixed>> $links
 * @var array<string, string> $settings
 */
$ownerName = $settings['owner_name'] ?? 'Theodore V. Adanza';
$ownerRole = $settings['owner_role'] ?? '';
$ownerLocation = $settings['owner_location'] ?? '';
?>
<article class="doc-content contact-page">
    <header class="doc-header">
        <p class="eyebrow">Contact <span class="eyebrow-sep">/</span> get in touch</p>
        <h1 class="article-title">Contact</h1>
        <p class="doc-subtitle"><?= e($ownerName) ?><?= $ownerRole !== '' ? ' · ' . e($ownerRole) : '' ?><?= $ownerLocation !== '' ? ' · ' . e($ownerLocation) : '' ?></p>
    </header>

    <div class="markdown markdown-rendered"><?= $contactHtml ?></div>

    <section class="contact-links" aria-labelledby="contact-links-title">
        <h2 id="contact-links-title" class="section-subtitle">Channels</h2>
        <ul class="contact-list">
            <?php foreach ($links as $link): ?>
                <?php
                $url = (string) $link['url'];
                $label = (string) $link['label'];
                $handle = preg_replace('#^https?://(www\.)?#i', '', rtrim($url, '/')) ?? $url;
                $handle = preg_replace('#^mailto:#i', '', $handle) ?? $handle;
                ?>
                <li class="contact-item">
                    <span class="contact-label"><?= e($label) ?></span>
                    <a class="contact-value" href="<?= e($url) ?>"<?= is_external_url($url) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($handle) ?> <span aria-hidden="true">↗</span></a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if ($links === []): ?>
            <p class="empty-note">Contact links have not been published yet.</p>
        <?php endif; ?>
    </section>

    <p class="contact-note">Prefer asynchronous messages? Open an issue or discussion on GitHub, or connect on LinkedIn.</p>
</article>
