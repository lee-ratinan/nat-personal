<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">
        <a href="<?= base_url($locale) ?>" class="logo d-flex align-items-center me-auto">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <!-- <img src="<?= base_url('assets/img/logo.webp') ?>" alt=""> -->
            <h1 class="sitename fw-bold"><?= lang('Home.system.site-name-head') ?></h1>
        </a>
        <nav id="navmenu" class="navmenu" aria-label="<?= lang('Home.system.menu') ?>">
            <ul>
                <?php foreach (config('SiteMenu')->topBar as $item) : ?>
                    <li><?= menu_link($item, $locale, $slug) ?></li>
                <?php endforeach; ?>
            </ul>
            <!-- main.js opens the menu and swaps the icon; this runs first, so it reads the state before the change -->
            <button type="button" class="mobile-nav-toggle d-xl-none bi bi-list" aria-label="<?= lang('Home.system.menu') ?>" aria-expanded="false" onclick="this.setAttribute('aria-expanded', !document.body.classList.contains('mobile-nav-active'))"></button>
        </nav>
        <?php include "_language_menu.php"; ?>
    </div>
</header>