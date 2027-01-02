<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= lang('PersonalLife.system.title') ?> - <?= lang('Home.system.website-name') ?></title>
    <meta name="description" content="<?= lang('PersonalLife.system.seo.description') ?>">
    <meta name="keywords" content="<?= lang('PersonalLife.system.seo.keywords') ?>">
    <meta name="author" content="<?= lang('Home.system.seo.author') ?>">
    <!-- Favicons -->
    <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
    <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
    <?php include '_fonts.php'; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/fontawesome-free-7.1.0-web/css/all.min.css') ?>" rel="stylesheet">
    <!-- hreflang -->
    <link rel="alternate" hreflang="en" href="<?= base_url('en/personal-life') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/personal-life') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/personal-life') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/personal-life') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/personal-life') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('personal-life') ?>"/>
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
$comma = get_comma($locale);
// "I’m a traveler, open-minded, curious"; Chinese and Japanese take no space after the subject
$occupations = array_map('trim', explode(',', lang('PersonalLife.sections.home.occupations')));
$i_am = lang('PersonalLife.sections.home.i-am-a') . (in_array($locale, ['ja', 'zh-TW']) ? '' : ' ') . implode($comma, $occupations);
$latest = 8; // trips shown before a filter is picked
$tally = [
    'box-1' => $country_count,
    'box-2' => $journey_distance['km'],
    'box-3' => count($galleries),
    'box-4' => $flight_cnt,
];
// Trips per country, most visited first
$trip_countries = array_count_values(array_merge(...array_column($galleries, 'countries')));
arsort($trip_countries);
// Trip titles are in the language of the place, so mark them up for the right glyphs
$title_lang = ['TW' => 'zh-TW', 'JP' => 'ja', 'TH' => 'th'];
?>
<body class="<?= $locale ?>">
<div class="life">
<?php $preview = $_GET['preview'] ?? null; $season = get_season($preview); $hero = base_url('assets/img/profile/personal-life-hero-' . $season); ?>
<header class="photo-hero" style="--photo-wide: url('<?= $hero ?>.webp'); --photo-tall: url('<?= $hero ?>-mobile.webp')">
    <div class="page">
        <?php include "_top_menu.php"; ?>
    </div>
    <div class="page photo-hero-text">
        <h1><?= lang('PersonalLife.sections.home.greetings') ?></h1>
        <p class="visually-hidden"><?= $i_am ?></p>
        <p aria-hidden="true"><?= lang('PersonalLife.sections.home.i-am-a') ?> <span id="typed"></span></p>
        <p class="profile-links">
            <a href="https://www.instagram.com/ratinanlee/" target="_blank" rel="noopener"><i class="fa-brands fa-instagram" aria-hidden="true"></i>Instagram</a>
            <a href="https://www.threads.com/@ratinanlee" target="_blank" rel="noopener"><i class="fa-brands fa-threads" aria-hidden="true"></i>Threads</a>
        </p>
    </div>
</header>
<div class="page">
    <main>
        <section class="life-about">
            <h2><?= lang('PersonalLife.sections.about.heading') ?></h2>
            <div>
                <p><?= lang('PersonalLife.sections.about.paragraph-1') ?></p>
                <p><?= lang('PersonalLife.sections.about.paragraph-2') ?></p>
            </div>
            <dl class="tally">
                <?php foreach ($tally as $box => $number) : ?>
                    <?php if ('box-2' == $box && 'en' == $locale) : ?>
                        <div>
                            <dt>Miles<br/><small>(<span class="purecounter" data-purecounter-end="<?= round($number) ?>"><?= number_format($number) ?></span> kilometers)</small></dt>
                            <dd class="purecounter" data-purecounter-end="<?= round($journey_distance['mile']) ?>"><?= number_format($journey_distance['mile']) ?></dd>
                        </div>
                    <?php else: ?>
                        <div>
                            <dt><?= lang('PersonalLife.sections.about.' . $box) ?></dt>
                            <dd class="purecounter" data-purecounter-end="<?= round($number) ?>"><?= number_format($number) ?></dd>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </dl>
        </section>

        <section id="gallery">
            <h2><?= lang('PersonalLife.sections.gallery.heading') ?></h2>
            <div class="filters" role="group" aria-label="<?= lang('PersonalLife.sections.gallery.title') ?>">
                <button type="button" data-filter="latest" aria-pressed="true"><?= lang('PersonalLife.sections.gallery.filters.latest') ?> <span><?= min($latest, count($galleries)) ?></span></button>
                <button class="d-none" type="button" data-filter="" aria-pressed="false"><?= lang('PersonalLife.sections.gallery.filters.all') ?> <span><?= count($galleries) ?></span></button>
                <?php foreach ($trip_countries as $code => $count) : ?>
                    <button type="button" data-filter="<?= $code ?>" aria-pressed="false">
                        <img class="flag-icon" alt="<?= $code ?>" src="<?= base_url('assets/img/flag/' . strtolower($code) . '.svg') ?>" />&nbsp;
                        <?= lang('PersonalLife.country.' . $code) ?> <span><?= $count ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <ul class="trips">
                <?php $last_year = ''; ?>
                <?php foreach ($galleries as $i => $trip) : ?>
                    <?php
                    $year   = substr($trip['dates'][0], 0, 4);
                    $month  = format_date([substr($trip['dates'][0], 0, 7) . '-00'], $locale); // month only: exact dates stay private
                    $places = esc(implode($comma, array_map(fn($place) => lang('PersonalLife.locations.' . $place), $trip['locations'])));
                    $lang   = isset($title_lang[$trip['country']]) ? ' lang="' . $title_lang[$trip['country']] . '"' : '';
                    $title  = '<span' . $lang . '>' . esc($trip['title']) . '</span>';
                    $image  = base_url('assets/img/gallery/' . $trip['code'] . '.webp');
                    // Gallery first, then the Junrei posts; shown under the photo and again in the popup
                    $links = '';
                    if (!empty($trip['link'])) {
                        $links .= '<li><a href="' . esc($trip['link'], 'attr') . '" target="_blank" rel="noopener"><i class="fa-solid fa-images" aria-hidden="true"></i><span>' . lang('PersonalLife.gallery') . '</span></a></li>';
                    }
                    foreach ($trip['junrei'] ?? [] as $junrei) {
                        $links .= '<li><a href="' . esc($junrei['link'], 'attr') . '" target="_blank" rel="noopener"><i class="fa-solid fa-heart" aria-hidden="true"></i><span><span class="visually-hidden">' . lang('PersonalLife.sections.bucket-list.filters.pilgrimage') . ': </span><span' . $lang . '>' . esc($junrei['title']) . '</span></span></a></li>';
                    }
                    $links = $links ? '<ul class="trip-links">' . $links . '</ul>' : '';
                    ?>
                    <li class="trip<?= $year != $last_year ? ' year-start' : '' ?>" data-year="<?= $year ?>" data-tags="<?= implode(' ', $trip['countries']) ?><?= $i < $latest ? ' latest' : '' ?>"<?= $i < $latest ? '' : ' hidden' ?>>
                        <span class="trip-year"><?= trim(format_date([$year . '-00-00'], $locale)) ?></span>
                        <a class="shot" href="<?= $image ?>">
                            <img src="<?= $image ?>" alt="" width="900" height="600" loading="lazy">
                            <span class="trip-title">
                                <?php foreach($trip['countries'] as $trip_country_code) : ?>
                                    <img class="flag-icon float-end ms-1" alt="<?= $trip_country_code ?>" src="<?= base_url('assets/img/flag/' . strtolower($trip_country_code) . '.svg') ?>" />
                                <?php endforeach; ?>
                                <?= $title ?>
                            </span>
                            <span class="trip-meta"><?= $month ?><br><?= $places ?></span>
                        </a>
                        <?= $links ?>
                        <template>
                            <strong class="shot-title"><?= $title ?></strong>
                            <ul class="shot-notes"><li><?= $month ?></li><li><?= $places ?></li></ul>
                            <?= $links ?>
                        </template>
                    </li>
                    <?php $last_year = $year; ?>
                <?php endforeach; ?>
            </ul>
        </section>

        <section id="bucket-list">
            <h2><?= lang('PersonalLife.sections.bucket-list.heading') ?> <span class="wish-count"><?= array_sum($bucket_list_cat_chk_cnt) ?>/<?= array_sum($bucket_list_cat_cnt) ?></span></h2>
            <div class="cert-slider">
                <div class="wish-head">
                    <h3 id="wish-latest"><?= lang('PersonalLife.sections.gallery.filters.latest') ?> <span class="wish-count"><?= count($bucket_list_latest) ?></span></h3>
                    <div class="cert-nav" hidden>
                        <div class="cert-track" aria-hidden="true"><span></span></div>
                        <button type="button" data-step="-1" aria-label="<?= lang('Home.previous') ?>"></button>
                        <button type="button" data-step="1" aria-label="<?= lang('Home.next') ?>"></button>
                    </div>
                </div>
                <ul class="cert-badges" aria-labelledby="wish-latest">
                    <?php foreach ($bucket_list_latest as $item) : ?>
                        <?php include "_wish.php"; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php include "_slider.php"; ?>
            <p class="more"><a href="<?= base_url($locale . '/bucket-list') ?>"><?= lang('Home.system.pages.bucket-list') ?></a></p>
        </section>

        <section id="travel-map">
            <h2><?= lang('PersonalLife.sections.map.heading') ?></h2>
            <div class="filters" role="group" aria-label="<?= lang('PersonalLife.sections.map.title') ?>">
                <button type="button" data-country="" aria-pressed="true"><?= lang('PersonalLife.sections.gallery.filters.all') ?></button>
                <?php foreach ($visited_regions as $code => $regions) : ?>
                    <button type="button" data-country="<?= $code ?>" aria-pressed="false">
                        <img class="flag-icon" alt="<?= $code ?>" src="<?= base_url('assets/img/flag/' . strtolower($code) . '.svg') ?>" />&nbsp;
                        <?= lang('PersonalLife.country.' . $code) ?><?= (isset($first_visited[$code]) ? ' (' . calculate_years([$first_visited[$code]], $locale) . ')' : '') ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="travel-map" id="map"></div>
            <ul class="map-key">
                <li><?= lang('PersonalLife.sections.map.country') ?></li>
                <li class="map-key-region"><?= lang('PersonalLife.sections.map.region') ?></li>
                <li class="map-key-city"><?= lang('PersonalLife.sections.map.city') ?></li>
                <li class="map-key-wish"><?= lang('PersonalLife.sections.map.wish-country') ?></li>
                <li class="map-key-wish-city"><?= lang('PersonalLife.sections.map.wish-city') ?></li>
                <li class="map-key-flight"><?= lang('PersonalLife.sections.map.flight') ?></li>
                <li class="map-key-rail"><?= lang('PersonalLife.sections.bucket-list.train') ?></li>
            </ul>
            <p class="map-regions" lang="en" aria-live="polite"></p>
        </section>

        <?php include "_trivia.php"; ?>

        <section class="life-about" id="beyond">
            <h2><?= lang('PersonalLife.sections.beyond.heading') ?></h2>
            <div>
                <p><?= lang('PersonalLife.sections.beyond.paragraph-1') ?></p>
                <p><?= lang('PersonalLife.sections.beyond.paragraph-2') ?></p>
            </div>
            <div class="d-none">
                <img class="life-cover" src="<?= base_url('assets/img/fiction/gravitas-nostra.webp') ?>" alt="<?= lang('PersonalLife.sections.beyond.cover') ?>" width="1190" height="1684" loading="lazy">
            </div>
        </section>
    </main>

    <?php include "_lightbox.php"; ?>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
</div>
<script src="<?= base_url('assets/vendor/typed.js/typed.umd.js') ?>"></script>
<script src="<?= base_url('assets/js/typed-whole-chars.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/typed-whole-chars.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/@srexi/purecounterjs@1.5.0/dist/purecounter_vanilla.js" integrity="sha384-v4ucdM+yXOiQCffr1eJAjJPUVaeCw/Zz4vIGVaqWKBQ+KKkG+QujWt9vHnLa7N3Y" crossorigin="anonymous"></script>
<script>
    (() => {
        // Without motion, the numbers stay as printed and the typed line shows its full text
        const occupations = <?= json_encode($occupations) ?>;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.getElementById('typed').textContent = occupations.join('<?= $comma ?>');
        } else {
            new Typed('#typed', {strings: occupations, loop: true, typeSpeed: 100, backSpeed: 50, backDelay: 2000});
            if (window.PureCounter) new PureCounter({duration: 2, separator: ',', formater: 'en-US'}); // from a CDN, so it may be missing
        }

        // Filters: hide what doesn't match, then put each year back on the first trip still showing
        document.querySelectorAll('.filters').forEach((bar) => {
            const section = bar.closest('section');
            bar.addEventListener('click', (e) => {
                const button = e.target.closest('button');
                if (!button) return;
                bar.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', b === button));
                let year = '';
                section.querySelectorAll('[data-tags]').forEach((item) => {
                    item.hidden = button.dataset.filter && !item.dataset.tags.split(' ').includes(button.dataset.filter);
                    if (item.hidden || !item.dataset.year) return;
                    item.classList.toggle('year-start', item.dataset.year !== year);
                    year = item.dataset.year;
                });
            });
        });
    })();
</script>
<?php include "_travel_map.php"; ?>
<?php include "_aos.php"; ?>
<?php include "_seasonal.php"; ?>
</body>
</html>
