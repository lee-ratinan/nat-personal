<?php /* The header's page menu: one dropdown for each group in Config/SiteMenu.php, same as the footer */ ?>
<ul>
    <?php foreach (config('SiteMenu')->groups as $group => $pages) : ?>
        <li>
            <details class="nav-menu">
                <summary<?= in_array('blog-post' === $slug ? 'blog' : $slug, $pages) ? ' class="is-current"' : '' // the page being viewed is in this group ?>><?= lang('Home.system.groups.' . $group) ?></summary>
                <ul>
                    <?php foreach ($pages as $page) : ?>
                        <li><?= menu_link($page, $locale, $slug) ?></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        </li>
    <?php endforeach; ?>
</ul>
