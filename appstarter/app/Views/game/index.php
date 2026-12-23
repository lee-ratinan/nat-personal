<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Game Center - <?= lang('Home.system.website-name') ?></title>
    <!-- Favicons -->
    <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
    <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <!-- Vendor CSS Files -->
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="canonical" href="<?= current_url() ?>">
    <link href="<?= base_url('assets/css/minimal.min.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/minimal.min.css') ?>" rel="stylesheet">
    <script>
        function applySystemTheme(e) {
            const isDark = e.matches;
            document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
        }
        const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
        applySystemTheme(colorSchemeQuery);
        colorSchemeQuery.addEventListener('change', applySystemTheme);
    </script>
</head>
<?php $slug = 'game'; $locale = 'en'; ?>
<body class="en">
<div class="page">
    <?php include dirname(__DIR__) . '/_top_menu.php'; ?>

    <header class="page-head">
        <h1>Game Center</h1>
    </header>

    <main class="tiles games">
        <a class="tile" href="<?= base_url('game/scrum') ?>">
            <img src="<?= base_url('assets/img/game/scrum.webp') ?>" alt="">
            <span class="tile-title">Scrum Game</span>
        </a>
        <a class="tile" href="<?= base_url('game/nihongo') ?>">
            <img src="<?= base_url('assets/img/game/japanese.webp') ?>" alt="">
            <span class="tile-title">Japanese Game</span>
        </a>
        <a class="tile" href="<?= base_url('game/shavian') ?>">
            <img src="<?= base_url('assets/img/game/shavian.webp') ?>" alt="">
            <span class="tile-title">Shavian Game</span>
        </a>
    </main>

    <footer class="page-foot">
        <?php include dirname(__DIR__) . '/_footer_menu.php'; ?>
    </footer>
</div>
<?php include dirname(__DIR__) . '/_aos.php'; ?>
</body>
</html>
