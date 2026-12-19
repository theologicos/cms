<?php
/**
 * Public layout.
 *
 * @var string $content
 * @var string $title
 * @var string $metaDescription
 * @var array<int, array<string, mixed>> $explorer
 * @var array<string, string> $settings
 * @var array<int, array<string, mixed>> $socialLinks
 * @var array<int, array{id: string, text: string, level: int}> $toc
 * @var array<int, array<string, mixed>> $related
 * @var string $relatedTitle
 * @var array<int, array<string, mixed>> $backlinks
 * @var array<int, array{label: string, url: string}> $breadcrumbs
 * @var int $readingTime
 * @var string $pageClass
 * @var bool $noIndex
 */
$siteTitle = $settings['site_title'] ?? 'theologicos';
$siteTagline = $settings['site_tagline'] ?? '';
$ownerName = $settings['owner_name'] ?? 'Theodore V. Adanza';
$footerText = $settings['footer_text'] ?? ('© ' . date('Y') . ' ' . $ownerName . '. All rights reserved.');
$hasToc = !empty($toc);
$hasRelated = !empty($related);
$hasBacklinks = !empty($backlinks);
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <?php if (!empty($noIndex)): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <meta name="color-scheme" content="light dark">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:type" content="website">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='4' fill='%23241f1a'/%3E%3Ctext x='16' y='23' font-family='Georgia,serif' font-size='19' fill='%23f7f2e8' text-anchor='middle'%3Et%3C/text%3E%3C/svg%3E">
    <script>
        // Apply the saved theme before first paint to avoid a flash.
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (t !== 'light' && t !== 'dark') {
                    t = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="<?= e($pageClass) ?>" data-search-url="<?= e(url('api/search')) ?>">
<a class="skip-link" href="#main-content">Skip to content</a>

<div class="mobile-header">
    <button type="button" class="icon-button" id="mobile-explorer-toggle" aria-label="Open navigation" aria-expanded="false" aria-controls="sidebar-left">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
    </button>
    <a class="mobile-site-title" href="<?= e(url('')) ?>"><?= e($siteTitle) ?></a>
    <button type="button" class="icon-button" data-search-open aria-label="Search">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="16" y1="16" x2="21" y2="21"/></svg>
    </button>
</div>

<div class="sidebar-overlay" id="sidebar-overlay" hidden></div>

<div class="page" id="top">
    <!-- Left sidebar: identity, search, explorer -->
    <aside class="sidebar sidebar-left" id="sidebar-left" aria-label="Site navigation">
        <div class="sidebar-scroll">
            <div class="sidebar-top">
                <h2 class="page-title">
                    <a href="<?= e(url('')) ?>"><?= e($siteTitle) ?></a>
                </h2>
                <?php if ($siteTagline !== ''): ?><p class="site-tagline"><?= e($siteTagline) ?></p><?php endif; ?>
            </div>

            <div class="sidebar-controls">
                <button type="button" class="search-trigger" data-search-open aria-label="Search (Ctrl+K)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="16" y1="16" x2="21" y2="21"/></svg>
                    <span>Search</span>
                    <kbd>Ctrl K</kbd>
                </button>
                <button type="button" class="icon-button theme-toggle" id="theme-toggle" aria-label="Toggle dark mode" title="Toggle dark mode">
                    <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/><line x1="4.9" y1="4.9" x2="7" y2="7"/><line x1="17" y1="17" x2="19.1" y2="19.1"/><line x1="4.9" y1="19.1" x2="7" y2="17"/><line x1="17" y1="7" x2="19.1" y2="4.9"/></svg>
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                </button>
                <button type="button" class="icon-button reader-toggle" id="reader-toggle" aria-label="Toggle reader mode" title="Reader mode">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h7a3 3 0 0 1 3 3v13a2.5 2.5 0 0 0-2.5-2.5H2z"/><path d="M22 4h-7a3 3 0 0 0-3 3v13a2.5 2.5 0 0 1 2.5-2.5H22z"/></svg>
                </button>
            </div>

            <nav class="explorer" aria-label="Explorer">
                <div class="explorer-head">
                    <span class="explorer-title">ls</span>
                    <span class="explorer-path">~/<?= e(trim(current_path(), '/')) ?></span>
                </div>
                <ul class="explorer-list">
                    <?php foreach ($explorer as $item): ?>
                        <?php $children = $item['children'] ?? []; $isOpen = !empty($item['open']) || !empty($item['active']); ?>
                        <li class="explorer-item<?= !empty($item['active']) ? ' is-active' : '' ?><?= $children !== [] ? ' has-children' : '' ?>">
                            <?php if ($children !== []): ?>
                                <div class="explorer-row">
                                    <button type="button" class="explorer-caret" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>" aria-label="Toggle <?= e((string) $item['label']) ?> children">
                                        <svg width="10" height="10" viewBox="0 0 10 10" aria-hidden="true"><path d="M3 1.5 7 5 3 8.5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                    <a class="explorer-link explorer-folder" href="<?= e((string) $item['url']) ?>">
                                        <span class="explorer-folder-icon" aria-hidden="true">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                        </span>
                                        <?= e((string) $item['label']) ?><span class="explorer-slash">/</span>
                                    </a>
                                </div>
                                <ul class="explorer-children"<?= $isOpen ? '' : ' hidden' ?>>
                                    <?php foreach ($children as $child): ?>
                                        <li class="explorer-child<?= !empty($child['active']) ? ' is-active' : '' ?>">
                                            <a class="explorer-link" href="<?= e((string) $child['url']) ?>"><?= e((string) $child['label']) ?></a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <a class="explorer-link" href="<?= e((string) $item['url']) ?>">
                                    <span class="explorer-file-dot" aria-hidden="true"></span><?= e((string) $item['label']) ?>
                                </a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="sidebar-bottom">
                <div class="sidebar-social">
                    <?php foreach ($socialLinks as $link): ?>
                        <a href="<?= e((string) $link['url']) ?>"<?= is_external_url((string) $link['url']) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e((string) $link['label']) ?></a>
                    <?php endforeach; ?>
                </div>
                <p class="sidebar-copy"><?= e($footerText) ?></p>
            </div>
        </div>
    </aside>

    <!-- Center column -->
    <main class="center" id="main-content">
        <?php if ($breadcrumbs !== []): ?>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="<?= e(url('')) ?>">~</a>
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <span class="crumb-sep">/</span>
                    <?php if (!empty($crumb['url']) && $crumb !== end($breadcrumbs)): ?>
                        <a href="<?= e((string) $crumb['url']) ?>"><?= e((string) $crumb['label']) ?></a>
                    <?php else: ?>
                        <span class="crumb-current"><?= e((string) $crumb['label']) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php else: ?>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <span class="crumb-current">~</span>
                <span class="crumb-sep">/</span>
                <span class="crumb-current">index</span>
            </nav>
        <?php endif; ?>

        <div class="center-inner">
            <?= $content ?>
        </div>

        <footer class="center-footer">
            <div class="footer-line">
                <span><?= e($footerText) ?></span>
                <span class="footer-meta">Built with native PHP &amp; PDO</span>
            </div>
            <div class="footer-links">
                <?php foreach ($socialLinks as $link): ?>
                    <a href="<?= e((string) $link['url']) ?>"<?= is_external_url((string) $link['url']) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e((string) $link['label']) ?></a>
                <?php endforeach; ?>
                <?php if (\App\Core\Auth::check()): ?>
                    <a href="<?= e(url('admin')) ?>">admin</a>
                <?php endif; ?>
            </div>
        </footer>
    </main>

    <!-- Right sidebar: table of contents, related content, backlinks -->
    <aside class="sidebar sidebar-right" aria-label="On this page">
        <div class="sidebar-scroll">
            <?php if ($hasToc): ?>
                <section class="side-block toc-block">
                    <h3 class="side-title">Table of contents</h3>
                    <ul class="toc-list">
                        <?php foreach ($toc as $entry): ?>
                            <li class="toc-item toc-level-<?= (int) $entry['level'] ?>">
                                <a href="#<?= e((string) $entry['id']) ?>" data-toc-link="<?= e((string) $entry['id']) ?>"><?= e((string) $entry['text']) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>

            <?php if ($hasRelated): ?>
                <section class="side-block related-block">
                    <h3 class="side-title"><?= e($relatedTitle) ?></h3>
                    <ul class="side-list">
                        <?php foreach ($related as $item): ?>
                            <?php
                            $href = isset($item['repo_url']) || array_key_exists('project_status', $item)
                                ? url('projects/' . rawurlencode((string) $item['slug']))
                                : url('writing/' . rawurlencode((string) $item['slug']));
                            $meta = isset($item['project_status']) && $item['project_status'] ? (string) $item['project_status'] : format_date($item['published_at'] ?? null);
                            ?>
                            <li>
                                <a href="<?= e($href) ?>"><?= e((string) $item['title']) ?></a>
                                <?php if ($meta !== ''): ?><span class="side-meta"><?= e($meta) ?></span><?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>

            <?php if ($hasBacklinks): ?>
                <section class="side-block backlinks-block">
                    <h3 class="side-title">Backlinks</h3>
                    <ul class="side-list">
                        <?php foreach ($backlinks as $item): ?>
                            <li>
                                <a href="<?= e((string) $item['url']) ?>"><?= e((string) $item['label']) ?></a>
                                <?php if (!empty($item['note'])): ?><span class="side-note"><?= e((string) $item['note']) ?></span><?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>

            <?php if (!$hasToc && !$hasRelated && !$hasBacklinks): ?>
                <section class="side-block">
                    <h3 class="side-title">On this site</h3>
                    <ul class="side-list">
                        <li><a href="<?= e(url('projects')) ?>">Projects</a></li>
                        <li><a href="<?= e(url('writing')) ?>">Writing</a></li>
                        <li><a href="<?= e(url('experience')) ?>">Experience</a></li>
                        <li><a href="<?= e(url('about')) ?>">About</a></li>
                        <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
                    </ul>
                </section>
            <?php endif; ?>

            <?php if ($readingTime > 0): ?>
                <p class="side-reading"><?= (int) $readingTime ?> min read</p>
            <?php endif; ?>
        </div>
    </aside>
</div>

<button type="button" class="back-to-top" id="back-to-top" aria-label="Back to top" hidden>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 15 12 9 18 15"/></svg>
</button>

<!-- Search modal -->
<div class="search-modal" id="search-modal" hidden>
    <div class="search-dialog" role="dialog" aria-modal="true" aria-labelledby="search-modal-title">
        <h2 id="search-modal-title" class="sr-only">Search the site</h2>
        <div class="search-input-row">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="16" y1="16" x2="21" y2="21"/></svg>
            <input type="search" id="search-input" name="q" placeholder="Search projects, writing, pages…" autocomplete="off" autocapitalize="off" spellcheck="false" aria-label="Search query" aria-controls="search-results">
            <button type="button" class="search-close" id="search-close" aria-label="Close search">Esc</button>
        </div>
        <div class="search-results" id="search-results" role="listbox" aria-label="Search results"></div>
        <div class="search-footer">
            <span><kbd>↑</kbd><kbd>↓</kbd> navigate</span>
            <span><kbd>↵</kbd> open</span>
            <span><kbd>esc</kbd> close</span>
        </div>
    </div>
</div>

<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</body>
</html>
