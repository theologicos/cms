<?php
/**
 * @var int $status
 * @var string $message
 * @var string $pageTitle
 */
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= (int) $status ?> — Session expired</title>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
    <script>(function(){try{var t=localStorage.getItem('theme');if(t==='dark'||t==='light')document.documentElement.setAttribute('data-theme',t);}catch(e){}})();</script>
</head>
<body class="error-page">
    <main class="error-shell">
        <p class="error-code"><?= (int) $status ?></p>
        <h1 class="error-title">Session expired</h1>
        <p class="error-message"><?= e($message) ?></p>
        <p class="error-actions">
            <a class="text-link" href="<?= e(url('')) ?>">← Return home</a>
            <a class="text-link" href="javascript:history.back()">Go back</a>
        </p>
    </main>
</body>
</html>
