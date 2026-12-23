<div class="topbar">
    <a class="site-name" href="<?= base_url($locale) ?>"><?= get_name_for_header($locale) ?> <?= get_emoji_of_the_month() ?></a>
    <button type="button" class="menu-toggle" aria-label="<?= lang('Home.system.menu') ?>" aria-expanded="false" aria-controls="site-links" onclick="this.setAttribute('aria-expanded', 'true' !== this.getAttribute('aria-expanded'))"><svg viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M2 4h16M2 10h16M2 16h16"/></svg></button>
    <nav id="site-links" class="site-links" aria-label="<?= lang('Home.system.menu') ?>">
        <ul>
            <?php foreach (config('SiteMenu')->topBar as $item) : ?>
                <li><?= menu_link($item, $locale, $slug) ?></li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php if ('game' !== $slug) { include "_language_menu.php"; } // the games are in English only ?>
</div>
<script>
    (() => {
        const bar = document.currentScript.previousElementSibling;
        const update = () => bar.classList.toggle('is-scrolled', window.scrollY > 8);
        window.addEventListener('scroll', update, { passive: true });
        update();
    })();
</script>
