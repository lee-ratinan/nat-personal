<details class="lang-menu">
    <summary><span class="visually-hidden"><?= lang('Home.system.change-language') ?>: </span><?= config('SiteMenu')->languages[$locale][0] ?></summary>
    <ul>
        <?php include "_language_links.php"; ?>
    </ul>
</details>
