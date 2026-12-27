<?php
/* This page in every language, for the header and footer menus */
$language_flags = ['en' => '🇺🇸', 'th' => '🇹🇭', 'zh-TW' => '🇹🇼', 'ja' => '🇯🇵', 'en-Shaw' => '🇺🇸'];
?>
<?php foreach (config('SiteMenu')->languages as $code => [$name, $note]) : ?>
    <li>
        <a href="<?= base_url(rtrim($code . '/' . ('home' == $slug ? '' : $slug) . ($post_slug ?? ''), '/')) ?>" lang="<?= $code ?>" hreflang="<?= $code ?>"<?= $code == $locale ? ' aria-current="true"' : '' ?>>
            <?= $language_flags[$code] ?>
            <?= $name ?><?= $note ? ' <sup>' . $note . '</sup>' : '' ?>
        </a>
    </li>
<?php endforeach; ?>
