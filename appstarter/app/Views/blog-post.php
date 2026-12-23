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
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if ('en' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <?php elseif ('th' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wdth,wght@87.5,100..900&family=Sarabun:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <?php elseif ('zh-TW' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+TC:wght@100..900&display=swap" rel="stylesheet">
    <?php elseif ('ja' == $locale) : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@100..900&display=swap" rel="stylesheet">
    <?php else : ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Shavian&display=swap" rel="stylesheet">
    <?php endif; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/fontawesome-free-7.1.0-web/css/all.min.css') ?>" rel="stylesheet">
    <!-- hreflang -->
    <link rel="alternate" hreflang="en" href="<?= base_url('en/blog-post' . @$post_slug) ?>"/>
    <link rel="alternate" hreflang="th" href="<?= base_url('th/blog-post' . @$post_slug) ?>"/>
    <link rel="alternate" hreflang="ja" href="<?= base_url('ja/blog-post' . @$post_slug) ?>"/>
    <link rel="alternate" hreflang="zh-TW" href="<?= base_url('zh-TW/blog-post' . @$post_slug) ?>"/>
    <link rel="alternate" hreflang="en-Shaw" href="<?= base_url('en-Shaw/blog-post' . @$post_slug) ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?= base_url('blog-post' . @$post_slug) ?>"/>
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
<body class="<?= $locale ?>">
<div class="page">
    <?php include "_top_menu.php"; ?>

    <main class="post-full">
        <header class="page-head">
            <p><a href="<?= base_url($locale . '/blog') ?>"><?= lang('Home.system.pages.blog') ?></a></p>
            <h1 id="post-title" tabindex="-1"></h1>
        </header>
        <div id="wordpress-post">
            <div class="text-center m-5"><span class="spinner-border"></span></div>
        </div>
        <form class="post-password" id="password-form" hidden>
            <p><i class="fa-solid fa-lock" aria-hidden="true"></i> <?= lang('Home.password-prompt') ?></p>
            <label for="password-input" class="form-label"><?= lang('Home.password') ?></label>
            <input type="password" class="form-control" id="password-input" aria-describedby="password-error" required>
            <p class="post-pin" id="password-error" role="alert"></p>
            <button type="submit"><?= lang('Home.submit') ?></button>
        </form>
        <div id="share-container" class="post-share">
            <button type="button" class="btn-share btn-share-facebook" aria-label="Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></button>
            <button type="button" class="btn-share btn-share-twitter" aria-label="X"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></button>
            <button type="button" class="btn-share btn-share-threads" aria-label="Threads"><i class="fa-brands fa-threads" aria-hidden="true"></i></button>
            <button type="button" class="btn-share btn-share-bookmark"><i class="fa-regular fa-bookmark" aria-hidden="true"></i> Bookmark</button>
            <button type="button" class="btn-share btn-share-copy-link"><i class="fa-regular fa-copy" aria-hidden="true"></i> Copy</button>
            <button type="button" class="btn-share btn-share-qr" aria-label="QR code"><i class="fa-solid fa-qrcode" aria-hidden="true"></i></button>
        </div>
        <div class="text-center mb-5" id="qr-code" style="display:none">
            <canvas id="canvas"></canvas>
        </div>
    </main>

    <footer class="page-foot">
        <?php include_once "_footer_menu.php"; ?>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>
<script src="<?= base_url('assets/js/sharer.js') ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.1/js/glightbox.min.js" integrity="sha512-XL54SjceXZFzblziNnaFFaXggzqCuZrFS4loWPpvPJ6Kg0kc2HyL89+cPeH0GMq0sKL2SegzUmA8Lx9a0st2ow==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.1/css/glightbox.min.css" integrity="sha512-T+KoG3fbDoSnlgEXFQqwcTC9AdkFIxhBlmoaFqYaIjq2ShhNwNao9AKaLUPMfwiBPL0ScxAtc+UYbHAgvd+sjQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script>
    /**
     * WordPress REST API — Single Post Fetcher & Renderer
     * Requires: jQuery
     *
     * Total API calls: 4
     *   1 × /wp/v2/posts/:id  or  /wp/v2/posts?slug=:slug
     *   1 × /wp/v2/media/:id
     *   1 × /wp/v2/users/:id
     *   1 × /wp/v2/tags?include=...
     *
     * Usage:
     *   WPPost.init({ baseUrl: 'https://your-site.com' });
     *   WPPost.loadById(123);
     *   WPPost.loadBySlug('my-post-slug');
     */
    const WPPost = (() => {
        // ─── Config ──────────────────────────────────────────────────────────────
        const CONFIG = {
            baseUrl: '',
        };

        // ─── Public: Initialise ──────────────────────────────────────────────────

        function init(options = {}) {
            CONFIG.baseUrl = (options.baseUrl || '').replace(/\/$/, '');
        }

        // ─── Public: Load by ID ──────────────────────────────────────────────────

        /**
         * Fetch and render a single post by its numeric ID.
         * A protected post comes back without its content until the right password is sent.
         * @param {number} id
         * @param {string} [password]
         */
        async function loadById(id, password) {
            _setLoading(true);
            $('#password-error').text('');
            try {
                const post = await _fetchById(id, password);
                if (post.content?.protected && !post.content.rendered) {
                    _askPassword(post, password);
                    return;
                }
                const enriched = await _enrich(post);
                renderPost(enriched);
                if (password) {
                    $('#password-form').prop('hidden', true);
                    $('#post-title').trigger('focus');
                }
            } catch (err) {
                // a failed attempt keeps the form, so the visitor can try again
                password ? $('#password-error').text(_errorText(err)) : _renderError(err);
            } finally {
                _setLoading(false);
            }
        }

        function _askPassword(post, password) {
            $('#post-title').html(post.title?.rendered || '(Untitled)');
            $('#wordpress-post').empty();
            $('#password-form').prop('hidden', false);
            if (password) {
                $('#password-error').text(<?= json_encode(lang('Home.password-error')) ?>);
                $('#password-input').val('').trigger('focus');
            }
        }

        // ─── Public: Load by Slug ────────────────────────────────────────────────

        /**
         * Fetch and render a single post by its slug.
         * @param {string} slug
         */
        async function loadBySlug(slug) {
            _setLoading(true);
            try {
                const post = await _fetchBySlug(slug);
                const enriched = await _enrich(post);
                renderPost(enriched);
            } catch (err) {
                _renderError(err);
            } finally {
                _setLoading(false);
            }
        }

        // ─── Step 1a: Fetch by ID ────────────────────────────────────────────────

        function _fetchById(id, password) {
            const url = `${CONFIG.baseUrl}/wp-json/wp/v2/posts/${id}`;
            const _fields = 'id,date_gmt,excerpt,title,content,featured_media,slug,tags,author';
            if (!password) return $.ajax({ url, data: { _fields } });
            // sent in the body, not the address, so the password stays out of server logs and caches
            return $.ajax({
                url: `${url}?_method=GET`,
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ password, _fields }),
            });
        }

        // ─── Step 1b: Fetch by Slug ──────────────────────────────────────────────

        async function _fetchBySlug(slug) {
            const results = await $.ajax({
                url: `${CONFIG.baseUrl}/wp-json/wp/v2/posts`,
                method: 'GET',
                data: {
                    slug,
                    _fields: 'id,date_gmt,excerpt,title,content,featured_media,slug,tags,author',
                },
            });

            if (!results || results.length === 0) {
                throw { statusText: `No post found with slug "${slug}"` };
            }

            return results[0];
        }

        // ─── Step 2: Batch-enrich (3 parallel calls) ─────────────────────────────

        async function _enrich(post) {
            const mediaIds  = post.featured_media ? [post.featured_media] : [];
            const authorIds = post.author         ? [post.author]         : [];
            const tagIds    = post.tags           || [];

            const [mediaMap, authorMap, tagMap] = await Promise.all([
                _fetchMediaBatch(mediaIds),
                _fetchAuthorBatch(authorIds),
                _fetchTagBatch(tagIds),
            ]);

            return {
                ...post,
                mediaObj:  mediaMap[post.featured_media] || null,
                authorObj: authorMap[post.author]        || null,
                tagObjs:   tagIds.map((id) => tagMap[id]).filter(Boolean),
            };
        }

        // ─── Sub-fetchers ────────────────────────────────────────────────────────

        async function _fetchMediaBatch(ids) {
            if (!ids.length) return {};
            try {
                const results = await $.ajax({
                    url: `${CONFIG.baseUrl}/wp-json/wp/v2/media`,
                    method: 'GET',
                    data: { include: ids.join(','), per_page: ids.length, _fields: 'id,source_url,alt_text,media_details' },
                });
                return _toMap(results);
            } catch { return {}; }
        }

        async function _fetchAuthorBatch(ids) {
            if (!ids.length) return {};
            try {
                const results = await $.ajax({
                    url: `${CONFIG.baseUrl}/wp-json/wp/v2/users`,
                    method: 'GET',
                    data: { include: ids.join(','), per_page: ids.length, _fields: 'id,name,slug,avatar_urls,link' },
                });
                return _toMap(results);
            } catch { return {}; }
        }

        async function _fetchTagBatch(ids) {
            if (!ids.length) return {};
            try {
                const results = await $.ajax({
                    url: `${CONFIG.baseUrl}/wp-json/wp/v2/tags`,
                    method: 'GET',
                    data: { include: ids.join(','), per_page: ids.length, _fields: 'id,name,slug,link' },
                });
                return _toMap(results);
            } catch { return {}; }
        }

        async function _glightboxInit() {
            // Find each figure in the gallery
            const figures = document.querySelectorAll('.wp-block-gallery figure');

            figures.forEach(function (figure) {
                // Skip if already processed
                if (figure.querySelector('a.glightbox')) return;

                const img = figure.querySelector('img');
                if (!img) return;

                const caption = figure.querySelector('figcaption');
                const description = caption ? caption.innerHTML.trim() : '';

                // Prefer full-size image if available
                const fullUrl = img.getAttribute('data-full-url') || img.src;

                const link = document.createElement('a');
                link.href = fullUrl;
                link.classList.add('glightbox');

                // Build data-glightbox attribute
                let glightboxData = 'title: Gallery';
                if (description) {
                    glightboxData += `; description: ${description}`;
                }
                link.setAttribute('data-glightbox', glightboxData);

                // Move ALL children into the link (img + figcaption)
                while (figure.firstChild) {
                    link.appendChild(figure.firstChild);
                }

                figure.appendChild(link);
            });
            // Init GLightbox on those links
            GLightbox({
                selector: 'a.glightbox'
            });
        }

        // ─── Renderer ────────────────────────────────────────────────────────────

        function renderReadingTime(htmlString) {
            if (!htmlString || typeof htmlString !== 'string') {
                return { words: 0, minutes: 0 };
            }
            // 1. Strip HTML tags using a fast regex (good enough for text extraction)
            const cleanText = htmlString
                .replace(/<[^>]*>/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();
            if (!cleanText) {
                return { words: 0, minutes: 0 };
            }
            // 2. Count words using Intl.Segmenter (Handles English, Thai, Japanese, etc. simultaneously)
            const segmenter = new Intl.Segmenter(undefined, { granularity: 'word' });
            const segments = segmenter.segment(cleanText);
            let wordsRaw = 0;
            for (const segment of segments) {
                if (segment.isWordLike) {
                    wordsRaw++;
                }
            }
            // 3. Calculate Reading Time
            const WORDS_PER_MINUTE = 200;
            const minutesRaw = Math.ceil(wordsRaw / WORDS_PER_MINUTE);
            const words = wordsRaw.toLocaleString();
            const minutes = minutesRaw.toLocaleString();
            return `<?= lang('Home.read-cnt') ?>`;
        }
        function renderDate(dateString) {
            let locale = '<?= $locale ?>';
            if ('th' === locale || 'zh-TW' === locale || 'ja' === locale) {
                return new Date(dateString).toLocaleDateString(locale, {
                    year: 'numeric', month: 'long', day: 'numeric',
                });
            } else if ('en-Shaw' === locale) {
                let postDate = new Date(dateString);
                let day = postDate.getDate(), month = postDate.getMonth(), year = postDate.getFullYear();
                let monthArray = ['𐑡𐑨𐑯𐑘𐑫𐑼𐑦', '𐑓𐑧𐑚𐑮𐑫𐑼𐑦', '𐑥𐑸𐑗', '𐑱𐑐𐑮𐑩𐑤', '𐑥𐑱', '𐑡𐑵𐑯', '𐑡𐑩𐑤𐑲', '𐑷𐑜𐑩𐑕𐑑', '𐑕𐑧𐑐𐑑𐑧𐑥𐑚𐑼', '𐑪𐑒𐑑𐑴𐑚𐑼', '𐑯𐑴𐑝𐑧𐑥𐑚𐑼', '𐑛𐑦𐑕𐑧𐑥𐑚𐑼'];
                return `${monthArray[month]} ${day}, ${year}`;
            }
            return new Date(dateString).toLocaleDateString('en-US', {
                year: 'numeric', month: 'long', day: 'numeric',
            });
        }

        /**
         * Render an enriched post into #wordpress-post.
         * @param {Object} post
         */
        function renderPost(post) {
            const $container = $('#wordpress-post');
            $container.empty();

            const title   = post.title?.rendered   || '(Untitled)';
            const content = post.content?.rendered || '';
            const date    = post.date_gmt ? renderDate(post.date_gmt) : '';

            // Featured image
            const imgSrc  = post.mediaObj?.source_url || '';
            const imgAlt  = post.mediaObj?.alt_text   || title;
            const imgHtml = imgSrc
                ? `<img class="post-cover" src="${_esc(imgSrc)}" alt="${_esc(imgAlt)}">`
                : '';

            const authorName = post.authorObj?.name || '';

            // Tags
            const tagsHtml = (post.tagObjs || [])
                .map((t) => `<a href="<?= base_url($locale . '/blog') ?>?m=tags&ms=${encodeURIComponent(t.name)}&id=${_esc(t.id)}">${_esc(t.name)}</a>`)
                .join('');
            // Reading time
            let readingTimeString = renderReadingTime(content);

            $('#post-title').html(title);
            $container.html(`
      <article id="main-post" data-id="${post.id}" data-slug="${_esc(post.slug)}">
        <p class="post-meta"><time datetime="${post.date_gmt}">${date}</time><span>${_esc(authorName)}</span><span>${readingTimeString}</span></p>
        ${imgHtml}
        <div class="post-content">${content}</div>
        ${tagsHtml ? `<div class="post-tags">${tagsHtml}</div>` : ''}
      </article>
    `);
            _glightboxInit();
            _countImg();
        }

        // ─── Utility helpers ─────────────────────────────────────────────────────

        function _countImg() {
            // Look for the required elements
            const imageContainer = document.querySelector('.count-img');
            const contentContainer = document.querySelector('.post-content');

// Proceed only if both elements exist on the page
            if (imageContainer && contentContainer) {
                // Count the images inside .count-img
                const count = imageContainer.querySelectorAll('img').length;

                // Create a element to display the count
                const countDisplay = document.createElement('p');
                countDisplay.className = 'image-count-display';
                countDisplay.innerHTML = `<i class="fa-regular fa-images" aria-hidden="true"></i> ${count}`;

                // Append it to the end of .post-content
                contentContainer.appendChild(countDisplay);
            }
        }
        function _toMap(arr) {
            return arr.reduce((acc, item) => { acc[item.id] = item; return acc; }, {});
        }

        function _setLoading(state) {
            $('#wordpress-post').toggleClass('is-loading', state);
            $('#password-form button').prop('disabled', state);
        }

        function _errorText(err) {
            return `Failed to load post: ${err?.responseJSON?.message || err?.statusText || 'Unknown error'}`;
        }

        function _renderError(err) {
            $('#wordpress-post').html(`<p class="wp-error">${_esc(_errorText(err))}</p>`);
        }

        function _esc(str) {
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }
        // ─── Public API ──────────────────────────────────────────────────────────
        return { init, loadById, loadBySlug, renderPost };
    })();
    $(function () {
      WPPost.init({ baseUrl: 'https://blog.ratinan.com' });
      WPPost.loadById(<?= $post_id ?>);
      $('#password-form').on('submit', function (event) {
          event.preventDefault();
          WPPost.loadById(<?= $post_id ?>, $('#password-input').val());
      });
    });
</script>
<?php include "_aos.php"; ?>
</body>
</html>