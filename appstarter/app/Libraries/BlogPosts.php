<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Exceptions\HTTPException;

/**
 * Looks up the blog posts, which live in WordPress, for the parts of the pages the server writes
 */
class BlogPosts
{
    private const API       = 'https://blog.ratinan.com/wp-json/wp/v2/posts';
    private const FRESH_FOR = 10 * MINUTE;
    private const LIST_FOR  = HOUR;
    private const KEEP_FOR  = MONTH; // an old copy stands in while WordPress is down

    /**
     * Find a published post
     * @param int $id
     * @return array|false|null id, slug, title and description as plain text; false when there is no such post, null when WordPress could not tell
     */
    public function find(int $id): array|false|null
    {
        $key    = 'blog_post_' . $id;
        $cached = cache($key);
        if ($cached && $cached['time'] > time() - self::FRESH_FOR) {
            return $cached['post'];
        }
        try {
            $response = service('curlrequest')->get(self::API . '/' . $id, [
                'query'           => ['_fields' => 'id,slug,title,excerpt'],
                'timeout'         => 3,
                'connect_timeout' => 2,
                'http_errors'     => false,
            ]);
            $body = json_decode($response->getBody() ?? '', true);
        } catch (HTTPException $e) {
            log_message('error', 'Blog post ' . $id . ' not looked up: ' . $e->getMessage());
            return $cached['post'] ?? null;
        }
        // Go by WordPress's own code, not the status: a broken or blocked API can answer 404 or 401 too
        if (in_array($body['code'] ?? '', ['rest_post_invalid_id', 'rest_forbidden'], true)) { // never existed, or not published
            cache()->delete($key);
            return false;
        }
        if (200 !== $response->getStatusCode() || !isset($body['id'], $body['slug'], $body['title']['rendered'])) {
            log_message('error', 'Blog post ' . $id . ' not looked up: status ' . $response->getStatusCode());
            return $cached['post'] ?? null;
        }
        $post = [
            'id'          => $body['id'],
            'slug'        => $body['slug'],
            'title'       => $this->plainText($body['title']['rendered']),
            'description' => mb_strimwidth($this->plainText($body['excerpt']['rendered'] ?? ''), 0, 160, '…'),
        ];
        cache()->save($key, ['time' => time(), 'post' => $post], self::KEEP_FOR);
        return $post;
    }

    /**
     * List every published post that needs no password
     * @return array rows of id, slug and modified (UTC); empty when WordPress is down and there is no old copy
     */
    public function all(): array
    {
        $key    = 'blog_posts_all';
        $cached = cache($key);
        if ($cached && $cached['time'] > time() - self::LIST_FOR) {
            return $cached['posts'];
        }
        $posts = [];
        $page  = 1;
        do {
            try {
                $response = service('curlrequest')->get(self::API, [
                    'query'           => ['_fields' => 'id,slug,modified_gmt,content.protected', 'per_page' => 100, 'page' => $page, 'orderby' => 'id'],
                    'timeout'         => 10,
                    'connect_timeout' => 2,
                    'http_errors'     => false,
                ]);
                $status = $response->getStatusCode();
                $rows   = json_decode($response->getBody() ?? '', true);
            } catch (HTTPException $e) {
                $status = $e->getMessage();
                $rows   = null;
            }
            if (200 !== $status || !is_array($rows)) { // half a list would drop posts from the sitemap
                log_message('error', 'Blog posts not listed: ' . $status);
                return $cached['posts'] ?? [];
            }
            foreach ($rows as $row) {
                if (empty($row['content']['protected'])) {
                    $posts[] = ['id' => $row['id'], 'slug' => $row['slug'], 'modified' => $row['modified_gmt'] . '+00:00'];
                }
            }
        } while ($page++ < (int) $response->getHeaderLine('X-WP-TotalPages'));
        cache()->save($key, ['time' => time(), 'posts' => $posts], self::KEEP_FOR);
        return $posts;
    }

    private function plainText(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
