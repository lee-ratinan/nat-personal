<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= lang('Home.calendar') ?> - <?= lang('Home.system.website-name') ?></title>
    <meta name="description" content="<?= lang('Home.system.seo.description') ?>">
    <meta name="keywords" content="<?= lang('Home.system.seo.keywords') ?>">
    <meta name="author" content="<?= lang('Home.system.seo.author') ?>">
    <!-- Favicons -->
    <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
    <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
    <?php include '_fonts.php'; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/fontawesome-free-7.1.0-web/css/all.min.css') ?>" rel="stylesheet">
    <!-- hreflang -->
    <link rel="alternate" hreflang="en" href="<?= base_url('en/calendar') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/calendar') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/calendar') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/calendar') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/calendar') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('calendar') ?>"/>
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
<body class="<?= $locale ?>">
<div class="page page-narrow">
    <?php $slug = "calendar"; include "_top_menu.php"; ?>

    <header class="page-head">
        <h1><?= lang('Home.calendar') ?></h1>
    </header>

    <main>
        <section>
            <div class="embed">
                <iframe
                    src="https://calendar.google.com/calendar/embed?height=600&wkst=2&ctz=Asia%2FSingapore&showPrint=0&mode=WEEK&title=<?= urlencode(lang('Home.calendar_title')) ?>&showCalendars=0&src=bGVlLnJhdGluYW5AZ21haWwuY29t&color=%237cb342"
                    title="<?= lang('Home.calendar_title') ?>"
                    loading="lazy">
                </iframe>
            </div>
        </section>
    </main>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
<?php include "_aos.php"; ?>
</body>
</html>
