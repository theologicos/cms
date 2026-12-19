<?php
/**
 * @var string $content
 * @var string $title
 * @var array<string, string> $settings
 * @var array<int, array{type: string, message: string}> $flashes
 */
$siteTitle = $settings['site_title'] ?? 'Portfolio';
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> — <?= e($siteTitle) ?></title>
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
<body class="auth-body">
<div class="auth-shell">
    <div class="auth-brand">
        <a href="<?= e(url('')) ?>" class="auth-brand-link">
            <span class="admin-brand-mark"><?= e(mb_substr($siteTitle, 0, 1)) ?></span>
            <span><?= e($siteTitle) ?></span>
        </a>
        <a class="auth-back" href="<?= e(url('')) ?>">← Back to website</a>
    </div>
    <div class="auth-card">
        <?php if ($flashes !== []): ?>
            <div class="flash-stack" role="status">
                <?php foreach ($flashes as $flash): ?>
                    <div class="flash flash-<?= e($flash['type']) ?>"><span><?= e($flash['message']) ?></span></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </div>
    <p class="auth-foot">Administration panel · <?= e($siteTitle) ?></p>
</div>
<script>
    (function () {
        var btn = document.getElementById('auth-theme-toggle');
        if (!btn) return;
        btn.addEventListener('click', function () {
            var root = document.documentElement;
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('theme', next); } catch (e) {}
        });
    })();
</script>
</body>
</html>
