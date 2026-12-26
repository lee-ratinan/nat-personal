<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= lang('Home.system.pages.bucket-list') ?> - <?= lang('Home.system.website-name') ?></title>
    <meta name="description" content="<?= lang('PersonalLife.sections.bucket-list.heading') ?>">
    <meta name="keywords" content="<?= lang('Home.system.pages.bucket-list') ?>">
    <meta name="author" content="<?= lang('Home.system.seo.author') ?>">
    <!-- Favicons -->
    <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
    <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
    <?php include '_fonts.php'; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/fontawesome-free-7.1.0-web/css/all.min.css') ?>" rel="stylesheet">
    <!-- hreflang -->
    <link rel="alternate" hreflang="en" href="<?= base_url('en/bucket-list') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/bucket-list') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/bucket-list') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/bucket-list') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/bucket-list') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('bucket-list') ?>"/>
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
<?php
// Bucket list by category; done ones come first in the data
$wishes = array_fill_keys(array_keys($bucket_list_cat_cnt), []);
foreach ($bucket_list_data as $item) {
    $wishes[$item['filter']][] = $item;
}
?>
<body class="<?= $locale ?>">
<div class="page">
    <?php include "_top_menu.php"; ?>

    <header class="page-head">
        <h1><?= lang('Home.system.pages.bucket-list') ?></h1>
    </header>

    <main>
        <?php include "_bucket_map.php"; ?>

        <section id="bucket-list">
            <h2><?= lang('PersonalLife.sections.bucket-list.heading') ?> <span class="wish-count"><?= array_sum($bucket_list_cat_chk_cnt) ?>/<?= array_sum($bucket_list_cat_cnt) ?></span></h2>
            <?php foreach ($wishes as $category => $items) : ?>
                <div class="cert-slider">
                    <div class="wish-head">
                        <h3 id="wish-<?= $category ?>"><?= lang('PersonalLife.sections.bucket-list.filters.' . $category) ?> <span class="wish-count"><?= $bucket_list_cat_chk_cnt[$category] ?>/<?= $bucket_list_cat_cnt[$category] ?></span></h3>
                        <div class="cert-nav" hidden>
                            <div class="cert-track" aria-hidden="true"><span></span></div>
                            <button type="button" data-step="-1" aria-label="<?= lang('Home.previous') ?>"></button>
                            <button type="button" data-step="1" aria-label="<?= lang('Home.next') ?>"></button>
                        </div>
                    </div>
                    <ul class="cert-badges" aria-labelledby="wish-<?= $category ?>">
                        <?php foreach ($items as $item) : ?>
                            <?php include "_wish.php"; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
            <?php include "_slider.php"; ?>
        </section>
    </main>

    <?php include "_lightbox.php"; ?>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
<?php include "_aos.php"; ?>
<?php include "_seasonal.php"; ?>
</body>
</html>
