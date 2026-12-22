<?php /* Runs every .cert-slider above it; include once, after the last one */ ?>
<script>
    document.querySelectorAll('.cert-slider').forEach((slider) => {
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
    });
</script>
