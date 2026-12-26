<?php /* One bucket list $item, inside a .cert-badges row. The page also needs _lightbox.php */ ?>
<li class="wish">
    <?php if (!empty($item['info'])) : ?>
        <?php
        $image = base_url('assets/img/bucket-lists/' . $item['code'] . '.webp');
        $notes = array_map(fn($info) => esc(str_replace('@', ' ', $info['detail'])), $item['info']);
        ?>
        <a class="shot" href="<?= $image ?>">
            <img src="<?= $image ?>" alt="" width="900" height="600" loading="lazy">
            <span class="trip-title"><?= esc($item['title']) ?></span>
            <span class="trip-meta"><?= isset($item['shown']) ? esc(str_replace('@', ' ', $item['shown'])) : end($notes) // first time; the popup lists them all ?></span>
        </a>
        <template>
            <strong class="shot-title"><?= esc($item['title']) ?></strong>
            <ul class="shot-notes"><li><?= implode('</li><li>', $notes) ?></li></ul>
        </template>
    <?php else : ?>
        <span class="wish-frame"><?= esc($item['title']) ?></span>
        <span class="trip-meta"><?= lang('Certifications.states.future') ?></span>
    <?php endif; ?>
</li>
