<div class="topbar">
    <a class="site-name" href="<?= base_url($locale) ?>"><?= lang('Home.sections.about.ratinan-lee') ?> <?= get_emoji_of_the_month() ?></a>
    <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="site-links" onclick="this.setAttribute('aria-expanded', 'true' !== this.getAttribute('aria-expanded'))"><?= lang('Home.system.menu') ?></button>
    <nav id="site-links" class="site-links" aria-label="<?= lang('Home.system.menu') ?>">
        <ul>
            <?php foreach (config('SiteMenu')->topBar as $item) : ?>
                <li><?= menu_link($item, $locale, $slug) ?></li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php if ('game' !== $slug) { include "_language_menu.php"; } // the games are in English only ?>
</div>
