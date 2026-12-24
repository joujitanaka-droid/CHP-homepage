<?php
/**
 * 金属リサイクルセンター (CHP) テーマ functions.php
 */

// 親テーマのスタイルを読み込む
add_action('wp_enqueue_scripts', 'chp_enqueue_styles');
function chp_enqueue_styles() {
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );
    wp_enqueue_style(
        'chp-main-style',
        get_stylesheet_directory_uri() . '/assets/css/style.css',
        ['parent-style'],
        '1.0.0'
    );
    wp_enqueue_script(
        'chp-main-script',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        [],
        filemtime(get_stylesheet_directory() . '/assets/js/main.js'),
        true  // フッターで読み込み
    );
}

// CHPページではWordPressデフォルトのheader/footerを非表示にする（任意）
// テンプレート側で get_header()/get_footer() を省略すれば自動的に適用されます

// 初期サンプルと旧提案ページだけを対象にする。固定ページの追加や再利用を妨げない。
function chp_search_omissions($post_type) {
    $candidates = [
        'post' => [1 => ['hello-world', 'Hello world!']],
        'page' => [2 => ['sample-page', 'サンプルページ'], 17 => ['renewal-preview', null]],
    ];
    $ids = [];
    foreach ($candidates[$post_type] ?? [] as $id => [$slug, $title]) {
        $item = get_post($id);
        if ($item && $item->post_type === $post_type && $item->post_name === $slug
            && ($title === null || $item->post_title === $title)) {
            $ids[] = $id;
        }
    }
    return $ids;
}

function chp_only_sample_post() {
    return in_array(1, chp_search_omissions('post'), true)
        && get_post_status(1) === 'publish'
        && (int) wp_count_posts('post')->publish === 1;
}

add_filter('wp_sitemaps_posts_query_args', static function ($args, $type) {
    $ids = chp_search_omissions($type);
    if ($ids) {
        $args['post__not_in'] = array_unique(array_merge((array) ($args['post__not_in'] ?? []), $ids));
    }
    return $args;
}, 10, 2);

// 実際の記事が公開されれば著者・カテゴリーの一覧も通常どおり扱う。
add_filter('wp_sitemaps_taxonomies_query_args', static function ($args, $taxonomy) {
    if ($taxonomy === 'category' && chp_only_sample_post()) {
        $args['exclude'] = array_unique(array_merge(wp_parse_id_list($args['exclude'] ?? []), [1]));
    }
    return $args;
}, 10, 2);

add_filter('wp_sitemaps_users_query_args', static function ($args) {
    if (chp_only_sample_post()) {
        $author = (int) get_post(1)->post_author;
        $args['exclude'] = array_unique(array_merge(wp_parse_id_list($args['exclude'] ?? []), [$author]));
    }
    return $args;
});

add_filter('wp_robots', static function ($robots) {
    $skip = false;
    if (is_singular(['page', 'post'])) {
        $page = get_queried_object();
        $skip = $page instanceof WP_Post && in_array((int) $page->ID, chp_search_omissions($page->post_type), true);
    } elseif ((is_category(1) || is_author() || is_date()) && chp_only_sample_post()) {
        $skip = !is_author() || (int) get_queried_object_id() === (int) get_post(1)->post_author;
    }
    if ($skip) {
        unset($robots['index']);
        $robots['noindex'] = true;
    }
    return $robots;
}, 20);

// 本文はテンプレートにあるため、記事の編集日時と本文の改訂日の新しい方を使う。
// 日付は本文に重要な変更があった場合のみ更新し、再配信やリクエスト時には変えない。
add_filter('wp_sitemaps_posts_entry', static function ($entry, $post, $type) {
    if ($type === 'page' && in_array((int) $post->ID, [10, 12, 14], true)) {
        $revised = '2026-12-25';
        if (empty($entry['lastmod']) || strtotime($entry['lastmod']) < strtotime($revised.'T00:00:00+09:00')) {
            $entry['lastmod'] = $revised;
        }
    }
    return $entry;
}, 10, 3);
