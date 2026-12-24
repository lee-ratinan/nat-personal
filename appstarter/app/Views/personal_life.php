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
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if ('en' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <?php elseif ('th' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wdth,wght@87.5,100..900&family=Sarabun:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <?php elseif ('zh-TW' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+TC:wght@100..900&display=swap" rel="stylesheet">
    <?php elseif ('ja' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@100..900&display=swap" rel="stylesheet">
    <?php else : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Shavian&display=swap" rel="stylesheet">
    <?php endif; ?>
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
// Bucket list by category; done ones come first in the data
$wishes = array_fill_keys(array_keys($bucket_list_cat_cnt), []);
foreach ($bucket_list_data as $item) {
    $wishes[$item['filter']][] = $item;
}
?>
<body class="<?= $locale ?>">
<div class="life">
<?php $season = get_season(); $hero = base_url('assets/img/profile/personal-life-hero-' . $season); ?>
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
                            <dt>Miles<br/><small>(<?= number_format($number) ?> kilometers)</small></dt>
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
                <button type="button" data-filter="" aria-pressed="false"><?= lang('PersonalLife.sections.gallery.filters.all') ?> <span><?= count($galleries) ?></span></button>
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
                    $title  = '<span' . (isset($title_lang[$trip['country']]) ? ' lang="' . $title_lang[$trip['country']] . '"' : '') . '>' . esc($trip['title']) . '</span>';
                    $image  = base_url('assets/img/gallery/' . $trip['code'] . '.webp');
                    ?>
                    <li class="trip<?= $year != $last_year ? ' year-start' : '' ?>" data-year="<?= $year ?>" data-tags="<?= implode(' ', $trip['countries']) ?><?= $i < $latest ? ' latest' : '' ?>"<?= $i < $latest ? '' : ' hidden' ?>>
                        <span class="trip-year"><?= trim(format_date([$year . '-00-00'], $locale)) ?></span>
                        <a class="shot" href="<?= $image ?>">
                            <img src="<?= $image ?>" alt="" width="900" height="600" loading="lazy">
                            <span class="trip-title">
                                <?php foreach($trip['countries'] as $trip_country_code) : ?>
                                    <img class="flag-icon float-end" alt="<?= $trip_country_code ?>" src="<?= base_url('assets/img/flag/' . strtolower($trip_country_code) . '.svg') ?>" />
                                <?php endforeach; ?>
                                <?= $title ?>
                            </span>
                            <span class="trip-meta"><?= $month ?><br><?= $places ?></span>
                        </a>
                        <template>
                            <strong class="shot-title"><?= $title ?></strong>
                            <ul class="shot-notes"><li><?= $month ?></li><li><?= $places ?></li></ul>
                            <?php if (!empty($trip['link'])) : ?>
                                <a class="shot-more" href="<?= str_replace('[[LOCALE]]', $locale, $trip['link']) ?>" target="_blank" rel="noopener"><?= lang('PersonalLife.trip.title') ?></a>
                            <?php endif; ?>
                        </template>
                    </li>
                    <?php $last_year = $year; ?>
                <?php endforeach; ?>
            </ul>
        </section>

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
                            <li class="wish">
                                <?php if (!empty($item['info'])) : ?>
                                    <?php
                                    $image = base_url('assets/img/bucket-lists/' . $item['code'] . '.webp');
                                    $notes = array_map(fn($info) => esc(str_replace('@', ' ', $info['detail'])), $item['info']);
                                    ?>
                                    <a class="shot" href="<?= $image ?>">
                                        <img src="<?= $image ?>" alt="" width="900" height="600" loading="lazy">
                                        <span class="trip-title"><?= esc($item['title']) ?></span>
                                        <span class="trip-meta"><?= end($notes) // first time; the popup lists them all ?></span>
                                    </a>
                                    <template>
                                        <strong class="shot-title"><?= esc($item['title']) ?></strong>
                                        <ul class="shot-notes"><li><?= implode('</li><li>', $notes) ?></li></ul>
                                    </template>
                                <?php else : ?>
                                    <span class="wish-frame"><?= esc($item['title']) ?></span>
                                    <span class="trip-meta"><?= lang('Certifications.states.future') ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
            <?php include "_slider.php"; ?>
        </section>

        <section id="travel-map">
            <h2><?= lang('PersonalLife.sections.map.heading') ?></h2>
            <div class="filters" role="group" aria-label="<?= lang('PersonalLife.sections.map.title') ?>">
                <button type="button" data-country="" aria-pressed="true"><?= lang('PersonalLife.sections.gallery.filters.all') ?></button>
                <?php foreach ($visited_regions as $code => $regions) : ?>
                    <button type="button" data-country="<?= $code ?>" aria-pressed="false">
                        <img class="flag-icon" alt="<?= $code ?>" src="<?= base_url('assets/img/flag/' . strtolower($code) . '.svg') ?>" />&nbsp;
                        <?= lang('PersonalLife.country.' . $code) ?><?= $regions ? ' <span>' . count($regions) . '</span>' : '' ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="travel-map" id="map"></div>
            <ul class="map-key">
                <li><?= lang('PersonalLife.sections.map.country') ?></li>
                <li class="map-key-region"><?= lang('PersonalLife.sections.map.region') ?></li>
            </ul>
            <p class="map-regions" lang="en" aria-live="polite"></p>
        </section>

        <section class="life-about" id="beyond">
            <h2><?= lang('PersonalLife.sections.beyond.heading') ?></h2>
            <div>
                <p><?= lang('PersonalLife.sections.beyond.paragraph-1') ?></p>
                <p><?= lang('PersonalLife.sections.beyond.paragraph-2') ?></p>
            </div>
            <div>
                <img class="life-cover" src="<?= base_url('assets/img/fiction/gravitas-nostra.webp') ?>" alt="<?= lang('PersonalLife.sections.beyond.cover') ?>" width="1190" height="1684" loading="lazy">
            </div>
        </section>
    </main>

    <dialog class="lightbox" aria-label="<?= lang('PersonalLife.gallery') ?>">
        <img src="data:," alt="">
        <div class="lightbox-foot">
            <div class="lightbox-caption" aria-live="polite"></div>
            <div class="lightbox-nav">
                <button type="button" data-step="-1"><?= lang('Home.previous') ?></button>
                <button type="button" data-step="1"><?= lang('Home.next') ?></button>
                <button type="button" data-close><?= lang('Home.close') ?></button>
            </div>
        </div>
    </dialog>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
</div>
<script src="<?= base_url('assets/vendor/typed.js/typed.umd.js') ?>"></script>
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

        const caption = (link) => link.parentElement.querySelector('template').content.cloneNode(true);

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

        // Lightbox: steps through whatever is showing in the same list
        const box = document.querySelector('.lightbox');
        const photo = box.querySelector('img');
        let links = [], index = 0;
        function open(i) {
            index = (i + links.length) % links.length;
            photo.src = links[index].href;
            box.querySelector('.lightbox-caption').replaceChildren(caption(links[index]));
            photo.alt = box.querySelector('.shot-title').textContent;
        }
        document.querySelector('main').addEventListener('click', (e) => {
            const link = e.target.closest('.shot');
            if (!link || e.metaKey || e.ctrlKey || e.shiftKey) return;
            e.preventDefault();
            links = [...link.closest('ul').querySelectorAll('li:not([hidden]) > .shot')];
            open(links.indexOf(link));
            box.showModal();
        });
        box.addEventListener('click', (e) => {
            if (e.target === box || e.target.closest('[data-close]')) box.close();
            const step = e.target.closest('[data-step]');
            if (step) open(index + Number(step.dataset.step));
        });
        box.addEventListener('keydown', (e) => {
            if ('ArrowLeft' === e.key) open(index - 1);
            if ('ArrowRight' === e.key) open(index + 1);
        });
        box.addEventListener('close', () => links[index].focus()); // return to the photo last seen
    })();
</script>
<?php include "_travel_map.php"; ?>
<?php include "_aos.php"; ?>
<?php include "_seasonal.php"; ?>
</body>
</html>
