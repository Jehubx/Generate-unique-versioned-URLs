<?php require __DIR__ . '/../vendor/autoload.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iXluda-Tech Asset — Demo</title>
    <link href="<?= asset('css/style.css', 'v') ?>" rel="stylesheet">
</head>
<body>
    <h1>iXluda-Tech Asset</h1>
    <p>Modern asset version management for PHP 8.x</p>

    <h2>Hash Strategy (default)</h2>
    <pre><?= htmlspecialchars(asset('css/style.css')) ?></pre>
    <pre><?= htmlspecialchars(asset('css/style.css', 'v')) ?></pre>
    <pre><?= htmlspecialchars(asset('js/script.js', strategy: 'sha256')) ?></pre>

    <h2>Mtime Strategy</h2>
    <pre><?= htmlspecialchars(asset('css/style.css', strategy: 'mtime')) ?></pre>

    <h2>Static Strategy</h2>
    <pre><?= htmlspecialchars(asset('css/style.css', 'v1', 'static')) ?></pre>

    <h2>URL Helper</h2>
    <pre><?= htmlspecialchars(asset_url('css/style.css', 'https://cdn.ixluda.tech')) ?></pre>

    <script src="<?= asset('js/script.js', strategy: 'mtime') ?>"></script>
</body>
</html>
