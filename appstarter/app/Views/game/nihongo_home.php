<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Japanese Game - <?= lang('Home.system.website-name') ?></title>
    <!-- Favicons -->
    <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
    <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
    <?php $extraFonts = ['Noto+Sans+JP:wght@300..700']; // the kana on the tiles
    include dirname(__DIR__) . '/_fonts.php'; ?>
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
        <h1>Japanese Game</h1>
        <p><a href="<?= base_url('game') ?>">Back to Game Center</a></p>
    </header>

    <main class="tiles games">
        <a class="tile" href="<?= base_url('game/nihongo/hiragana') ?>">
            <span class="tile-glyph" lang="ja" aria-hidden="true">あ</span>
            <span class="tile-title">Hiragana</span>
            <span class="tile-meta" lang="ja">ひらがな</span>
        </a>
        <a class="tile" href="<?= base_url('game/nihongo/katakana') ?>">
            <span class="tile-glyph" lang="ja" aria-hidden="true">ア</span>
            <span class="tile-title">Katakana</span>
            <span class="tile-meta" lang="ja">カタカナ</span>
        </a>
        <a class="tile" href="<?= base_url('game/nihongo/vocabulary') ?>">
            <span class="tile-glyph" lang="ja" aria-hidden="true">語</span>
            <span class="tile-title">Vocabulary</span>
            <span class="tile-meta" lang="ja">語彙</span>
        </a>
    </main>

    <footer class="page-foot">
        <?php include dirname(__DIR__) . '/_footer_menu.php'; ?>
    </footer>
</div>
<?php include dirname(__DIR__) . '/_aos.php'; ?>
</body>
</html>
