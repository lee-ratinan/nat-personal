<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= lang('Certifications.title') ?> - <?= lang('Home.system.website-name') ?></title>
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
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,100..900;1,100..900&display=swap"
              rel="stylesheet">
    <?php elseif ('th' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Thai:wght@100..900&display=swap"
              rel="stylesheet">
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
    <link rel="alternate" hreflang="en" href="<?= base_url('en/certifications') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/certifications') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/certifications') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/certifications') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/certifications') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('business-card') ?>"/>
    <link rel="canonical" href="<?= current_url() ?>">
    <link href="https://cdn.datatables.net/v/dt/dt-3.0.0/datatables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/v/dt/dt-3.0.0/datatables.min.js"></script>
    <style>
        /* ---------- Tokens ---------- */
        :root {
            --paper: #ffffff;
            --ink: #1b2430;
            --muted: #6b7380;
            --line: #e6e8ec;
            --tint: #f3f5f8;
            --seal: #2b4c7e;
            --seal-soft: #dfe7f2;
        }
        [data-bs-theme="dark"] {
            --paper: #14181f;
            --ink: #e6e8eb;
            --muted: #98a1ad;
            --line: #2a313b;
            --tint: #1b212a;
            --seal: #8fb0e0;
            --seal-soft: #26344a;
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
            font-size: 1rem;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        a { color: var(--seal); text-underline-offset: 3px; }
        a:hover { color: var(--ink); }
        :focus-visible { outline: 2px solid var(--seal); outline-offset: 2px; border-radius: 2px; }

        .page { max-width: 1040px; margin: 0 auto; padding: 0 1.25rem; }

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
        .langs a {
            display: inline-block; padding: .125rem .5rem; border-radius: 999px;
            color: var(--muted); text-decoration: none;
        }
        .langs a:hover { color: var(--ink); background: var(--tint); }
        .langs a[aria-current="page"] { color: var(--paper); background: var(--ink); }

        /* ---------- Header ---------- */
        .page-head { padding: 3.5rem 0 1rem; }
        .page-head h1 {
            font-size: clamp(2.25rem, 5vw, 3.5rem); font-weight: 300;
            letter-spacing: -.02em; line-height: 1.1; margin: 0 0 .75rem;
        }
        .page-head p { color: var(--muted); margin: 0; font-size: .9375rem; }

        section { padding: 3rem 0; }
        section + section { border-top: 1px solid var(--line); }
        h2 { font-size: 1.375rem; font-weight: 500; letter-spacing: -.01em; margin: 0 0 1.5rem; }

        /* ---------- Filter (segmented) ---------- */
        .segmented {
            display: inline-flex; padding: 3px; gap: 2px;
            background: var(--tint); border-radius: 999px;
        }
        .segmented button {
            border: 0; background: transparent; color: var(--muted);
            font: inherit; font-size: .875rem; padding: .25rem .875rem; border-radius: 999px;
            transition: background-color .15s, color .15s;
        }
        .segmented button:hover { color: var(--ink); }
        .segmented button[aria-pressed="true"] {
            background: var(--paper); color: var(--ink);
            box-shadow: 0 0 0 1px var(--line);
        }

        /* ---------- DataTables overrides ---------- */
        div.dt-container .dt-layout-row { margin: 0 0 1rem; }
        div.dt-container .dt-search label { display: none; }
        div.dt-container .dt-search input {
            border: 1px solid var(--line); background: var(--paper); color: var(--ink);
            border-radius: 999px; padding: .3rem .875rem; margin: 0; font-size: .875rem; min-width: 14rem;
        }
        div.dt-container .dt-search input:focus { outline: 2px solid var(--seal); outline-offset: 1px; }

        table.record { width: 100%; border-collapse: collapse; font-size: .9375rem; }
        table.record.dataTable > thead > tr > th {
            font-size: .8125rem; font-weight: 500; color: var(--muted);
            border-bottom: 1px solid var(--ink); padding: .5rem .75rem .5rem 0;
            text-align: left; white-space: nowrap; background: transparent;
        }
        table.record.dataTable > tbody > tr > td {
            padding: 1rem .75rem 1rem 0; vertical-align: top;
            border-top: 1px solid var(--line); background: transparent; color: var(--ink);
        }
        table.record.dataTable > tbody > tr:first-child > td { border-top: 0; }
        table.record.dataTable th.dt-type-date, table.record.dataTable td.dt-type-date,
        table.record.dataTable th.dt-type-numeric, table.record.dataTable td.dt-type-numeric { text-align: left; }
        table.record.dataTable.hover > tbody > tr:hover > *,
        table.record.dataTable > tbody > tr:hover > td { box-shadow: none; background: var(--tint); }

        .c-date { white-space: nowrap; font-variant-numeric: tabular-nums; color: var(--muted); font-size: .875rem; width: 8rem; }
        .c-type { white-space: nowrap; font-size: .8125rem; color: var(--muted); }
        .c-title { font-weight: 500; min-width: 14rem; }
        .c-body { color: var(--muted); font-size: .875rem; min-width: 12rem; max-width: 18rem; }
        .c-body .native { display: block; }
        .c-docs { white-space: nowrap; }
        .c-result { white-space: nowrap; font-variant-numeric: tabular-nums; }

        .doc-link {
            display: inline-flex; align-items: center; gap: .35rem;
            font-size: .8125rem; text-decoration: none; margin-right: .75rem;
        }
        .doc-link:hover { text-decoration: underline; }

        tr.wishlisted td { color: var(--muted); }
        tr.wishlisted .c-title { font-weight: 400; font-style: italic; }
        .goal-mark { color: var(--seal); }

        .legend { margin-top: 1.25rem; font-size: .8125rem; color: var(--muted); }

        /* ---------- CEFR ladder ---------- */
        .lang-list { list-style: none; margin: 0; padding: 0; }
        .lang-row {
            display: grid; grid-template-columns: minmax(10rem, 14rem) 1fr minmax(9rem, 12rem);
            gap: 1.5rem; align-items: center; padding: 1.125rem 0;
            border-top: 1px solid var(--line);
        }
        .lang-row:first-child { border-top: 0; padding-top: 0; }
        .lang-name { font-weight: 500; }
        .lang-name .flag { margin-right: .5rem; letter-spacing: .1em; }
        .ladder { display: grid; grid-template-columns: repeat(6, 1fr); gap: 4px; margin: 0; padding: 0; list-style: none; }
        .ladder li {
            position: relative; height: 6px; border-radius: 3px; background: var(--line);
        }
        .ladder li.on { background: var(--seal); }
        .ladder li span {
            position: absolute; top: 12px; left: 0; font-size: .6875rem; color: var(--muted);
            font-variant-numeric: tabular-nums;
        }
        .ladder li.current span { color: var(--seal); font-weight: 600; }
        .ladder.native li.on { background: var(--ink); }
        .lang-level { font-size: .875rem; color: var(--muted); text-align: right; }
        .lang-level strong { color: var(--ink); font-weight: 600; margin-right: .35rem; }

        /* ---------- Badge wall (overrides shared partial on this page) ---------- */
        .badge-wall .credly-badge-container {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(9.5rem, 1fr));
            gap: 2rem 1.5rem; max-width: none; justify-content: stretch; align-items: start;
        }
        .badge-wall .credly-badge-container > div {
            max-width: none; padding: 0 !important; position: relative; text-align: center;
        }
        .badge-wall .credly-badge-container > div > br,
        .badge-wall .credly-badge-container a > br { display: none; }
        .badge-wall .credly-badge-container .badge {
            position: absolute; top: 0; right: 0; z-index: 1; float: none;
            background: var(--seal) !important; color: var(--paper);
            font-weight: 500; font-size: .6875rem; border-radius: 999px; padding: .25em .6em;
        }
        .badge-wall .credly-badge-container a { color: var(--muted); display: block; }
        .badge-wall .credly-badge-container img {
            width: 7.5rem; height: 7.5rem; object-fit: contain; margin: 0 auto .75rem; display: block;
            transition: transform .2s ease;
        }
        .badge-wall .credly-badge-container a:hover img { transform: translateY(-3px); }
        .badge-wall .credly-badge-container small { font-size: .8125rem; line-height: 1.5; display: block; }

        /* ---------- Footer ---------- */
        .page-foot { border-top: 1px solid var(--line); padding: 2rem 0 3rem; font-size: .875rem; }
        .page-foot .updated { color: var(--muted); margin-bottom: 1rem; }
        .page-foot .footer-links p { display: flex; flex-wrap: wrap; gap: .25rem 1.25rem; margin: 0; }
        .page-foot .footer-links a { color: var(--muted); margin: 0; }
        .page-foot .footer-links a:hover { color: var(--ink); }
        .page-foot .row { margin: 0; }
        .page-foot .col-12 { padding: 0; }

        /* ---------- Responsive ---------- */
        @media (max-width: 720px) {
            .page-head { padding: 2rem 0 1.75rem; }
            section { padding: 2.25rem 0; }
            .lang-row { grid-template-columns: 1fr; gap: .75rem; padding-bottom: 1.75rem; }
            .lang-level { text-align: left; order: -1; margin-top: -.5rem; }
            .lang-name { order: -2; }
            div.dt-container .dt-search input { min-width: 0; width: 100%; }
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
<?php
$languages = [
    ['cefr' => 'C2', 'flag' => '🇺🇸🇬🇧🇦🇺'],      // English
    ['cefr' => 'Native', 'flag' => '🇹🇭'],         // Thai
    ['cefr' => 'A2', 'flag' => '🇹🇼'],             // Taiwanese Mandarin
    ['cefr' => 'A1', 'flag' => '🇯🇵'],             // Japanese
];
$cefr = [
    'A1' => lang('Certifications.cefr.levels.A1'),
    'A2' => lang('Certifications.cefr.levels.A2'),
    'B1' => lang('Certifications.cefr.levels.B1'),
    'B2' => lang('Certifications.cefr.levels.B2'),
    'C1' => lang('Certifications.cefr.levels.C1'),
    'C2' => lang('Certifications.cefr.levels.C2')
];
$site_languages = [
    'en'      => 'English',
    'th'      => 'ภาษาไทย',
    'zh-TW'   => '國語',
    'ja'      => '日本語',
    'en-Shaw' => '𐑖𐑱𐑝𐑾𐑯',
];
$max_date = max(array_column($db_rows, 'completed_date'));
?>
<div class="page">
    <nav class="topbar" aria-label="Site">
        <div class="crumbs">
            <a href="<?= base_url($locale) ?>" aria-label="Home"><i class="fa-solid fa-home"></i></a>
            <span class="sep">/</span><?= lang('Certifications.title') ?>
        </div>
        <ul class="langs" aria-label="Language">
            <li><i class="fa-solid fa-language" aria-hidden="true" style="padding:.125rem .25rem"></i></li>
            <?php foreach ($site_languages as $code => $name) : ?>
                <li><a href="<?= base_url($code . '/certifications') ?>" hreflang="<?= $code ?>"<?= $code == $locale ? ' aria-current="page"' : '' ?>><?= $name ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <header class="page-head">
        <h1><?= lang('Certifications.title') ?></h1>
        <p>Updated <?= date('j M Y', strtotime($max_date)) ?></p>
    </header>

    <main>
        <section aria-label="<?= lang('Certifications.title') ?>">
            <div class="segmented" id="cert-filter" role="group" aria-label="<?= lang('Certifications.hide-toggle') ?>">
                <button type="button" data-state="all" aria-pressed="true"><?= lang('Certifications.states.all') ?></button>
                <button type="button" data-state="completed" aria-pressed="false"><?= lang('Certifications.states.completed') ?></button>
                <button type="button" data-state="future" aria-pressed="false"><?= lang('Certifications.states.future') ?></button>
            </div>
            <div class="table-responsive">
                <table id="certifications" class="record">
                    <thead>
                        <tr>
                            <th><?= lang('Certifications.table.date') ?></th>
                            <th><?= lang('Certifications.table.type') ?></th>
                            <th><?= lang('Certifications.table.title') ?></th>
                            <th><?= lang('Certifications.table.certifying-body') ?></th>
                            <th><?= lang('Certifications.document-type.certificate') ?></th>
                            <th><?= lang('Certifications.table.result') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($db_rows as $row) : ?>
                        <?php $is_future = empty($row['certification_link']); ?>
                        <tr class="<?= $is_future ? 'wishlisted' : 'completed' ?>">
                            <td class="c-date" data-sort="<?= $row['completed_date'] ?? '9999-12-31' ?>">
                                <?= !empty($row['completed_date']) ? format_date([$row['completed_date']], $locale) : '<i class="fa-solid fa-bullseye goal-mark" title="' . lang('Certifications.wishlisted') . '"></i>' ?>
                            </td>
                            <td class="c-type"><?= lang('Certifications.data.' . $row['certification_type']) ?></td>
                            <td class="c-title"><?= $row['certification_title'] ?></td>
                            <td class="c-body">
                                <?= $row['institution_name'] ?>
                                <?= empty($row['institution_native_name']) ? '' : '<span class="native">' . $row['institution_native_name'] . '</span>' ?>
                                <?= empty($row['country_code']) ? '' : '<span class="native">' . lang('Certifications.country.' . strtolower($row['country_code'])) . '</span>' ?>
                            </td>
                            <td class="c-docs">
                                <?php if (!empty($row['certification_link'])) : ?>
                                    <a class="doc-link" href="<?= $row['certification_link'] ?>" target="_blank" rel="noopener"><i class="fa-regular fa-file-pdf" aria-hidden="true"></i><?= lang('Certifications.document-type.certificate') ?></a>
                                <?php endif; ?>
                                <?php if (!empty($row['academic_result_link'])) : ?>
                                    <a class="doc-link" href="<?= $row['academic_result_link'] ?>" target="_blank" rel="noopener"><i class="fa-regular fa-file-pdf" aria-hidden="true"></i><?= lang('Certifications.document-type.transcript') ?></a>
                                <?php endif; ?>
                                <?php if (!empty($row['external_link'])) : ?>
                                    <a class="doc-link" href="<?= $row['external_link'] ?>" target="_blank" rel="noopener" aria-label="External link"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                                <?php endif; ?>
                            </td>
                            <td class="c-result"><?= $row['result_value'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="legend"><i class="fa-solid fa-bullseye goal-mark" aria-hidden="true"></i> <?= lang('Certifications.wishlisted') ?></p>
        </section>

        <section>
            <h2><?= lang('Certifications.cefr.title') ?></h2>
            <ul class="lang-list">
                <?php foreach (lang('BusinessCard.language.table') as $i => $row) : ?>
                    <?php
                    $level    = $languages[$i]['cefr'];
                    $isNative = 'Native' == $level;
                    $reached  = $isNative ? 6 : array_search($level, array_keys($cefr)) + 1;
                    ?>
                    <li class="lang-row">
                        <div class="lang-name"><span class="flag" aria-hidden="true"><?= $languages[$i]['flag'] ?></span><?= $row[0] ?></div>
                        <ol class="ladder<?= $isNative ? ' native' : '' ?>" aria-label="<?= $row[1] ?>">
                            <?php $k = 0; foreach ($cefr as $code => $name) : $k++; ?>
                                <li class="<?= $k <= $reached ? 'on' : '' ?><?= !$isNative && $k == $reached ? ' current' : '' ?>"><span><?= $code ?></span></li>
                            <?php endforeach; ?>
                        </ol>
                        <div class="lang-level">
                            <?php if ($isNative) : ?>
                                <strong><?= lang('Certifications.cefr.mother-tongue') ?></strong>
                            <?php else : ?>
                                <strong><?= $level ?></strong><?= $cefr[$level] ?>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="badge-wall">
            <h2><?= lang('Certifications.professional') ?></h2>
            <?php include "_professional_certifications.php"; ?>
        </section>
    </main>

    <footer class="page-foot">
        <?php $slug = "certifications"; include_once "_footer_menu.php"; ?>
    </footer>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const filter = document.getElementById('cert-filter');
        let currentState = 'all';
        const table = new DataTable('#certifications', {
            paging: false,
            info: false,
            language: {search: '', searchPlaceholder: '<?= lang('Certifications.table.title') ?>…'},
            layout: {topStart: filter, topEnd: 'search', bottomStart: null, bottomEnd: null}
        });
        DataTable.ext.search.push(function (settings, data, dataIndex) {
            if (currentState === 'all') {
                return true;
            }
            const isFuture = table.row(dataIndex).node().classList.contains('wishlisted');
            return currentState === (isFuture ? 'future' : 'completed');
        });
        filter.querySelectorAll('button').forEach(function (btn) {
            btn.addEventListener('click', function () {
                currentState = btn.dataset.state;
                filter.querySelectorAll('button').forEach(function (b) {
                    b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
                });
                table.draw();
            });
        });
    });
</script>
</body>
</html>
