<?php
/**
 * Admin layout.
 *
 * @var string $content
 * @var string $title
 * @var array<string, mixed>|null $adminUser
 * @var string $currentPath
 * @var array<int, array{type: string, message: string}> $flashes
 * @var array<string, string> $settings
 */
$siteTitle = $settings['site_title'] ?? 'Portfolio';
$adminName = $adminUser['name'] ?? 'Admin';
$initial = mb_strtoupper(mb_substr($adminName, 0, 1));
$nav = [
    'Overview' => [
        ['label' => 'Dashboard', 'path' => 'admin', 'icon' => 'grid'],
    ],
    'Content' => [
        ['label' => 'Pages', 'path' => 'admin/pages', 'icon' => 'file'],
        ['label' => 'Projects', 'path' => 'admin/projects', 'icon' => 'folder'],
        ['label' => 'Writing', 'path' => 'admin/articles', 'icon' => 'pen'],
        ['label' => 'Experience', 'path' => 'admin/experiences', 'icon' => 'briefcase'],
        ['label' => 'Education', 'path' => 'admin/education', 'icon' => 'cap'],
        ['label' => 'Skills', 'path' => 'admin/skills', 'icon' => 'spark'],
    ],
    'Organize' => [
        ['label' => 'Categories', 'path' => 'admin/categories', 'icon' => 'tag'],
        ['label' => 'Tags', 'path' => 'admin/tags', 'icon' => 'hash'],
        ['label' => 'Media library', 'path' => 'admin/media', 'icon' => 'image'],
        ['label' => 'Social links', 'path' => 'admin/social-links', 'icon' => 'link'],
    ],
    'System' => [
        ['label' => 'Site settings', 'path' => 'admin/settings', 'icon' => 'sliders'],
        ['label' => 'Users', 'path' => 'admin/users', 'icon' => 'users'],
        ['label' => 'My profile', 'path' => 'admin/profile', 'icon' => 'user'],
    ],
];
$icons = [
    'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    'file' => '<path d="M6 2h8l4 4v16H6z"/><polyline points="14 2 14 6 18 6"/>',
    'folder' => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
    'pen' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z"/>',
    'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 13h18"/>',
    'cap' => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/><line x1="22" y1="9" x2="22" y2="14"/>',
    'spark' => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/>',
    'tag' => '<path d="M20 12l-8 8-8-8V4h8z"/><circle cx="8" cy="8" r="1.5"/>',
    'hash' => '<line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/>',
    'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/>',
    'link' => '<path d="M10 13a5 5 0 0 0 7.5.5l2-2a5 5 0 0 0-7-7l-1.2 1.2"/><path d="M14 11a5 5 0 0 0-7.5-.5l-2 2a5 5 0 0 0 7 7l1.2-1.2"/>',
    'sliders' => '<line x1="4" y1="6" x2="20" y2="6"/><circle cx="9" cy="6" r="2"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="15" cy="12" r="2"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="8" cy="18" r="2"/>',
    'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2 21v-1a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v1"/><path d="M16 4a3.5 3.5 0 0 1 0 7"/><path d="M18 15a5 5 0 0 1 4 5v1"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/>',
];
$isActive = static function (string $path) use ($currentPath): bool {
    if ($path === 'admin') {
        return $currentPath === '/admin';
    }
    return $currentPath === '/' . $path || str_starts_with($currentPath, '/' . $path . '/');
};
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title) ?> — Admin — <?= e($siteTitle) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (t !== 'dark' && t !== 'light') {
                    t = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="admin-body" data-preview-url="<?= e(url('admin/preview')) ?>">
<a class="skip-link" href="#admin-content">Skip to content</a>
<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin navigation">
        <div class="admin-brand">
            <a href="<?= e(url('admin')) ?>" class="admin-brand-link">
                <span class="admin-brand-mark"><?= e(mb_substr($siteTitle, 0, 1)) ?></span>
                <span class="admin-brand-text">
                    <strong><?= e($siteTitle) ?></strong>
                    <span>Content manager</span>
                </span>
            </a>
            <button type="button" class="icon-button admin-sidebar-close" id="admin-sidebar-close" aria-label="Close navigation">×</button>
        </div>
        <nav class="admin-nav">
            <?php foreach ($nav as $group => $items): ?>
                <div class="admin-nav-group">
                    <p class="admin-nav-label"><?= e($group) ?></p>
                    <ul>
                        <?php foreach ($items as $item): ?>
                            <?php $active = $isActive($item['path']); ?>
                            <li>
                                <a class="admin-nav-link<?= $active ? ' is-active' : '' ?>" href="<?= e(url($item['path'])) ?>"<?= $active ? ' aria-current="page"' : '' ?>>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons[$item['icon']] ?? '' ?></svg>
                                    <span><?= e($item['label']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </nav>
        <div class="admin-sidebar-foot">
            <a class="admin-view-site" href="<?= e(url('')) ?>" target="_blank" rel="noopener">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                View website
            </a>
            <form method="post" action="<?= e(url('admin/logout')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="admin-signout">Sign out</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button type="button" class="icon-button admin-menu-button" id="admin-menu-button" aria-label="Open admin navigation" aria-controls="admin-sidebar" aria-expanded="false">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
                </button>
                <nav class="admin-breadcrumb" aria-label="Admin breadcrumb">
                    <a href="<?= e(url('admin')) ?>">Admin</a>
                    <?php if ($title !== 'Dashboard'): ?><span>/</span><span><?= e($title) ?></span><?php endif; ?>
                </nav>
            </div>
            <div class="admin-topbar-right">
                <button type="button" class="icon-button theme-toggle" id="theme-toggle" aria-label="Toggle dark mode" title="Toggle dark mode">
                    <svg class="icon-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/><line x1="4.9" y1="4.9" x2="7" y2="7"/><line x1="17" y1="17" x2="19.1" y2="19.1"/><line x1="4.9" y1="19.1" x2="7" y2="17"/><line x1="17" y1="7" x2="19.1" y2="4.9"/></svg>
                    <svg class="icon-moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                </button>
                <a class="admin-user-chip" href="<?= e(url('admin/profile')) ?>" title="My profile">
                    <span class="admin-avatar"><?= e($initial) ?></span>
                    <span class="admin-user-name"><?= e($adminName) ?></span>
                </a>
            </div>
        </header>

        <main class="admin-content" id="admin-content">
            <?php if ($flashes !== []): ?>
                <div class="flash-stack" role="status" aria-live="polite">
                    <?php foreach ($flashes as $flash): ?>
                        <div class="flash flash-<?= e($flash['type']) ?>">
                            <span><?= e($flash['message']) ?></span>
                            <button type="button" class="flash-dismiss" aria-label="Dismiss" onclick="this.parentElement.remove()">×</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>
</div>
<div class="admin-overlay" id="admin-overlay" hidden></div>
<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</body>
</html>
