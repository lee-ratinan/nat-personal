<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= lang('BusinessCard.title') ?> - <?= lang('Home.system.website-name') ?></title>
    <meta name="description" content="<?= lang('Home.system.seo.description') ?>">
    <meta name="keywords" content="<?= lang('Home.system.seo.keywords') ?>">
    <meta name="author" content="<?= lang('Home.system.seo.author') ?>">
    <!-- Favicons -->
    <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
    <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if (in_array($locale, ['en', 'vi', 'id', 'es', 'art-x-navi'])) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <?php elseif ('th' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wdth,wght@87.5,100..900&family=Sarabun:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <?php elseif ('zh-TW' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+TC:wght@100..900&display=swap" rel="stylesheet">
    <?php elseif ('ja' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@100..900&display=swap" rel="stylesheet">
    <?php elseif ('en-Shaw' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Shavian&display=swap" rel="stylesheet">
    <?php elseif ('ko' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+KR:wght@100..900&display=swap" rel="stylesheet">
    <?php endif; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/fontawesome-free-7.1.0-web/css/all.min.css') ?>" rel="stylesheet">
    <!-- hreflang -->
    <link rel="alternate" hreflang="en" href="<?= base_url('en/business-card') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/business-card') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/business-card') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/business-card') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/business-card') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('business-card') ?>"/>
    <link rel="canonical" href="<?= current_url() ?>">
    <link href="<?= base_url('assets/css/minimal.css') ?>" rel="stylesheet">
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
<?php $site_languages = ['en' => 'English', 'th' => 'ภาษาไทย', 'zh-TW' => '國語', 'ja' => '日本語', 'en-Shaw' => '𐑖𐑱𐑝𐑾𐑯']; ?>
<div class="page page-narrow">
    <nav class="topbar" aria-label="Site">
        <div class="crumbs">
            <a href="<?= base_url($locale) ?>" aria-label="Home"><i class="fa-solid fa-home"></i></a>
            <span class="sep">/</span><?= lang('BusinessCard.title') ?>
        </div>
        <ul class="langs" aria-label="Language">
            <li><i class="fa-solid fa-language" aria-hidden="true" style="padding:.125rem .25rem;margin-right:.5rem"></i></li>
            <?php foreach ($site_languages as $code => $name) : ?>
                <li><a href="<?= base_url($code . '/business-card') ?>" hreflang="<?= $code ?>"<?= $code == $locale ? ' aria-current="page"' : '' ?>><?= $name ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <img src="<?= base_url('assets/img/business-card-hero.webp') ?>" class="hero" alt="Business Card">

    <header class="card-head">
        <h1>
            <?= lang('BusinessCard.name') ?>
            <?php $name2 = lang('BusinessCard.name2'); ?>
            <?php if (!empty($name2)) : ?><small><?= $name2 ?></small><?php endif; ?>
        </h1>
        <p class="tagline"><?= lang('BusinessCard.tagline') ?></p>
        <ul class="facts">
            <?php foreach (lang('BusinessCard.badges') as $value) : ?>
                <li><span><?= $value[0] ?></span> <?= $value[1] ?></li>
            <?php endforeach; ?>
            <li><?= lang('BusinessCard.dob') ?></li>
            <li><i class="fa-solid fa-passport" aria-hidden="true"></i><?= lang('BusinessCard.passport') ?></li>
            <li><i class="fa-solid fa-home" aria-hidden="true"></i><?= lang('BusinessCard.residency') ?></li>
        </ul>
    </header>

    <main>
        <section>
            <h2><?= lang('BusinessCard.contact') ?></h2>
            <ul class="contacts">
                <?php foreach ($contact as $fa_class => $link) : ?>
                    <?php $key = str_replace(['fa-solid ', 'fa-brands '], '', $fa_class) ?>
                    <li><a href="<?= $link ?>" target="_blank" rel="noopener"><i class="<?= $fa_class ?>" aria-hidden="true"></i><?= lang('BusinessCard.contact-key.' . $key) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2><?= lang('BusinessCard.education.title') ?></h2>
            <ul class="list">
                <?php foreach (lang('BusinessCard.education.table') as $row) : ?>
                    <li><strong><?= $row[0] ?></strong><span><?= $row[1] ?></span></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2><?= lang('BusinessCard.certification.title') ?></h2>
            <ul class="list">
                <?php foreach (certification_rows('card') as $row) : ?>
                    <li><?= $row['certification_title'] ?></li>
                <?php endforeach; ?>
            </ul>
            <p class="profiles">
                <a href="https://www.scrum.org/user/1457291" target="_blank" rel="noopener">Scrum.org</a>
                <a href="https://www.credly.com/users/ratinanlee" target="_blank" rel="noopener">Credly.com</a>
                <a href="https://www.scrumalliance.org/members/1729850" target="_blank" rel="noopener">ScrumAlliance.org</a>
            </p>
        </section>

        <section>
            <h2><?= lang('BusinessCard.language.title') ?></h2>
            <ul class="list">
                <?php foreach (lang('BusinessCard.language.table') as $row) : ?>
                    <li><strong><?= $row[0] ?></strong><span><?= $row[1] ?></span></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
</div>

<div class="page">
    <div class="badge-wall">
        <?php include "_professional_certifications.php"; ?>
        <p class="updated">Updated 21 Dec 2026</p>
    </div>
    <footer class="page-foot">
        <?php $slug = "business-card"; include_once "_footer_menu.php"; ?>
    </footer>
</div>
</body>
</html>
