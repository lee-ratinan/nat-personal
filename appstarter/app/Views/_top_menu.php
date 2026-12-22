<?php $site_languages = ['en' => 'English', 'th' => 'ภาษาไทย', 'zh-TW' => '國語', 'ja' => '日本語', 'en-Shaw' => '𐑖𐑱𐑝𐑾𐑯']; ?>
<nav class="topbar" aria-label="Site">
    <div class="crumbs">
        <a href="<?= base_url($locale) ?>" aria-label="Home"><i class="fa-solid fa-home"></i></a>
        <span class="sep">/</span><?= $page_title ?>
    </div>
    <ul class="langs" aria-label="Language">
        <li><i class="fa-solid fa-language" aria-hidden="true" style="padding:.125rem .25rem;margin-right:.5rem"></i></li>
        <?php foreach ($site_languages as $code => $name) : ?>
            <li><a href="<?= base_url($code . '/' . $slug) ?>" hreflang="<?= $code ?>"<?= $code == $locale ? ' aria-current="page"' : '' ?>><?= $name ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>
