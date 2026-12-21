<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= lang('Home.sections.portfolio.title') ?> - <?= lang('Home.system.website-name') ?></title>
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
    <link rel="alternate" hreflang="en" href="<?= base_url('en/portfolio') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/portfolio') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/portfolio') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/portfolio') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/portfolio') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('portfolio') ?>"/>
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
        [hidden] { display: none !important; }

        .page { max-width: 1040px; margin: 0 auto; padding: 0 1.25rem; }
        .muted { color: var(--muted); }
        h2 { font-size: 1.375rem; font-weight: 500; letter-spacing: -.01em; margin: 0 0 1.5rem; }
        h3 { font-size: 1.0625rem; font-weight: 600; margin: 2rem 0 .75rem; }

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

        /* ---------- Profile header ---------- */
        .banner { width: 100%; height: 240px; object-fit: cover; object-position: right center; border-radius: 12px; display: block; }
        .profile { display: flex; gap: 1.75rem; align-items: flex-end; margin: -72px 0 0 2rem; }
        .avatar {
            width: 160px; height: 160px; border-radius: 50%; object-fit: cover; flex: none;
            border: 5px solid var(--paper); background: var(--paper);
        }
        .profile h1 {
            font-size: clamp(2rem, 4.5vw, 3rem); font-weight: 300; letter-spacing: -.02em;
            line-height: 1.1; margin: 0 0 .5rem;
        }
        .profile-links { display: flex; flex-wrap: wrap; gap: .25rem 1.25rem; font-size: .875rem; margin: 0; }
        .profile-links a { color: var(--muted); text-decoration: none; }
        .profile-links a:hover { color: var(--ink); }
        .profile-links i { margin-right: .35rem; }
        .lede { max-width: 40rem; color: var(--muted); font-size: 1.0625rem; margin: 2rem 0 0; }

        /* ---------- Tabs ---------- */
        .tabs { display: flex; gap: 2rem; border-bottom: 1px solid var(--line); margin: 2.5rem 0 0; overflow-x: auto; }
        .tabs button {
            border: 0; background: none; font: inherit; color: var(--muted);
            padding: .75rem 0; margin-bottom: -1px; border-bottom: 2px solid transparent; white-space: nowrap;
        }
        .tabs button:hover { color: var(--ink); }
        .tabs button[aria-selected="true"] { color: var(--ink); border-bottom-color: var(--ink); }

        .tab-page > section { padding: 3rem 0; }
        .tab-page > section + section { border-top: 1px solid var(--line); }

        /* ---------- Tiles (case studies + blog posts) ---------- */
        .tiles { display: grid; grid-template-columns: repeat(auto-fill, minmax(13rem, 1fr)); gap: 2rem 1.5rem; align-items: start; }
        .tile {
            display: block; text-align: left; border: 0; padding: 0; background: none; font: inherit;
            color: var(--ink); text-decoration: none;
        }
        .tile img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 8px; display: block; margin-bottom: .875rem; transition: opacity .2s; }
        .tile:hover img { opacity: .85; }
        .tile-title { display: block; font-weight: 500; line-height: 1.4; }
        .tile-meta { display: block; font-size: .8125rem; color: var(--muted); margin-top: .35rem; }
        .tile[aria-pressed="true"] .tile-title { color: var(--seal); }
        .tile[aria-pressed="true"] img { outline: 2px solid var(--seal); outline-offset: 3px; }
        .more { margin-top: 2rem; font-size: .9375rem; }

        /* ---------- Story detail ---------- */
        .story { max-width: 42rem; margin-top: 3rem; padding-top: 3rem; border-top: 1px solid var(--line); scroll-margin-top: 1.5rem; }
        .story img { width: 100%; border-radius: 8px; margin-bottom: 1.5rem; }
        .story h2 { font-size: 1.75rem; font-weight: 400; }
        .story ul { padding-left: 1.25rem; }
        .story li { margin-bottom: .4rem; }

        /* ---------- About ---------- */
        .intro { max-width: 42rem; }
        .intro .name { font-size: 1.125rem; font-weight: 600; margin-bottom: 0; }
        .cols { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; }
        .entries { list-style: none; margin: 0; padding: 0; }
        .entry { display: grid; grid-template-columns: 48px 1fr; gap: 1rem; padding: 1rem 0; border-top: 1px solid var(--line); }
        .entry:first-child { border-top: 0; padding-top: 0; }
        .entry > img { width: 48px; height: 48px; object-fit: contain; border-radius: 8px; background: #fff; padding: 4px; box-shadow: 0 0 0 1px var(--line); }
        .entry strong { display: block; font-weight: 600; line-height: 1.4; }
        .entry span { display: block; font-size: .9375rem; }
        .entry .meta { font-size: .8125rem; color: var(--muted); margin-top: .2rem; }
        .entry ul { list-style: none; padding: 0; margin: .5rem 0 0; font-size: .875rem; }
        .entry ul li { margin-bottom: .5rem; }
        .entry ul ul { margin: .15rem 0 0; color: var(--muted); }
        .entry ul ul li { margin: 0; }
        .photo { width: 100%; max-width: 320px; border-radius: 8px; margin-top: 1.5rem; display: block; }

        .pull { max-width: 40rem; margin: 0 auto; text-align: center; }
        .pull h2 { font-size: 1.625rem; font-weight: 300; letter-spacing: -.01em; line-height: 1.35; }
        .pull p { color: var(--muted); margin: 0; }

        /* ---------- Badge wall (overrides shared partial on this page) ---------- */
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

        /* ---------- Reviews ---------- */
        .review { margin: 0 0 2rem; padding-left: 1.25rem; border-left: 2px solid var(--line); }
        .review blockquote { margin: 0; }
        .review blockquote p { margin-bottom: .75rem; }
        .review figcaption { font-size: .875rem; color: var(--muted); }
        .review-group + .review-group { margin-top: 1rem; }
        .review-group h3 { margin-top: 0; font-size: .9375rem; color: var(--muted); font-weight: 500; }

        /* ---------- Footer ---------- */
        .page-foot { border-top: 1px solid var(--line); padding: 2rem 0 3rem; font-size: .875rem; }
        .page-foot .footer-links p { display: flex; flex-wrap: wrap; gap: .25rem 1.25rem; margin: 0; }
        .page-foot .footer-links a { color: var(--muted); margin: 0; }
        .page-foot .footer-links a:hover { color: var(--ink); }
        .page-foot .row { margin: 0; }
        .page-foot .col-12 { padding: 0; }

        /* ---------- Responsive ---------- */
        @media (max-width: 720px) {
            .banner { height: 140px; }
            .profile { flex-direction: column; align-items: flex-start; gap: 1rem; margin: -56px 0 0 1rem; }
            .avatar { width: 112px; height: 112px; border-width: 4px; }
            .cols { grid-template-columns: 1fr; gap: 1rem; }
            .tiles { grid-template-columns: 1fr 1fr; gap: 1.5rem 1rem; }
            .tab-page > section { padding: 2.25rem 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; scroll-behavior: auto !important; }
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
$site_languages = ['en' => 'English', 'th' => 'ภาษาไทย', 'zh-TW' => '國語', 'ja' => '日本語', 'en-Shaw' => '𐑖𐑱𐑝𐑾𐑯'];
$cs_img = [
    '1' => 'from-chaos-to-clarity.webp',
    '2' => 'presenting-projection.webp',
    '3' => 'taking-a-call.webp',
    '4' => 'presenting-map.webp'
];
$work = [
    [
        'freelance.webp', lang('Portfolio.experience.title.freelance'),
        lang('Portfolio.experience.company.freelance'), lang('Portfolio.location.remote'),
        2024, 0
    ],
    [
        'moolahgo.webp', lang('Portfolio.experience.title.tech-lead-sr'), 'Moolahgo (FinTech)',
        lang('Portfolio.location.singapore'), 2021, 2024
    ],
    [
        'irvins.webp', lang('Portfolio.experience.title.tech-lead'),
        'Irvins (Salted Egg Snacks)', lang('Portfolio.location.singapore'), 2020, 2021
    ],
    [
        'secretlab.webp', lang('Portfolio.experience.title.it-backend-lead'),
        'Secretlab (Gaming Chairs)', lang('Portfolio.location.singapore'), 2018, 2020
    ],
    [
        'buzzcity.webp', lang('Portfolio.experience.title.software-engineer'),
        'BuzzCity-MobAds (AdsTech)', lang('Portfolio.location.singapore'), 2015, 2017
    ],
    [
        'dst.webp', lang('Portfolio.experience.title.programmer'),
        'DST Worldwide Services (Financial)', lang('Portfolio.location.bangkok'), 2012, 2014
    ],
];
$school = [
    [
        'ntu.webp', lang('Portfolio.school.title.ntu'),
        lang('Portfolio.school.program.msc'), lang('Portfolio.location.singapore'), 2014,
        2015
    ],
    [
        'tu.webp', lang('Portfolio.school.title.tu'), lang('Portfolio.school.program.bsc'),
        lang('Portfolio.location.bangkok'), 2008, 2012
    ],
];
$certifications = [
    [
        'scrum-org.webp',
        'Scrum.org',
        [
            [
                'Professional Scrum Master', [
                ['PSM I', 2024],
                ['PSM II', 2024],
                ['PSM AI Essentials', 2026]
            ]
            ],
            [
                'Professional Scrum Product Owner', [
                ['PSPO I', 2024],
                ['PSPO II', 2025]
            ]
            ]
        ]
    ],
    [
        'scrum-alliance.webp',
        'Scrum Alliance',
        [
            [
                'Certified ScrumMaster',
                [
                    ['CSM', 2025]
                ]
            ]
        ]
    ],
    [
        'google.webp',
        'Google',
        [
            [
                'Google Professional Certificate',
                [
                    ['Google Project Management', 2024],
                    ['Google AI Essentials', 2024],
                    ['Google UX Design', 2024],
                    ['Google Data Analytics', 2024]
                ]
            ]
        ]
    ]
];
$reviews = [
    'linkedin' => [
        [
            'name' => 'J. Rina, Secretlab',
            'text' => [
                'I highly recommend Ratinan for their exceptional problem-solving abilities, strong focus, and effective time management. He consistently develops practical solutions to challenges, stay dedicated to his tasks without losin gsight of priorities, and manages his time efficiently to ensure high-quality results are delivered on schedule.'
            ]
        ],
        [
            'name' => 'P. Saengsawang, Kamelo',
            'text' => [
                'Ratinan works for me as a freelance developer, and I can confidently say he is an expert in web development. From the start, he impressed me with his portfolio—full of well-designed and highly usable websites. He doesn’t just focus on aesthetics; he ensures that every site delivers a seamless user experience while maintaining robust functionality.',
                'What truly sets Ratinan apart is his initiative and speed. Before I even finalized my requirements, he had already taken the time to study my logistics industry. This meant I didn’t have to explain much—he anticipated my needs and structured the project in a way that made sense. All I had to do was refine the details, and the final product was exactly what I needed.',
                'If you’re looking for a developer who is skilled, proactive, and efficient, I highly recommend Ratinan.'
            ]
        ],
        [
            'name' => 'C.W. Kerk',
            'text' => [
                'I had the pleasure of working alongside Ratinan in the same company. He consistently stood out for his strong commitment to agile team culture and values. His passion for technology and collaborative approach made a noticeable impact across teams.',
                'Ratinan has proven capabilities in senior and lead roles, demonstrating technical excellence in areas such as agile scrum team practices, web application development, and technical mentorship. His dedication to continuous improvement and knowledge sharing reflects both his expertise and growth mindset.',
                'I highly recommend Ratinan for any role that values technical proficiency, a strong agile mindset, and a collaborative spirit.'
            ]
        ],
        [
            'name' => 'I. Tan, Secretlab',
            'text' => [
                'Had the opportunity to work with Nat during my time with Secretlab. His knowledge with the IT department is excellent and constantly giving careful thought to whatever ideas that the company or my team requires to continuously streamline our processes.',
                'Even when the requirements are not practical, Nat will always carefully explain what’s the issue and how he and his team can go around it to still achieve our end goal.',
                'I’ve no doubt that Nat will always value add to whichever team he works with or manages.'
            ]
        ],
        [
            'name' => 'J.T. Yuan, Secretlab',
            'text' => [
                'I am working together with Nat on a number of projects regarding SEO. He works really hard to fix the site without fail despite having a very tight deadline. I am sure with his skills and attitude, he’ll be a great addition to any team.'
            ]
        ],
        [
            'name' => 'K. Dhetchasethadee',
            'text' => [
                'I used to work with Ratinan at DNC Sportservice long time ago. That was when I met him. Anyway, after we graduated, I started my own project and invited him to join the team with all the technical stuff.',
                'He helped our project to solve the bugs in WordPress plugin. He also handled the call to the data center when we were trying to get our SSL certificate installed and their system was bugged.',
                'He was very dedicated and helpful despite his own full-time job which was very tough already. That’s my impression on him. I’d say that he’s professional and ready for any kind of technical challenges.'
            ]
        ],
    ],
    'letter'   => [
        [
            'name' => 'C. Chew, BuzzCity',
            'text' => [
                'Throughout his service at BuzzCity, Nat demonstrated his professionalism as well as proving to be a valuable team player. He is organized, reliable, and good in software development. Nat can work indepently and was able to follow projects through to completion. He is flexible and showed a lot of initiative in the projects assigned to him.',
                'Nat is a disciplined and sincere person and performed well with his fellow colleagues. I believe this underscored his important contributions to BuzzCity.'
            ]
        ],
    ],
    'fastwork' => [
        [
            'name' => 'Jib',
            'text' => [
                'ทำงานใส่ใจ เป็นระบบ มีความเป็นมืออาชีพมากค่ะ ช่วยเสนอทางเลือกต่างๆ ในการตัดสินใจ และจัดทำเอกสารต่างๆ เรียบร้อยดีค่ะ ช่วยดูเรื่อง SEO และการทำ Google Search Console ด้วย ดีมากเลยค่ะ',
                'ตอบเร็ว support ดูแลดีค่ะ'
            ]
        ],
        [
            'name' => 'zm475vep',
            'text' => [
                'ช่วยคิด solution, update งาน ในแต่ละวัน, รวดเร็วตามตกลง'
            ]
        ],
    ]
];
$review_groups = ['LinkedIn' => $reviews['linkedin'], 'Letter of Recommendation' => $reviews['letter'], 'FastWork' => $reviews['fastwork']];
?>
<div class="page">
    <nav class="topbar" aria-label="Site">
        <div class="crumbs">
            <a href="<?= base_url($locale) ?>" aria-label="Home"><i class="fa-solid fa-home"></i></a>
            <span class="sep">/</span><?= lang('Home.sections.portfolio.title') ?>
        </div>
        <ul class="langs" aria-label="Language">
            <li><i class="fa-solid fa-language" aria-hidden="true" style="padding:.125rem .25rem"></i></li>
            <?php foreach ($site_languages as $code => $name) : ?>
                <li><a href="<?= base_url($code . '/portfolio') ?>" hreflang="<?= $code ?>"<?= $code == $locale ? ' aria-current="page"' : '' ?>><?= $name ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <header>
        <img src="<?= base_url('assets/img/portfolio-page/banner.webp') ?>" class="banner" alt="">
        <div class="profile">
            <img src="<?= base_url('assets/img/portfolio-page/profile.webp') ?>" class="avatar" alt="Profile picture">
            <div>
                <h1><?= lang('Portfolio.title-name') ?></h1>
                <p class="profile-links">
                    <a href="https://www.linkedin.com/in/ratinanlee/" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin"></i>@ratinanlee</a>
                    <a href="<?= base_url($locale . '/business-card') ?>"><i class="fa-solid fa-address-card"></i><?= lang('Portfolio.contact-me') ?></a>
                </p>
            </div>
        </div>
        <p class="lede"><?= lang('Portfolio.subtitle') ?></p>
    </header>

    <div class="tabs" role="tablist">
        <button type="button" role="tab" aria-selected="true" aria-controls="tab-case-studies"><?= lang('Portfolio.case-studies.title') ?></button>
        <button type="button" role="tab" aria-selected="false" aria-controls="tab-about"><?= lang('Portfolio.about.title') ?></button>
        <button type="button" role="tab" aria-selected="false" aria-controls="tab-reviews"><?= lang('Portfolio.reviews.title') ?></button>
    </div>

    <main>
        <!-- TAB: CASE STUDIES -->
        <div class="tab-page" id="tab-case-studies" role="tabpanel">
            <section>
                <h2><?= lang('Portfolio.case-studies.title') ?></h2>
                <div class="tiles">
                    <?php for ($i = 1; $i <= 4; $i++) : ?>
                        <button type="button" class="tile story-btn" aria-controls="story-<?= $i ?>" aria-pressed="<?= 1 == $i ? 'true' : 'false' ?>">
                            <img src="<?= base_url('assets/img/portfolio-page/' . $cs_img[$i]) ?>" alt="" loading="lazy"/>
                            <span class="tile-title"><?= lang('Portfolio.case-studies.details.' . $i . '.title') ?></span>
                            <span class="tile-meta"><?= lang('Portfolio.blog.read-more') ?></span>
                        </button>
                    <?php endfor; ?>
                </div>
                <?php for ($i = 1; $i <= 4; $i++) : ?>
                    <article class="story" id="story-<?= $i ?>"<?= 1 == $i ? '' : ' hidden' ?>>
                        <img src="<?= base_url('assets/img/portfolio-page/' . $cs_img[$i]) ?>" alt="" loading="lazy"/>
                        <h2><?= lang('Portfolio.case-studies.details.' . $i . '.title') ?></h2>
                        <h3><?= lang('Portfolio.case-studies.challenge') ?></h3>
                        <p><?= lang('Portfolio.case-studies.details.' . $i . '.challenge') ?></p>
                        <h3><?= lang('Portfolio.case-studies.solution') ?></h3>
                        <ul>
                            <?php foreach (lang('Portfolio.case-studies.details.' . $i . '.solution') as $solution) : ?>
                                <li><?= $solution ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <h3><?= lang('Portfolio.case-studies.impact') ?></h3>
                        <ul>
                            <?php foreach (lang('Portfolio.case-studies.details.' . $i . '.impact') as $impact) : ?>
                                <li><?= $impact ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endfor; ?>
            </section>
            <section>
                <h2><?= lang('Portfolio.blog.title') ?></h2>
                <div class="tiles" id="wordpress-posts"></div>
                <p class="more"><a href="<?= base_url($locale . "/blog?m=tags&ms=portfolio&id=62") ?>" target="_blank"><?= lang('Portfolio.blog.read-more') ?></a></p>
            </section>
        </div>

        <!-- TAB: ABOUT -->
        <div class="tab-page" id="tab-about" role="tabpanel" hidden>
            <section class="intro">
                <p class="name"><?= lang('Portfolio.intro.name') ?></p>
                <p class="muted"><?= lang('Portfolio.intro.other-names') ?></p>
                <p><?= lang('Portfolio.para.as-a-scrum-master') ?></p>
            </section>
            <section class="cols">
                <div>
                    <h2><?= lang('Portfolio.experience.section-title') ?></h2>
                    <ul class="entries">
                        <?php foreach ($work as $row) : ?>
                            <li class="entry">
                                <img src="<?= base_url('assets/img/portfolio-page/companies/' . $row[0]) ?>" alt="" loading="lazy"/>
                                <div>
                                    <strong><?= $row[1] ?></strong>
                                    <span><?= $row[2] ?></span>
                                    <span class="meta"><?= $row[3] ?>, <?= calculate_years([$row[4], $row[5]], $locale, ' - ') ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <img src="<?= base_url('assets/img/portfolio-page/experience-buzzcity.webp') ?>" alt="BuzzCity" class="photo" loading="lazy"/>
                </div>
                <div>
                    <h2><?= lang('Portfolio.school.section-title') ?></h2>
                    <ul class="entries">
                        <?php foreach ($school as $row) : ?>
                            <li class="entry">
                                <img src="<?= base_url('assets/img/portfolio-page/companies/' . $row[0]) ?>" alt="" loading="lazy"/>
                                <div>
                                    <strong><?= $row[1] ?></strong>
                                    <span><?= $row[2] ?></span>
                                    <span class="meta"><?= $row[3] ?>, <?= calculate_years([$row[4], $row[5]], $locale, ' - ') ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <img src="<?= base_url('assets/img/portfolio-page/education-msc-graduation.webp') ?>" alt="NTU graduation" class="photo" loading="lazy"/>

                    <h2 style="margin-top:3rem"><?= lang('Portfolio.certifications.section-title') ?></h2>
                    <ul class="entries">
                        <?php foreach ($certifications as $row) : ?>
                            <li class="entry">
                                <img src="<?= base_url('assets/img/portfolio-page/companies/' . $row[0]) ?>" alt="" loading="lazy"/>
                                <div>
                                    <strong><?= $row[1] ?></strong>
                                    <ul>
                                        <?php foreach ($row[2] as $type) : ?>
                                            <li><?= $type[0] ?>
                                                <ul>
                                                    <?php foreach ($type[1] as $cert) : ?>
                                                        <li><?= $cert[0] ?>, <?= calculate_years([$cert[1]], $locale) ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>
            <section class="pull">
                <h2><?= lang('Portfolio.para.empowering') ?></h2>
                <p><?= lang('Portfolio.para.true-leadership') ?></p>
            </section>
            <section class="badge-wall">
                <?php include_once "_professional_certifications.php"; ?>
            </section>
        </div>

        <!-- TAB: REVIEWS -->
        <div class="tab-page" id="tab-reviews" role="tabpanel" hidden>
            <section>
                <h2><?= lang('Portfolio.reviews.title') ?></h2>
                <div class="cols">
                    <?php foreach ([['LinkedIn'], ['Letter of Recommendation', 'FastWork']] as $column) : ?>
                        <div>
                            <?php foreach ($column as $group) : ?>
                                <div class="review-group">
                                    <h3><?= $group ?></h3>
                                    <?php foreach ($review_groups[$group] as $review) : ?>
                                        <figure class="review">
                                            <blockquote>
                                                <?php foreach ($review['text'] as $line) : ?>
                                                    <p><?= $line ?></p>
                                                <?php endforeach; ?>
                                            </blockquote>
                                            <figcaption><?= $review['name'] ?></figcaption>
                                        </figure>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
<script>
    /**
     * WordPress REST API — Posts Fetcher & Renderer
     * Usage:
     *   WPPosts.init({ baseUrl: 'https://your-site.com' });
     */
    const WPPosts = (() => {
        const CONFIG = {
            baseUrl: '',
            perPage: 3,
        };

        function init(options = {}) {
            CONFIG.baseUrl = (options.baseUrl || '').replace(/\/$/, '');
            CONFIG.perPage = options.perPage || 3;
            loadPage(1);
        }

        async function loadPage(page) {
            try {
                const posts = await _fetchPosts(page);
                const mediaIds = _unique(posts.map((p) => p.featured_media).filter(Boolean));
                const mediaMap = await fetchMediaBatch(mediaIds);
                renderPosts(posts.map((post) => ({...post, mediaObj: mediaMap[post.featured_media] || null})));
            } catch (err) {
                _renderError(err);
            }
        }

        async function _fetchPosts(page) {
            const params = new URLSearchParams({
                _fields: 'id,date_gmt,title,featured_media,slug',
                per_page: CONFIG.perPage,
                tags: 62,
                page,
            });
            const response = await fetch(`${CONFIG.baseUrl}/wp-json/wp/v2/posts?${params}`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        }

        async function fetchMediaBatch(ids) {
            if (!ids.length) return {};
            try {
                const params = new URLSearchParams({
                    include: ids.join(','),
                    per_page: ids.length,
                    _fields: 'id,source_url,alt_text,media_details',
                });
                const response = await fetch(`${CONFIG.baseUrl}/wp-json/wp/v2/media?${params}`);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return _toMap(await response.json());
            } catch {
                return {};
            }
        }

        function renderDate(dateString) {
            let locale = '<?= $locale ?>';
            if ('th' === locale || 'zh-TW' === locale || 'ja' === locale) {
                return new Date(dateString).toLocaleDateString(locale, {
                    year: 'numeric', month: 'long', day: 'numeric',
                });
            } else if ('en-Shaw' === locale) {
                let postDate = new Date(dateString);
                let day = postDate.getDate(), month = postDate.getMonth(), year = postDate.getFullYear();
                let monthArray = ['𐑡𐑨𐑯𐑘𐑫𐑼𐑦', '𐑓𐑧𐑚𐑮𐑫𐑼𐑦', '𐑥𐑸𐑗', '𐑱𐑐𐑮𐑩𐑤', '𐑥𐑱', '𐑡𐑵𐑯', '𐑡𐑩𐑤𐑲', '𐑷𐑜𐑩𐑕𐑑', '𐑕𐑧𐑐𐑑𐑧𐑥𐑚𐑼', '𐑪𐑒𐑑𐑴𐑚𐑼', '𐑯𐑴𐑝𐑧𐑥𐑚𐑼', '𐑛𐑦𐑕𐑧𐑥𐑚𐑼'];
                return `${monthArray[month]} ${day}, ${year}`;
            }
            return new Date(dateString).toLocaleDateString('en-US', {
                year: 'numeric', month: 'long', day: 'numeric',
            });
        }

        function renderPosts(posts) {
            const container = document.getElementById('wordpress-posts');
            if (!posts.length) {
                container.innerHTML = '<p class="muted">No posts were found.</p>';
                return;
            }
            container.innerHTML = posts.map((post) => {
                const title = post.title?.rendered || '(Untitled)';
                const imgSrc = post.mediaObj?.source_url || '';
                const postLink = `<?= base_url($locale . '/blog-post') ?>/${_esc(post.id)}/${_esc(post.slug)}`;
                return `
                    <a class="tile" href="${postLink}" target="_blank">
                        ${imgSrc ? `<img src="${_esc(imgSrc)}" alt="" loading="lazy">` : ''}
                        <span class="tile-title">${title}</span>
                        ${post.date_gmt ? `<time class="tile-meta" datetime="${_esc(post.date_gmt)}">${renderDate(post.date_gmt)}</time>` : ''}
                    </a>`;
            }).join('');
        }

        function _toMap(arr) {
            return arr.reduce((acc, item) => { acc[item.id] = item; return acc; }, {});
        }

        function _unique(arr) {
            return [...new Set(arr)];
        }

        function _renderError(err) {
            const msg = err?.message || err?.statusText || 'Unknown error';
            document.getElementById('wordpress-posts').innerHTML = `<p class="muted">Failed to load posts: ${_esc(msg)}</p>`;
        }

        function _esc(str) {
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        return { init, loadPage, fetchMediaBatch, renderPosts };
    })();

    document.addEventListener("DOMContentLoaded", function () {
        // tabs
        const tabs = document.querySelectorAll('[role="tab"]');
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((t) => {
                    t.setAttribute('aria-selected', t === tab);
                    document.getElementById(t.getAttribute('aria-controls')).hidden = t !== tab;
                });
            });
        });
        // WP
        WPPosts.init({ baseUrl: 'https://blog.ratinan.com' });
        // case stories
        const storyBtns = document.querySelectorAll('.story-btn');
        storyBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.getAttribute('aria-controls'));
                storyBtns.forEach((b) => {
                    b.setAttribute('aria-pressed', b === btn);
                    document.getElementById(b.getAttribute('aria-controls')).hidden = b !== btn;
                });
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    });
</script>
</body>
</html>
