<?php $site_languages = config('SiteMenu')->languages; ?>
<?php
$language_keys = [
    'en'      => 'us',
    'th'      => 'th',
    'zh-TW'   => 'tw',
    'ja'      => 'jp',
    'en-Shaw' => 'gb'
];
?>
<details class="lang-menu">
    <summary><span class="visually-hidden"><?= lang('Home.system.change-language') ?>: </span><?= $site_languages[$locale][0] ?></summary>
    <ul>
        <?php foreach ($site_languages as $code => [$name, $note]) : ?>
            <li>
                <a href="<?= base_url(rtrim($code . '/' . ('home' == $slug ? '' : $slug) . ($post_slug ?? ''), '/')) ?>" lang="<?= $code ?>" hreflang="<?= $code ?>"<?= $code == $locale ? ' aria-current="true"' : '' ?>>
                    <img class="flag-icon" alt="<?= $language_keys[$code] ?>" src="<?= base_url('assets/img/flag/' . $language_keys[$code] . '.svg') ?>" />&nbsp;
                    <?= $name ?><?= $note ? ' <sup>' . $note . '</sup>' : '' ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</details>
<script>
    (() => {
        const menu = document.currentScript.previousElementSibling;
        document.addEventListener('click', (e) => { if (!menu.contains(e.target)) menu.open = false; });
        menu.addEventListener('focusout', (e) => { if (e.relatedTarget && !menu.contains(e.relatedTarget)) menu.open = false; });
        menu.addEventListener('keydown', (e) => {
            if ('Escape' === e.key && menu.open) {
                menu.open = false;
                menu.querySelector('summary').focus();
            }
        });
    })();
</script>
