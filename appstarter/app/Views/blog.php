<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= lang('Home.system.pages.blog') ?> - <?= lang('Home.system.website-name') ?></title>
    <meta name="description" content="Ratinan Lee's <?= lang('Home.system.pages.blog') ?>">
    <meta name="keywords" content="<?= lang('Home.system.pages.blog') ?>">
    <meta name="author" content="<?= lang('Home.system.seo.author') ?>">
    <!-- Favicons -->
    <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
    <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
    <?php include '_fonts.php'; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/fontawesome-free-7.1.0-web/css/all.min.css') ?>" rel="stylesheet">
    <!-- hreflang -->
    <link rel="alternate" hreflang="en" href="<?= base_url('en/blog') ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/blog') ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/blog') ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/blog') ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/blog') ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('blog') ?>"/>
    <link rel="canonical" href="<?= current_url() ?>">
    <link href="<?= base_url('assets/css/minimal.min.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/minimal.min.css') ?>" rel="stylesheet">
    <script>
        function applySystemTheme(e) {
            const isDark = e.matches;
            document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
        }
        const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
        applySystemTheme(colorSchemeQuery);
        colorSchemeQuery.addEventListener('change', applySystemTheme);
    </script>
</head>
<?php
$tags = [
    ['Portfolio', 'portfolio', 62],
    ['Gallery', 'gallery', 76],
    ['Song', 'song', 75],
];
$id = (int) $id;
// a tag or category picked inside a post gets its own place in the row
if ('posts' != $mode && ('tags' != $mode || !in_array($id, array_column($tags, 2)))) {
    $picked = $ms;
}
?>
<body class="<?= $locale ?>">
<div class="page">
    <?php include "_top_menu.php"; ?>

    <header class="page-head">
        <h1><?= lang('Home.system.pages.blog') ?></h1>
    </header>

    <main>
        <form class="blog-search" role="search">
            <label for="blog-q" class="visually-hidden"><?= lang('Home.search') ?></label>
            <input type="search" id="blog-q" name="q" value="<?= esc($q, 'attr') ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> <?= lang('Home.search') ?></button>
        </form>
        <nav class="filters" aria-label="<?= lang('Home.system.pages.blog') ?>">
            <a href="?"<?= 'posts' == $mode && '' === $q ? ' aria-current="true"' : '' ?>><?= lang('PersonalLife.sections.gallery.filters.all') ?></a>
            <?php foreach ($tags as [$name, $tag, $tag_id]) : ?>
                <a href="?m=tags&amp;ms=<?= $tag ?>&amp;id=<?= $tag_id ?>"<?= 'tags' == $mode && $id == $tag_id ? ' aria-current="true"' : '' ?>><?= $name ?></a>
            <?php endforeach; ?>
            <?php if (isset($picked)) : ?>
                <a aria-current="true"><?= esc($picked) ?></a>
            <?php endif; ?>
        </nav>
        <?php if ('' !== $q) : ?>
            <h2 class="search-title"><?= lang('Home.search-results', [esc($q)]) ?></h2>
        <?php endif; ?>
        <div id="wordpress-posts" aria-live="polite">
            <div class="text-center m-5"><span class="spinner-border"></span></div>
        </div>
        <nav class="pager" aria-label="<?= lang('Home.previous') ?> / <?= lang('Home.next') ?>">
            <button type="button" id="wp-prev" aria-disabled="true"><?= lang('Home.previous') ?></button>
            <span id="wp-pages" class="pager-pages"></span>
            <button type="button" id="wp-next" aria-disabled="true"><?= lang('Home.next') ?></button>
        </nav>
    </main>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    /**
     * WordPress REST API — Posts Fetcher & Renderer
     * Requires: jQuery
     * Usage:
     *   WPPosts.init({ baseUrl: 'https://your-site.com' });
     */
    const WPPosts = (() => {
        // ─── Config ──────────────────────────────────────────────────────────────

        const CONFIG = {
            baseUrl: '',
            perPage: 10,
            currentPage: 1,
            totalPages: 1,
        };
        const SEARCH = <?= json_encode($q, JSON_HEX_TAG) ?>;
        const POST_FIELDS = 'id,date_gmt,excerpt,title,featured_media,slug,tags,author,sticky';
        let latestLoad = 0; // only the newest request may draw, however slow an older one is

        // Default cover for posts without one; inline so it follows the light/dark theme colours
        const NO_IMAGE = `
            <svg viewBox="0 0 300 200" style="display: block; width: 100%; border-radius: 4px; background: var(--tint); color: var(--muted)">
              <g fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <rect x="115" y="55" width="70" height="54" rx="5"/>
                <circle cx="134" cy="73" r="6"/>
                <path d="M115 100l20-16 14 11 16-17 20 19"/>
              </g>
              <text x="150" y="142" text-anchor="middle" font-size="15" fill="currentColor">No image</text>
            </svg>`;

        // ─── Public: Initialise ──────────────────────────────────────────────────

        function init(options = {}) {
            CONFIG.baseUrl = (options.baseUrl || '').replace(/\/$/, '');
            CONFIG.perPage = options.perPage || 10;

            _bindControls();
            loadPage(_pageFromUrl());
        }

        // ─── Core: Load a page ───────────────────────────────────────────────────

        async function loadPage(page) {
            const load = ++latestLoad;
            CONFIG.currentPage = page;
            _setLoading(true);

            try {
                // ── Step 1: fetch posts ─────────────────────────────────────────────
                const { posts, totalPages } = await (SEARCH ? _searchPosts(page) : _fetchPosts(page));

                // ── Step 2: collect all unique IDs across every post ────────────────
                const mediaIds  = _unique(posts.map((p) => p.featured_media).filter(Boolean));
                const authorIds = _unique(posts.map((p) => p.author).filter(Boolean));
                const tagIds    = _unique(posts.flatMap((p) => p.tags || []).filter(Boolean));

                // ── Step 3: one batch request per resource type, all in parallel ─────
                const [mediaMap, authorMap, tagMap] = await Promise.all([
                    fetchMediaBatch(mediaIds),
                    fetchAuthorBatch(authorIds),
                    fetchTagBatch(tagIds),
                ]);

                // ── Step 4: merge lookup data back into each post ───────────────────
                const enriched = posts.map((post) => ({
                    ...post,
                    mediaObj:  mediaMap[post.featured_media] || null,
                    authorObj: authorMap[post.author]        || null,
                    tagObjs:   (post.tags || []).map((id) => tagMap[id]).filter(Boolean),
                }));

                if (load !== latestLoad) return;
                // past the last page, a search answers with an empty list, not an error
                if (page > 1 && !posts.length) {
                    _backToFirstPage();
                    return;
                }
                CONFIG.totalPages = totalPages;
                renderPosts(enriched);
                _updatePagination();
            } catch (err) {
                if (load !== latestLoad) return;
                if (page > 1 && 'rest_post_invalid_page_number' === err?.responseJSON?.code) {
                    _backToFirstPage();
                    return;
                }
                _renderError(err);
                _updatePagination();
            } finally {
                if (load === latestLoad) _setLoading(false);
            }
        }

        /** An old link can point past the last page. */
        function _backToFirstPage() {
            history.replaceState(null, '', _pageUrl(1));
            loadPage(1);
        }

        // ─── Step 1: fetch raw posts ─────────────────────────────────────────────

        function _fetchPosts(page) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: `${CONFIG.baseUrl}/wp-json/wp/v2/posts`,
                    method: 'GET',
                    data: {
                        _fields: POST_FIELDS,
                        per_page: CONFIG.perPage,
                        <?= 'posts' != $mode ? $mode .': ' . $id . ',' : '' ?>
                        page,
                    },
                    success: (posts, status, xhr) => resolve({
                        posts,
                        totalPages: parseInt(xhr.getResponseHeader('X-WP-TotalPages'), 10) || 1,
                    }),
                    error: reject,
                });
            });
        }

        /**
         * Step 1 for a search. Search results hold only an id, title and link, so the posts
         * themselves are fetched next, to show the same cards as the normal list.
         */
        async function _searchPosts(page) {
            let totalPages = 1;
            const results = await $.ajax({
                url: `${CONFIG.baseUrl}/wp-json/wp/v2/search`,
                // type "post" also covers WordPress pages; subtype leaves those out
                data: { search: SEARCH, type: 'post', subtype: 'post', page },
                success: (data, status, xhr) => {
                    totalPages = parseInt(xhr.getResponseHeader('X-WP-TotalPages'), 10) || 1;
                },
            });
            if (!results.length) return { posts: [], totalPages };

            const ids = results.map((r) => r.id);
            const found = _toMap(await $.ajax({
                url: `${CONFIG.baseUrl}/wp-json/wp/v2/posts`,
                data: { include: ids.join(','), per_page: ids.length, _fields: POST_FIELDS },
            }));
            // WordPress adds pinned posts to any list: keep only the matches, in search order
            return { posts: ids.map((id) => found[id]).filter(Boolean), totalPages };
        }

        // ─── Batch sub-fetchers (each returns an id → object lookup map) ─────────

        /**
         * Fetch multiple media objects in one request.
         * @param {number[]} ids
         * @returns {Promise<Object>}  { [id]: mediaObject }
         */
        async function fetchMediaBatch(ids) {
            if (!ids.length) return {};
            try {
                const results = await $.ajax({
                    url: `${CONFIG.baseUrl}/wp-json/wp/v2/media`,
                    method: 'GET',
                    data: {
                        include:  ids.join(','),
                        per_page: ids.length,
                        _fields:  'id,source_url,alt_text,media_details',
                    },
                });
                return _toMap(results);
            } catch {
                return {};
            }
        }

        /**
         * Fetch multiple authors in one request.
         * @param {number[]} ids
         * @returns {Promise<Object>}  { [id]: authorObject }
         */
        async function fetchAuthorBatch(ids) {
            if (!ids.length) return {};
            try {
                const results = await $.ajax({
                    url: `${CONFIG.baseUrl}/wp-json/wp/v2/users`,
                    method: 'GET',
                    data: {
                        include:  ids.join(','),
                        per_page: ids.length,
                        _fields:  'id,name,slug,link',
                    },
                });
                return _toMap(results);
            } catch {
                return {};
            }
        }

        /**
         * Fetch multiple tags in one request.
         * @param {number[]} ids
         * @returns {Promise<Object>}  { [id]: tagObject }
         */
        async function fetchTagBatch(ids) {
            if (!ids.length) return {};
            try {
                const results = await $.ajax({
                    url: `${CONFIG.baseUrl}/wp-json/wp/v2/tags`,
                    method: 'GET',
                    data: {
                        include:  ids.join(','),
                        per_page: ids.length,
                        _fields:  'id,name,slug,link',
                    },
                });
                return _toMap(results);
            } catch {
                return {};
            }
        }

        // ─── Renderer ────────────────────────────────────────────────────────────
        function renderDate(dateString) {
            let locale = '<?= $locale ?>';
            dateString += 'Z';
            if ('en' === locale) {
                return new Date(dateString).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric',});
            } else if ('th' === locale) {
                return new Date(dateString).toLocaleDateString('th', {year: 'numeric', month: 'long', day: 'numeric',});
            }
            let postDate = new Date(dateString), day = postDate.getDate(), month = postDate.getMonth(), year = postDate.getFullYear();
            if ('en-Shaw' === locale) {
                let monthArray = ['𐑡𐑨𐑯𐑘𐑫𐑼𐑦', '𐑓𐑧𐑚𐑮𐑫𐑼𐑦', '𐑥𐑸𐑗', '𐑱𐑐𐑮𐑩𐑤', '𐑥𐑱', '𐑡𐑵𐑯', '𐑡𐑩𐑤𐑲', '𐑷𐑜𐑩𐑕𐑑', '𐑕𐑧𐑐𐑑𐑧𐑥𐑚𐑼', '𐑪𐑒𐑑𐑴𐑚𐑼', '𐑯𐑴𐑝𐑧𐑥𐑚𐑼', '𐑛𐑦𐑕𐑧𐑥𐑚𐑼'];
                return `${monthArray[month]} ${day}, ${year}`;
            } else if ('zh-TW' === locale || 'ja' === locale) {
                month += 1;
                if ('ja' === locale) {
                    year = "令和"+(year-2018);
                } else {
                    year -= 1911;
                }
                return `${year}年${month}月${day}日`;
            }
        }
        function renderPosts(posts) {
            const $container = $('#wordpress-posts');
            $container.empty();

            if (!posts.length) {
                $container.html('<p class="wp-no-posts">No posts found.</p>');
                return;
            }

            posts.forEach((post) => {
                const title   = post.title?.rendered   || '(Untitled)';
                const excerpt = post.excerpt?.rendered || '';
                const date    = post.date_gmt ? renderDate(post.date_gmt) : '';
                const sticky  = (post.sticky ? '<span class="post-pin"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i> <?= lang('PersonalLife.pinned') ?></span>' : '')

                const imgSrc  = post.mediaObj?.source_url || '';
                const imgAlt  = post.mediaObj?.alt_text   || title;
                const postLink = `<?= base_url($locale . '/blog-post') ?>/${_esc(post.id)}/${_esc(post.slug)}`;
                const cover   = imgSrc
                    ? `<img src="${_esc(imgSrc)}" alt="${_esc(imgAlt)}" loading="lazy">`
                    : NO_IMAGE;
                const imgHtml = `<a class="post-img" href="${postLink}" tabindex="-1" aria-hidden="true">${cover}</a>`;

                const authorName = post.authorObj?.name || '';
                const tagsHtml = (post.tagObjs || [])
                    .map((t) => `<a href="?m=tags&ms=${encodeURIComponent(t.name)}&id=${_esc(t.id)}">${_esc(t.name)}</a>`)
                    .join('');

                const $card = $(`
        <article class="post" data-id="${post.id}" data-slug="${_esc(post.slug)}">
          ${imgHtml}
          <div class="post-body">
            <h2><a href="${postLink}">${title}</a></h2>
            <p class="post-meta">${sticky}<time datetime="${post.date_gmt}">${date}</time><span>${_esc(authorName)}</span></p>
            <div class="post-excerpt">${excerpt}</div>
            ${tagsHtml ? `<div class="post-tags">${tagsHtml}</div>` : ''}
          </div>
        </article>
      `);

                $container.append($card);
            });
        }

        // ─── Pagination ──────────────────────────────────────────────────────────

        /** The page number in the address bar (?page=3), or 1. */
        function _pageFromUrl() {
            const page = parseInt(new URLSearchParams(location.search).get('page'), 10);
            return page > 0 ? page : 1;
        }

        /** This address with another page number; the tag or category filter stays. */
        function _pageUrl(page) {
            const url = new URL(location.href);
            if (page > 1) url.searchParams.set('page', page);
            else url.searchParams.delete('page');
            return url.href;
        }

        /** Load a page the visitor picked, and put it in the address bar. */
        function _goToPage(page) {
            if (page === CONFIG.currentPage) return;
            history.pushState(null, '', _pageUrl(page));
            loadPage(page);
        }

        /** First, last, and the pages around the current one: 1 … 4 5 6 … 12 */
        function _renderPageLinks() {
            const { currentPage, totalPages } = CONFIG;
            const $pages = $('#wp-pages');
            const hadFocus = $pages[0].contains(document.activeElement);
            let html = '', last = 0;
            for (let n = 1; n <= totalPages; n++) {
                if (n > 1 && n < totalPages && Math.abs(n - currentPage) > 1) continue;
                if (n - last > 1) html += '<span>…</span>';
                html += `<a href="${_esc(_pageUrl(n))}" data-page="${n}"${n === currentPage ? ' aria-current="page"' : ''}>${n}</a>`;
                last = n;
            }
            $pages.html(html);
            if (hadFocus) $pages.find('[aria-current]').trigger('focus');
        }

        function _updatePagination() {
            const { currentPage, totalPages } = CONFIG;

            _renderPageLinks();

            // aria-disabled, not disabled: the button keeps keyboard focus on the first and last page
            $('#wp-prev').attr('aria-disabled', currentPage <= 1);
            $('#wp-next').attr('aria-disabled', currentPage >= totalPages);
        }

        function _bindControls() {
            $(document).on('click', '#wp-prev', function () {
                if ('true' !== $(this).attr('aria-disabled')) _goToPage(CONFIG.currentPage - 1);
            });

            $(document).on('click', '#wp-next', function () {
                if ('true' !== $(this).attr('aria-disabled')) _goToPage(CONFIG.currentPage + 1);
            });

            $(document).on('click', '#wp-pages a', function (e) {
                if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return; // new tab or window
                e.preventDefault();
                _goToPage(Number(this.dataset.page));
            });

            // Back and Forward
            window.addEventListener('popstate', () => {
                const page = _pageFromUrl();
                if (page !== CONFIG.currentPage) loadPage(page);
            });
        }

        // ─── Utility helpers ─────────────────────────────────────────────────────

        /** Convert an array of objects with .id into a keyed lookup map. */
        function _toMap(arr) {
            return arr.reduce((acc, item) => { acc[item.id] = item; return acc; }, {});
        }

        /** Deduplicate an array of primitives. */
        function _unique(arr) {
            return [...new Set(arr)];
        }

        function _setLoading(state) {
            $('#wordpress-posts').toggleClass('is-loading', state);
            $('#wp-prev, #wp-next').prop('disabled', state);
        }

        function _renderError(err) {
            const msg = err?.responseJSON?.message || err?.statusText || 'Unknown error';
            $('#wordpress-posts').html(`<p class="wp-error">Failed to load posts: ${_esc(msg)}</p>`);
        }

        function _esc(str) {
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        // ─── Public API ──────────────────────────────────────────────────────────

        return { init, loadPage, fetchMediaBatch, fetchAuthorBatch, fetchTagBatch, renderPosts };
    })();
    $(function () {
        WPPosts.init({ baseUrl: 'https://blog.ratinan.com' });
    });
</script>
<?php include "_aos.php"; ?>
</body>
</html>