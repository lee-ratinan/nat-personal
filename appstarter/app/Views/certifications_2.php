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
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap"
              rel="stylesheet">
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
    <link rel="alternate" hreflang="en" href="<?= base_url('en/certifications') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/certifications') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/certifications') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/certifications') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/certifications') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('business-card') ?>"/>
    <link rel="canonical" href="<?= current_url() ?>">
    <link href="https://cdn.datatables.net/v/dt/dt-3.0.0/datatables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/v/dt/dt-3.0.0/datatables.min.js"></script>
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
$cert_rows = certification_rows();
$done_dates = array_column($cert_rows, 'completed_date'); // future plans have no date
$max_date = max($done_dates);
// Track layout: 'path' tracks draw a connecting line (a real progression), 'set' tracks are collections.
$track_groups = [
    'academic'     => ['school' => 'path', 'university' => 'path', 'ntu-courses' => 'set'],
    'professional' => ['scrum-master' => 'path', 'product-owner' => 'path', 'agile-leadership' => 'set', 'google' => 'set', 'google-ai' => 'path', 'aws' => 'set', 'claude' => 'set'],
];
$lang_tracks = [0 => 'english', 2 => 'mandarin', 3 => 'japanese']; // index into BusinessCard.language.table
$known_tracks = array_merge($lang_tracks, ...array_map('array_keys', array_values($track_groups)));
$by_track = [];
foreach ($cert_rows as $row) {
    // a track missing from the lists above still shows, under "others"
    $by_track[in_array($row['track'], $known_tracks) ? $row['track'] : 'others'][] = $row;
}
foreach ($by_track as &$rows) {
    usort($rows, fn($a, $b) => strcmp($a['completed_date'] ?? '9999-12-31', $b['completed_date'] ?? '9999-12-31'));
}
unset($rows);
if (!empty($by_track['others'])) {
    $track_groups['professional']['others'] = 'set';
}
// "PSM I (Professional Scrum Master)" -> "PSM I"; "English: General English Test (TU-GET)" -> "TU-GET"
$short_title = function (array $row): string {
    $t = $row['certification_title'];
    if (false !== ($pos = strpos($t, ': '))) {
        $t = substr($t, $pos + 2);
    }
    if (preg_match('/\(([A-Z][A-Z-]+)\)\s*$/u', $t, $m)) {
        return $m[1];
    }
    $t = trim(preg_replace('/\s*[(（].*$/u', '', $t));
    return in_array($row['track'], ['google', 'aws']) ? preg_replace('/^(Google|AWS)\s+/', '', $t) : $t;
};
$render_steps = function (array $rows, string $kind) use ($short_title, $locale) {
    if (empty($rows)) {
        return;
    }
    ?>
    <<?= 'path' == $kind ? 'ol' : 'ul' ?> class="steps <?= $kind ?>">
        <?php foreach ($rows as $row) : ?>
            <?php $done = !empty($row['completed_date']); ?>
            <li class="step <?= $done ? 'done' : 'goal' ?>">
                <span class="step-title">
                    <?php if (!empty($row['certification_link'])) : ?>
                        <a href="<?= $row['certification_link'] ?>" target="_blank" rel="noopener"><?= $short_title($row) ?></a>
                    <?php else : ?>
                        <span tabindex="0"><?= $short_title($row) ?></span>
                    <?php endif; ?>
                </span>
                <span class="step-detail">
                    <strong><?= $row['certification_title'] ?></strong>
                    <span><?= $row['institution_name'] ?><?= empty($row['institution_native_name']) ? '' : ' (' . $row['institution_native_name'] . ')' ?><?= empty($row['country_code']) ? '' : get_comma($locale) . lang('Certifications.country.' . strtolower($row['country_code'])) ?></span>
                    <span><?= $done ? format_date([$row['completed_date']], $locale) : lang('Certifications.wishlisted') ?></span>
                </span>
                <span class="step-meta"><?php if (!empty($row['institution_code'])) : ?><span class="step-org"><?= $row['institution_code'] ?></span><br/><?php endif; ?><?= $done ? calculate_years([(int) substr($row['completed_date'], 0, 4)], $locale) : lang('Certifications.wishlisted') ?></span>
                <?php if (!empty($row['result_value'])) : ?>
                    <span class="step-meta"><?= $row['result_value'] ?></span>
                <?php endif; ?>
                <?php if (!empty($row['academic_result_link'])) : ?>
                    <a class="step-meta" href="<?= $row['academic_result_link'] ?>" target="_blank" rel="noopener"><?= lang('Certifications.document-type.transcript') ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </<?= 'path' == $kind ? 'ol' : 'ul' ?>>
    <?php
};
?>
<body class="<?= $locale ?>">
<div class="page">
    <?php $slug = "certifications"; include "_top_menu.php"; ?>

    <header class="page-head">
        <h1><?= lang('Certifications.title') ?></h1>
        <p><?= format_date([$max_date], $locale) ?></p>
    </header>

    <main>
        <?php foreach ($track_groups as $group => $tracks) : ?>
            <section>
                <h2><?= lang('Certifications.' . $group) ?></h2>
                <ul class="tracks">
                    <?php foreach ($tracks as $track => $kind) : ?>
                        <?php if (empty($by_track[$track])) continue; ?>
                        <?php
                        $main   = array_filter($by_track[$track], fn($r) => empty($r['track_extra']));
                        $extras = array_filter($by_track[$track], fn($r) => !empty($r['track_extra']));
                        ?>
                        <li class="track">
                            <h3 class="track-name"><?= 'others' == $track ? lang('Certifications.others') : lang('Certifications.tracks.' . $track) ?></h3>
                            <div>
                                <?php $render_steps($main, $kind); ?>
                                <?php if ($extras) : ?>
                                    <div class="extras"><?php $render_steps($extras, 'set'); ?></div>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>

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
                        <?php if (isset($lang_tracks[$i])) : ?>
                            <div class="lang-tests"><?php $render_steps($by_track[$lang_tracks[$i]] ?? [], 'path'); ?></div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <details class="all-records">
                <summary><?= lang('Certifications.all-records') ?></summary>
                <div class="segmented" id="cert-filter" role="group" aria-label="<?= lang('Certifications.hide-toggle') ?>">
                    <button type="button" data-state="all" aria-pressed="true"><?= lang('Certifications.states.all') ?> (<?= count($cert_rows) ?>)</button>
                    <button type="button" data-state="completed" aria-pressed="false"><?= lang('Certifications.states.completed') ?> (<?= count($done_dates) ?>)</button>
                    <button type="button" data-state="future" aria-pressed="false"><?= lang('Certifications.states.future') ?> (<?= count($cert_rows) - count($done_dates) ?>)</button>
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
                    <?php foreach ($cert_rows as $row) : ?>
                        <?php $is_future = empty($row['completed_date']); ?>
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
                            <td class="c-result"><?= $row['result_value'] ?? '' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <p class="legend"><i class="fa-solid fa-bullseye goal-mark" aria-hidden="true"></i> <?= lang('Certifications.wishlisted') ?></p>
            </details>
        </section>

        <section class="badge-wall">
            <h2><?= lang('Certifications.badges') ?> <sup><a href="https://www.credly.com/users/ratinanlee" target="_blank">credly.com</a></sup></h2>
            <?php include "_professional_certifications.php"; ?>
        </section>
    </main>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
<?php include "_aos.php"; ?>
</body>
<script>
    // After the tracks wrap: stop the line at each row's end, and pull hover cards back inside the page
    function fitTracks() {
        const edge = document.querySelector('main').getBoundingClientRect().right;
        document.querySelectorAll('.step').forEach(function (step) {
            const next = step.nextElementSibling;
            step.classList.toggle('row-end', !!next && next.offsetTop > step.offsetTop);
            const card = step.querySelector('.step-detail');
            card.style.marginLeft = '';
            card.style.marginLeft = Math.min(0, edge - card.getBoundingClientRect().right) + 'px';
        });
    }
    window.addEventListener('load', fitTracks);
    window.addEventListener('resize', fitTracks);
    document.fonts.ready.then(fitTracks);

    document.addEventListener("DOMContentLoaded", function () {
        const filter = document.getElementById('cert-filter');
        let currentState = 'all';
        const table = new DataTable('#certifications', {
            paging: false,
            info: false,
            autoWidth: false,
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
</html>
