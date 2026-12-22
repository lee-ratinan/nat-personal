<?php
$new_since = strtotime('-90 days midnight');
?>
<div class="cert-slider">
<ul class="cert-badges" aria-label="<?= lang('Certifications.badges') ?>">
    <?php foreach (certification_rows() as $cert) : ?>
        <?php if (empty($cert['badge_image'])) continue; ?>
        <?php
        // "advanced" is set by hand; otherwise a badge earned in the last 90 days is "new"
        $tag = $cert['badge_tag'] ?? (strtotime($cert['completed_date']) >= $new_since ? 'new' : null);
        ?>
        <li class="cert-badge">
            <a href="<?= $cert['badge_link'] ?>" target="_blank" rel="noopener">
                <img src="<?= base_url('assets/img/certifications/' . $cert['badge_image']) ?>" alt="" loading="lazy"/>
                <span class="cert-name"><?= preg_replace('/\s*\(.*$/', '', $cert['certification_title']) ?></span>
                <span class="cert-meta"><?= $cert['institution_code'] ?><br /><?= format_date([$cert['completed_date']], $locale) ?></span>
            </a>
            <?php if ($tag) : ?>
                <span class="cert-tag cert-tag-<?= $tag ?>"><?= lang('Home.' . $tag) ?></span>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
<!-- the ink segment on the line shows how far along the row you are, like the menus and tabs -->
<div class="cert-nav" hidden>
    <div class="cert-track" aria-hidden="true"><span></span></div>
    <button type="button" data-step="-1" aria-label="<?= lang('Home.previous') ?>"></button>
    <button type="button" data-step="1" aria-label="<?= lang('Home.next') ?>"></button>
</div>
</div>
<script>
    (() => {
        const slider = document.currentScript.previousElementSibling;
        const row = slider.querySelector('.cert-badges');
        const nav = slider.querySelector('.cert-nav');
        const mark = nav.querySelector('.cert-track span');
        const update = () => {
            const max = row.scrollWidth - row.clientWidth;
            nav.hidden = max < 2;
            const atStart = row.scrollLeft < 2, atEnd = row.scrollLeft > max - 2;
            row.classList.toggle('more-before', !atStart);
            row.classList.toggle('more-after', !atEnd);
            mark.style.width = 100 * row.clientWidth / row.scrollWidth + '%';
            mark.style.left = 100 * row.scrollLeft / row.scrollWidth + '%';
            // aria-disabled, not disabled: the button keeps keyboard focus at the end of the row
            nav.querySelector('[data-step="-1"]').setAttribute('aria-disabled', atStart);
            nav.querySelector('[data-step="1"]').setAttribute('aria-disabled', atEnd);
        };
        nav.addEventListener('click', (e) => {
            const button = e.target.closest('button');
            if (button) row.scrollBy({ left: button.dataset.step * row.clientWidth * .8 });
        });
        row.addEventListener('scroll', update, { passive: true });
        new ResizeObserver(update).observe(row); // also fires when the portfolio tab holding it is opened
    })();
</script>
