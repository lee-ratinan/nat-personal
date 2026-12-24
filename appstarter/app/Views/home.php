<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= lang('Home.system.pages.home') ?> - <?= lang('Home.system.website-name') ?></title>
    <meta name="description" content="<?= lang('Home.system.seo.description') ?>">
    <meta name="keywords" content="<?= lang('Home.system.seo.keywords') ?>">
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
    <link rel="alternate" hreflang="en" href="<?= base_url('en') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url() ?>"/>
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
$experience_years = date('Y') - 2012;
$occupations      = array_map('trim', explode(',', lang('Home.sections.home.occupations')));
$comma            = get_comma($locale);
// Chinese and Japanese take no space after the subject
$i_am  = lang('Home.sections.home.i-am-a') . (in_array($locale, ['ja', 'zh-TW']) ? '' : ' ') . implode($comma, $occupations);
$facts = [
    lang('Home.sections.about.counts.certificates') => count(array_column(certification_rows(), 'completed_date')), // future plans have no date
];
foreach (lang('Home.sections.about.boxes') as $i => $box) {
    $facts[$box['label']] = lang('Home.sections.about.boxes.' . $i . '.value', [$experience_years]);
}
$studying = array_filter(certification_rows('home'), fn($cert) => empty($cert['completed_date']));
?>
<body class="<?= $locale ?>">
<header class="photo-hero home-hero">
    <div class="page">
        <?php include "_top_menu.php"; ?>
    </div>
    <div class="page photo-hero-text">
        <h1><?= lang('Home.sections.home.greetings') ?></h1>
        <p class="visually-hidden"><?= $i_am ?></p>
        <p aria-hidden="true"><?= lang('Home.sections.home.i-am-a') ?> <span id="typed"></span></p>
        <p class="profile-links">
            <a href="https://www.linkedin.com/in/ratinanlee" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin" aria-hidden="true"></i>LinkedIn</a>
            <a href="https://github.com/lee-ratinan" target="_blank" rel="noopener"><i class="fa-brands fa-github" aria-hidden="true"></i>GitHub</a>
            <a href="https://www.instagram.com/ratinanlee/" target="_blank" rel="noopener"><i class="fa-brands fa-instagram" aria-hidden="true"></i>Instagram</a>
        </p>
    </div>
</header>
<div class="page">
    <main>
        <section id="about" class="home-about">
            <div>
                <h2><?= lang('Home.sections.about.about-me') ?></h2>
                <p class="home-lede"><?= lang('Home.sections.about.main-paragraph') ?></p>
                <h3><?= lang('Home.sections.about.secondary.title') ?></h3>
                <p><?= lang('Home.sections.about.secondary.paragraph-1') ?></p>
                <p><?= lang('Home.sections.about.secondary.paragraph-2') ?></p>
            </div>
            <div>
                <img class="mx-auto" src="<?= base_url('assets/img/profile/profile-img.webp') ?>" width="876" height="876" alt="<?= lang('Home.sections.about.ratinan-lee') ?>">
                <dl>
                    <?php foreach ($facts as $label => $value) : ?>
                        <div><dt><?= $label ?></dt><dd><?= $value ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </section>

        <section id="now">
            <h2><?= lang('Home.sections.now.title') ?></h2>
            <dl class="now">
                <div>
                    <dt>💼 <?= lang('Home.sections.now.work') ?></dt>
                    <dd><?= lang('Home.sections.resume.experience.records.1.title') ?></dd>
                    <dd class="muted"><?= lang('Home.sections.now.career', [$experience_years]) ?></dd>
                    <dd><a href="<?= base_url($locale . '/portfolio') ?>"><?= lang('Home.sections.portfolio.title') ?></a></dd>
                </div>
                <?php if ($studying) : ?>
                    <div>
                        <dt>📚 <?= lang('Home.sections.now.study') ?></dt>
                        <dd>&middot; <?= implode('<br>&middot; ', array_column($studying, 'certification_title')) ?></dd>
                        <dd><a href="<?= base_url($locale . '/certifications') ?>"><?= lang('Certifications.title') ?></a></dd>
                    </div>
                <?php endif; ?>
                <?php if ($wishes_left) : ?>
                    <div>
                        <dt>🛫 <?= lang('Home.sections.now.travel') ?></dt>
                        <dd><?= lang('Home.sections.now.wishes', [$wishes_left]) ?></dd>
                        <dd><a href="<?= base_url($locale . '/personal-life#bucket-list') ?>"><?= lang('Home.system.pages.personal-life') ?></a></dd>
                    </div>
                <?php endif; ?>
            </dl>
        </section>

        <section>
            <figure class="pull">
                <blockquote lang="en">“I’ve no doubt that Nat will always value add to whichever team he works with or manages.”</blockquote>
                <figcaption>I. Tan, Secretlab<br><a href="<?= base_url($locale . '/portfolio#tab-reviews') ?>"><?= lang('Portfolio.reviews.title') ?></a></figcaption>
            </figure>
        </section>

        <section id="latest">
            <h2><?= lang('PersonalLife.sections.gallery.filters.latest') ?></h2>
            <div class="tiles">
                <?php if ($trip) : ?>
                    <a class="tile" href="<?= base_url($locale . '/personal-life#gallery') ?>">
                        <img src="<?= base_url('assets/img/gallery/' . $trip['code'] . '.webp') ?>" alt="" loading="lazy">
                        <span class="tile-title"><?= esc($trip['title']) ?></span>
                        <?php // month only: exact dates stay private ?>
                        <span class="tile-meta"><?= format_date([substr($trip['dates'][0], 0, 7) . '-00'], $locale) ?><br><?= esc(implode($comma, array_map(fn($place) => lang('PersonalLife.locations.' . $place), $trip['locations']))) ?></span>
                    </a>
                <?php endif; ?>
                <div id="wordpress-posts"></div>
            </div>
            <p class="more"><a href="<?= base_url($locale . '/blog') ?>"><?= lang('Portfolio.blog.title') ?></a></p>
        </section>
    </main>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
<?php include "_latest_posts.php"; ?>
<script src="<?= base_url('assets/vendor/typed.js/typed.umd.js') ?>"></script>
<script>
    (() => {
        // Without motion, the typed line shows its full text
        const occupations = <?= json_encode($occupations) ?>;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.getElementById('typed').textContent = occupations.join('<?= $comma ?>');
        } else {
            new Typed('#typed', {strings: occupations, loop: true, typeSpeed: 100, backSpeed: 50, backDelay: 2000});
        }
    })();
</script>
<?php include "_aos.php"; ?>
<?php include "_seasonal.php"; ?>
</body>
</html>
