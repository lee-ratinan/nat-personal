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
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Thai:wght@100..900&display=swap" rel="stylesheet">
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
    <style>
        /* ---------- Tokens (same system as certifications_2.php) ---------- */
        :root {
            --paper: #ffffff;
            --ink: #1b2430;
            --muted: #6b7380;
            --line: #e6e8ec;
            --tint: #f3f5f8;
            --seal: #2b4c7e;
        }
        [data-bs-theme="dark"] {
            --paper: #14181f;
            --ink: #e6e8eb;
            --muted: #98a1ad;
            --line: #2a313b;
            --tint: #1b212a;
            --seal: #8fb0e0;
        }

        body {
        <?php if (in_array($locale, ['en', 'vi', 'id', 'es'])) : ?> font-family: "Noto Serif", serif;
        <?php elseif ('th' == $locale) : ?> font-family: "Noto Serif Thai", serif;
        <?php elseif ('zh-TW' == $locale) : ?> font-family: "Noto Serif TC", serif;
        <?php elseif ('ja' == $locale) : ?> font-family: "Noto Serif JP", serif;
        <?php elseif ('en-Shaw' == $locale) : ?> font-family: "Noto Sans Shavian", serif;
        <?php elseif ('ko' == $locale) : ?> font-family: "Noto Serif KR", serif;
        <?php endif; ?>
            background: var(--paper);
            color: var(--ink);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        a { color: var(--seal); text-underline-offset: 3px; }
        a:hover { color: var(--ink); }
        :focus-visible { outline: 2px solid var(--seal); outline-offset: 2px; border-radius: 2px; }

        .page { max-width: 760px; margin: 0 auto; padding: 0 1.25rem; }
        .page-wide { max-width: 1040px; margin: 0 auto; padding: 0 1.25rem; }
        h2 { font-size: 1.375rem; font-weight: 500; letter-spacing: -.01em; margin: 0 0 1.25rem; }

        /* ---------- Top bar ---------- */
        .topbar {
            display: flex; flex-wrap: wrap; gap: .75rem 1.5rem;
            justify-content: space-between; align-items: center;
            padding: 1.5rem 0; font-size: .875rem; color: var(--muted);
        }
        .crumbs a { color: var(--muted); text-decoration: none; }
        .crumbs a:hover { color: var(--ink); }
        .crumbs .sep { margin: 0 .5rem; opacity: .5; }
        .langs { display: flex; flex-wrap: wrap; gap: .25rem; margin: 0; padding: 0; list-style: none; }
        .langs a { display: inline-block; padding: .125rem .5rem; border-radius: 999px; color: var(--muted); text-decoration: none; }
        .langs a:hover { color: var(--ink); background: var(--tint); }
        .langs a[aria-current="page"] { color: var(--paper); background: var(--ink); }

        /* ---------- Header ---------- */
        .hero { width: 100%; border-radius: 12px; display: block; }
        .card-head { padding: 3rem 0 2.5rem; }
        .card-head h1 {
            font-size: clamp(2.25rem, 5vw, 3.25rem); font-weight: 300;
            letter-spacing: -.02em; line-height: 1.15; margin: 0 0 .75rem;
        }
        .card-head h1 small { display: block; font-size: .5em; color: var(--muted); letter-spacing: 0; margin-top: .5rem; }
        .ja .card-head h1, .zh-TW .card-head h1 {
            writing-mode: vertical-rl; text-orientation: upright; float: right; margin: 0 0 1.5rem 1.5rem; letter-spacing: .1em;
        }
        .ja .card-head h1 small, .zh-TW .card-head h1 small { margin: 0 .75rem 0 0; }
        .tagline { color: var(--muted); font-size: 1.0625rem; margin: 0; clear: both; }
        .facts { display: flex; flex-wrap: wrap; gap: .5rem; list-style: none; padding: 0; margin: 1.75rem 0 0; }
        .facts li { background: var(--tint); border-radius: 999px; padding: .25rem .875rem; font-size: .8125rem; }
        .facts li i { color: var(--muted); margin-right: .35rem; }
        .facts li span { color: var(--muted); }

        section { padding: 2.5rem 0; border-top: 1px solid var(--line); }

        /* ---------- Contact ---------- */
        .contacts { display: grid; grid-template-columns: repeat(auto-fill, minmax(10.5rem, 1fr)); gap: .5rem; list-style: none; padding: 0; margin: 0; }
        .contacts a {
            display: flex; align-items: center; gap: .75rem; padding: .625rem .875rem;
            border: 1px solid var(--line); border-radius: 8px; color: var(--ink); text-decoration: none;
            transition: border-color .15s, background-color .15s;
        }
        .contacts a:hover { border-color: var(--seal); background: var(--tint); }
        .contacts i { width: 1.25rem; text-align: center; color: var(--seal); }

        /* ---------- Lists ---------- */
        .list { list-style: none; padding: 0; margin: 0; }
        .list li { padding: .75rem 0; border-top: 1px solid var(--line); }
        .list li:first-child { border-top: 0; padding-top: 0; }
        .list strong { display: block; font-weight: 500; }
        .list span { display: block; color: var(--muted); font-size: .9375rem; }
        .profiles { display: flex; flex-wrap: wrap; gap: .25rem 1.25rem; margin: 1.25rem 0 0; font-size: .9375rem; }

        /* ---------- Badge wall (overrides shared partial on this page) ---------- */
        .badge-wall { padding: 3rem 0; border-top: 1px solid var(--line); }
        .badge-wall .credly-badge-container {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(9.5rem, 1fr));
            gap: 2rem 1.5rem; max-width: none; justify-content: stretch; align-items: start;
        }
        .badge-wall .credly-badge-container > div { max-width: none; padding: 0 !important; position: relative; text-align: center; }
        .badge-wall .credly-badge-container > div > br,
        .badge-wall .credly-badge-container a > br { display: none; }
        .badge-wall .credly-badge-container .badge {
            position: absolute; top: 0; right: 0; z-index: 1; float: none;
            background: var(--seal) !important; color: var(--paper);
            font-weight: 500; font-size: .6875rem; border-radius: 999px; padding: .25em .6em;
        }
        .badge-wall .credly-badge-container a { color: var(--muted); display: block; }
        .badge-wall .credly-badge-container img { width: 7.5rem; height: 7.5rem; object-fit: contain; margin: 0 auto .75rem; display: block; }
        .badge-wall .credly-badge-container small { font-size: .8125rem; line-height: 1.5; display: block; }
        .updated { color: var(--muted); font-size: .875rem; margin: 2rem 0 0; }

        /* ---------- Footer ---------- */
        .page-foot { border-top: 1px solid var(--line); padding: 2rem 0 3rem; font-size: .875rem; }
        .page-foot .footer-links p { display: flex; flex-wrap: wrap; gap: .25rem 1.25rem; margin: 0; }
        .page-foot .footer-links a { color: var(--muted); margin: 0; }
        .page-foot .footer-links a:hover { color: var(--ink); }
        .page-foot .row { margin: 0; }
        .page-foot .col-12 { padding: 0; }

        @media (max-width: 720px) {
            .card-head { padding: 2rem 0 2rem; }
            section { padding: 2rem 0; }
            .contacts { grid-template-columns: 1fr 1fr; }
        }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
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
<div class="page">
    <nav class="topbar" aria-label="Site">
        <div class="crumbs">
            <a href="<?= base_url($locale) ?>" aria-label="Home"><i class="fa-solid fa-home"></i></a>
            <span class="sep">/</span><?= lang('BusinessCard.title') ?>
        </div>
        <ul class="langs" aria-label="Language">
            <li><i class="fa-solid fa-language" aria-hidden="true" style="padding:.125rem .25rem"></i></li>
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
                <?php foreach (lang('BusinessCard.certification.list') as $row) : ?>
                    <li><?= $row ?></li>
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

<div class="page-wide">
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
