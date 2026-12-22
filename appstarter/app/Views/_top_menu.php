<?php $site_languages = ['en' => 'English', 'th' => 'ภาษาไทย', 'zh-TW' => '國語', 'ja' => '日本語', 'en-Shaw' => '𐑖𐑱𐑝𐑾𐑯']; ?>
<nav class="topbar" aria-label="Site">
    <div class="crumbs">
        <a href="<?= base_url($locale) ?>"><?= lang('Home.sections.about.ratinan-lee') ?></a>
        <span><?= $page_title ?></span>
    </div>
    <ul class="langs" aria-label="Language">
        <?php foreach ($site_languages as $code => $name) : ?>
            <li><a href="<?= base_url($code . '/' . $slug) ?>" lang="<?= $code ?>" hreflang="<?= $code ?>"<?= $code == $locale ? ' aria-current="true"' : '' ?>><?= $name ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>
