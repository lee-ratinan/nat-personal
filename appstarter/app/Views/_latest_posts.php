<?php // Fills #wordpress-posts with the 3 newest posts. Set $posts_tag to limit them to one tag. ?>
<script>
    /**
     * WordPress REST API — Posts Fetcher & Renderer
     * Usage:
     *   WPPosts.init({ baseUrl: 'https://your-site.com' });
     */
    const WPPosts = (() => {
        const CONFIG = {
            baseUrl: '',
            perPage: 3,
        };

        function init(options = {}) {
            CONFIG.baseUrl = (options.baseUrl || '').replace(/\/$/, '');
            CONFIG.perPage = options.perPage || 3;
            loadPage(1);
        }

        async function loadPage(page) {
            try {
                const posts = await _fetchPosts(page);
                const mediaIds = _unique(posts.map((p) => p.featured_media).filter(Boolean));
                const mediaMap = await fetchMediaBatch(mediaIds);
                renderPosts(posts.map((post) => ({...post, mediaObj: mediaMap[post.featured_media] || null})));
            } catch (err) {
                _renderError(err);
            }
        }

        async function _fetchPosts(page) {
            const params = new URLSearchParams({
                _fields: 'id,date_gmt,title,featured_media,slug',
                per_page: CONFIG.perPage,
                <?= isset($posts_tag) ? 'tags: ' . (int) $posts_tag . ',' : '' ?>

                sticky: false, // newest first, without the pinned post
                page,
            });
            const response = await fetch(`${CONFIG.baseUrl}/wp-json/wp/v2/posts?${params}`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        }

        async function fetchMediaBatch(ids) {
            if (!ids.length) return {};
            try {
                const params = new URLSearchParams({
                    include: ids.join(','),
                    per_page: ids.length,
                    _fields: 'id,source_url,alt_text,media_details',
                });
                const response = await fetch(`${CONFIG.baseUrl}/wp-json/wp/v2/media?${params}`);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return _toMap(await response.json());
            } catch {
                return {};
            }
        }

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
            const container = document.getElementById('wordpress-posts');
            if (!posts.length) {
                container.innerHTML = '<p class="muted">No posts were found.</p>';
                return;
            }
            container.innerHTML = posts.map((post) => {
                const title = post.title?.rendered || '(Untitled)';
                const imgSrc = post.mediaObj?.source_url || '';
                const postLink = `<?= base_url($locale . '/blog-post') ?>/${_esc(post.id)}/${_esc(post.slug)}`;
                return `
                    <a class="tile" href="${postLink}" target="_blank">
                        ${imgSrc ? `<img src="${_esc(imgSrc)}" alt="" loading="lazy">` : ''}
                        <span class="tile-title">${title}</span>
                        ${post.date_gmt ? `<time class="tile-meta" datetime="${_esc(post.date_gmt)}">${renderDate(post.date_gmt)}</time>` : ''}
                    </a>`;
            }).join('');
        }

        function _toMap(arr) {
            return arr.reduce((acc, item) => { acc[item.id] = item; return acc; }, {});
        }

        function _unique(arr) {
            return [...new Set(arr)];
        }

        function _renderError(err) {
            const msg = err?.message || err?.statusText || 'Unknown error';
            document.getElementById('wordpress-posts').innerHTML = `<p class="muted">Failed to load posts: ${_esc(msg)}</p>`;
        }

        function _esc(str) {
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        return { init, loadPage, fetchMediaBatch, renderPosts };
    })();
    WPPosts.init({ baseUrl: 'https://blog.ratinan.com' });
</script>
