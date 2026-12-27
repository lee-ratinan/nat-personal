<style>
    .footer-links { display: flex; flex-wrap: wrap; gap: 1rem 3rem; }
    .footer-links ul { list-style: none; margin: 0; padding: 0; }
    .footer-links a { color: #444; text-decoration: none; }
    .footer-links a:hover { color: #888; }
    .footer-links .group-name { font-weight: 500; margin: 0; }
</style>
<nav class="footer-links" aria-label="Pages">
    <p class="group-name"><a href="<?= base_url($locale) ?>"><?= lang('Home.sections.home.title') ?></a></p>
    <?php foreach (config('SiteMenu')->groups as $group => $pages) : ?>
        <div class="group">
            <p class="group-name" id="menu-<?= $group ?>"><?= lang('Home.system.groups.' . $group) ?></p>
            <ul aria-labelledby="menu-<?= $group ?>">
                <?php foreach ($pages as $page) : ?>
                    <li><?= menu_link($page, $locale, $slug) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
    <?php if ('game' !== $slug) : // the games are in English only ?>
        <div class="group">
            <p class="group-name" id="menu-language"><?= lang('Home.system.groups.language') ?></p>
            <ul aria-labelledby="menu-language">
                <?php include "_language_links.php"; ?>
            </ul>
        </div>
    <?php endif; ?>
</nav>
<p class="copyright"><?= lang('Home.system.copyright', ['2025-' . date('Y')]) ?></p>
