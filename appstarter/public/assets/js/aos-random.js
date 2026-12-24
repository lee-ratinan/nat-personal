/**
 * Gives page elements a random AOS effect, different on every visit.
 * To animate something new, add its selector to TARGETS.
 */
(() => {
    // Content stays visible as it is if AOS is missing or the visitor prefers less motion
    if (!window.AOS || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const TARGETS = [
        // shared
        '.photo-hero-text > :not(.visually-hidden)', '.page-head > *', 'main h2', '.tile', '.more', '.pull', '.filters', '.cert-slider', '.page-foot',
        // home, personal life
        '.home-about > div', '.now > div', '.life-about > div', '.tally > div', '.trip', '.trivia-names', '.trivia-item',
        // portfolio
        '.banner', '.profile', '.lede', '.story', '.intro', '.entry', '.photo', '.review',
        // certifications: not the .step items, fitTracks() measures them and a moving parent would throw it off
        '.track-name', '.lang-name', '.ladder', '.lang-level', '.all-records',
        // business card, calendar
        '.facts > li', '.contacts > li', '.list > li', '.profiles', '.embed',
        // blog: the article text itself stays still, for reading
        '.post', '.pager', '.post-cover', '.post-content > :is(figure, h3)', '.post-tags', '.post-share',
        // writing, trips
        '.main h1', '.main .card', '.main .table-responsive', '#footer .row > *',
        // games: menus and start screens only, never during play
        '.game', '.btn-lg', '#screen-start > *', '#start-screen > *', '#landingPage .glass-card > :not(.absolute)',
    ].join();
    const FADES = ['fade-up', 'fade-down', 'fade-left', 'fade-right', 'fade-up-left', 'fade-up-right', 'fade-down-left', 'fade-down-right'];
    const EFFECTS = [...FADES, 'zoom-in', 'zoom-in-up', 'zoom-in-down', 'zoom-out', 'zoom-out-up', 'flip-left', 'flip-right', 'flip-up', 'flip-down'];
    const DURATION = 700;

    const seen = new WeakSet();
    const pick = (list) => list[Math.floor(Math.random() * list.length)];

    function tag() {
        document.querySelectorAll(TARGETS).forEach((el) => {
            if (seen.has(el) || !el.getClientRects().length) return; // hidden ones wait until they are shown
            seen.add(el);
            if (el.parentElement.closest('[data-aos]')) return; // one effect at a time
            // flipping or zooming something taller than the screen is too much
            el.dataset.aos = pick(el.offsetHeight > innerHeight ? FADES : EFFECTS);
            el.dataset.aosDuration = DURATION;
            el.dataset.aosDelay = pick([0, 50, 100, 150, 200]);
            el.dataset.aosOffset = 0; // the default 120 would never reveal items at the very bottom
        });
    }

    function clear(el) {
        ['aos', 'aosDuration', 'aosDelay', 'aosOffset'].forEach((key) => delete el.dataset[key]);
        el.classList.remove('aos-init', 'aos-animate');
    }

    // Once shown, drop the effect: its leftover transform would trap hover cards and menus under the next item
    document.addEventListener('aos:in', ({detail: el}) => setTimeout(clear, DURATION + 250, el));
    window.addEventListener('beforeprint', () => document.querySelectorAll('[data-aos]').forEach(clear));

    // Sideways effects must not make the page scroll sideways. Both are needed: a value on body alone is
    // handed to the viewport, which can still be scrolled
    document.documentElement.style.overflowX = document.body.style.overflowX = 'clip';
    tag();
    // Pages with a preloader start AOS in main.js, once it is gone
    if (!document.getElementById('preloader')) AOS.init({once: true});

    // Loaded posts, tabs and filters change the page height: tag what appeared and measure positions again
    let timer;
    new ResizeObserver(() => {
        tag();
        clearTimeout(timer);
        timer = setTimeout(() => document.querySelector('[data-aos]') && AOS.refreshHard(), 100);
    }).observe(document.body);
})();
