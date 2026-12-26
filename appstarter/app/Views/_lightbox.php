<?php /* Photo viewer for every a.shot in <main>; its caption is the <template> beside the link. Include once, after </main> */ ?>
<dialog class="lightbox" aria-label="<?= lang('PersonalLife.gallery') ?>">
    <img src="data:," alt="">
    <div class="lightbox-foot">
        <div class="lightbox-caption" aria-live="polite"></div>
        <div class="lightbox-nav">
            <button type="button" data-step="-1"><?= lang('Home.previous') ?></button>
            <button type="button" data-step="1"><?= lang('Home.next') ?></button>
            <button type="button" data-close><?= lang('Home.close') ?></button>
        </div>
    </div>
</dialog>
<script>
    (() => {
        const caption = (link) => link.parentElement.querySelector('template').content.cloneNode(true);
        // Lightbox: steps through whatever is showing in the same list
        const box = document.querySelector('.lightbox');
        const photo = box.querySelector('img');
        let links = [], index = 0;
        function open(i) {
            index = (i + links.length) % links.length;
            photo.src = links[index].href;
            box.querySelector('.lightbox-caption').replaceChildren(caption(links[index]));
            photo.alt = box.querySelector('.shot-title').textContent;
        }
        document.querySelector('main').addEventListener('click', (e) => {
            const link = e.target.closest('.shot');
            if (!link || e.metaKey || e.ctrlKey || e.shiftKey) return;
            e.preventDefault();
            links = [...link.closest('ul').querySelectorAll('li:not([hidden]) > .shot')];
            open(links.indexOf(link));
            box.showModal();
        });
        box.addEventListener('click', (e) => {
            if (e.target === box || e.target.closest('[data-close]')) box.close();
            const step = e.target.closest('[data-step]');
            if (step) open(index + Number(step.dataset.step));
        });
        box.addEventListener('keydown', (e) => {
            if ('ArrowLeft' === e.key) open(index - 1);
            if ('ArrowRight' === e.key) open(index + 1);
        });
        box.addEventListener('close', () => links[index].focus()); // return to the photo last seen
    })();
</script>
