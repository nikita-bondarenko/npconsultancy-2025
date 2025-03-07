<?php


function get_image_placeholder()
{
    return CRYPTO_THEME_URI . '/assets/images/placeholder.webp';
}

function get_best_article()
{
    $args = ['post_type' => "post", "numberposts" => 1];

    if (is_category()) {
        $args['category'] = get_queried_object_id();
    }

    $best_article_query = get_posts($args);

    if ($best_article_query) {
        return $best_article_query[0];
    }
}

function get_all_articles_link()
{
    $all_articles_link = get_permalink(192);
    $sort = isset($_GET['sort']) ? $_GET['sort'] : false;
    $search = isset($_GET['search']) ? $_GET['search'] : false;

    if ($sort) {
        $all_articles_link = add_query_arg('sort', $sort, $all_articles_link);
    }

    if ($search) {
        $all_articles_link = add_query_arg('search', $search, $all_articles_link);
    }

    return $all_articles_link;
}

function get_image_data($id, $size = 'full')
{
    $image_url = wp_get_attachment_image_url($id, $size);
    $image_alt = get_post_meta($id, '_wp_attachment_image_alt', true);
    $image_title = get_the_title($id);

    return [
        'url' => $image_url,
        'alt' => $image_alt,
        'title' => $image_title,
    ];
}

function crypto_get_excerpt($args = ''): string
{
    global $post;

    if (is_string($args)) {
        parse_str($args, $args);
    }

    $rg = (object) array_merge([
        'maxchar'           => 350,
        'text'              => '',
        'autop'             => true,
        'more_text'         => 'Reed more...',
        'ignore_more'       => false,
        'save_tags'         => '<strong><b><a><em><i><var><code><span>',
        'sanitize_callback' => static function (string $text, object $rg) {
            return strip_tags($text, $rg->save_tags);
        },
    ], $args);

    $rg = apply_filters('detipro_excerpt_args', $rg);

    if (! $rg->text) {
        $rg->text = $post->post_excerpt ?: $post->post_content;
    }

    $text = $rg->text;
    // strip content shortcodes: [foo]some data[/foo]. Consider markdown
    $text = preg_replace('~\[([a-z0-9_-]+)[^\]]*\](?!\().*?\[/\1\]~is', '', $text);
    // strip others shortcodes: [singlepic id=3]. Consider markdown
    $text = preg_replace('~\[/?[^\]]*\](?!\()~', '', $text);
    // strip direct URLs
    $text = preg_replace('~(?<=\s)https?://.+\s~', '', $text);
    $text = trim($text);

    // <!--more-->
    if (! $rg->ignore_more && strpos($text, '<!--more-->')) {
        preg_match('/(.*)<!--more-->/s', $text, $mm);
        $text = trim($mm[1]);
        $text_append = sprintf(' <a href="%s#more-%d">%s</a>', get_permalink($post), $post->ID, $rg->more_text);
    }
    // text, excerpt, content
    else {

        $text = call_user_func($rg->sanitize_callback, $text, $rg);
        $has_tags = false !== strpos($text, '<');

        // collect html tags
        if ($has_tags) {
            $tags_collection = [];
            $nn = 0;

            $text = preg_replace_callback('/<[^>]+>/', static function ($match) use (&$tags_collection, &$nn) {
                $nn++;
                $holder = "~$nn";
                $tags_collection[$holder] = $match[0];

                return $holder;
            }, $text);
        }

        // cut text
        $cuted_text = mb_substr($text, 0, $rg->maxchar);
        if ($text !== $cuted_text) {

            // del last word, it not complate in 99%
            $text = preg_replace('/(.*)\s\S*$/s', '\\1...', trim($cuted_text));
        }

        // bring html tags back
        if ($has_tags) {
            $text = strtr($text, $tags_collection);
            $text = force_balance_tags($text);
        }
    }

    // add <p> tags. Simple analog of wpautop()
    if ($rg->autop) {
        $text = preg_replace(
            ["/\r/", "/\n{2,}/", "/\n/"],
            ['', '</p><p>', '<br />'],
            "<p>$text</p>"
        );
    }

    $text = apply_filters('detipro_get_excerpt', $text, $rg);

    if (isset($text_append)) {
        $text .= $text_append;
    }

    return $text;
}

function crypto_breadcrumbs($extra_classes = '')
{
    if (is_front_page()) return;

    global $post;
    $position = 1;
    $breadcrumbs_classes = "breadcrumbs" . ($extra_classes ? " " . $extra_classes : $extra_classes);

    echo "<nav class='$breadcrumbs_classes' itemscope itemtype='https://schema.org/BreadcrumbList'>";
    echo '<ol class="breadcrumbs__list">';

    function render_breadcrumb_item($name, $url = '', $position, $is_last = false)
    {
        if ($name === 'Главная') $name = 'Get Crypto';

        ob_start(); ?>

        <li class="breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <meta itemprop="position" content="<?= $position; ?>" />
            <meta itemprop="name" content="<?= esc_attr($name); ?>" />
            <?php if ($url && !$is_last) { ?>
                <a class="breadcrumbs__link" itemprop="item" href="<?= esc_attr($url); ?>">
                    <?= esc_html($name); ?>
                </a>
            <?php } else { ?>
                <span class="breadcrumbs__current"><?= esc_html($name); ?></span>
            <?php } ?>
        </li>

        <?php echo ob_get_clean();
    }

    render_breadcrumb_item(__('Главная', 'get-crypto'), home_url('/'), $position++);

    if (is_single()) {
        $categories = get_the_category();

        render_breadcrumb_item(get_the_title(192), get_permalink(192), $position++);

        if ($categories) {
            render_breadcrumb_item($categories[0]->name, get_category_link($categories[0]->term_id), $position++);
        }

        render_breadcrumb_item(get_the_title(), '', $position, true);
    } elseif (is_page()) {
        $parent_pages = [];
        $parent_id = $post->post_parent;
        while ($parent_id) {
            $parent = get_post($parent_id);
            array_unshift($parent_pages, $parent);
            $parent_id = $parent->post_parent;
        }
        foreach ($parent_pages as $parent) {
            render_breadcrumb_item(get_the_title($parent), get_permalink($parent), $position++);
        }
        render_breadcrumb_item(get_the_title(), '', $position, true);
    } elseif (is_category()) {
        $category = get_queried_object();
        render_breadcrumb_item(get_the_title(192), get_permalink(192), $position++);
        render_breadcrumb_item($category->name, '', $position, true);
    } elseif (is_archive()) {
        render_breadcrumb_item(post_type_archive_title('', false), '', $position, true);
    } elseif (is_search()) {
        render_breadcrumb_item(__('Результаты поиска: ', 'get-crypto') . get_search_query(), '', $position, true);
    }

    echo '</ol>';
    echo '</nav>';
}

function crypto_pagination($query = null, $base = null)
{

    global $wp_query;

    if (!$query) $query = $wp_query;

    if ($query->max_num_pages <= 1) return;

    $big = 999999999;

    $current_page = max(1, get_query_var('paged'));
    $total_pages  = $query->max_num_pages;
    $base = $base ? "{$base}/page/%#%" : str_replace($big, '%#%', esc_url(get_pagenum_link($big)));

    $pages = paginate_links(array(
        'base'      => $base,
        'format'    => '?paged=%#%',
        'current'   => $current_page,
        'total'     => $total_pages,
        'type'      => 'array',
        'end_size'  => 0,
        'mid_size'  => 2,
        'prev_next' => false,
    ));

    if (is_array($pages)) {
        if ($current_page == 1) { ?>
            <div class="pagination__link pagination__link--arrow pagination__link--disabled">
                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M11.0303 5.28315C11.3232 5.57604 11.3232 6.05091 11.0303 6.34381L7.31063 10.0635H15.5C15.9142 10.0635 16.25 10.3993 16.25 10.8135C16.25 11.2277 15.9142 11.5635 15.5 11.5635H7.31063L11.0303 15.2831C11.3232 15.576 11.3232 16.0509 11.0303 16.3438C10.7374 16.6367 10.2625 16.6367 9.96964 16.3438L4.96964 11.3438C4.67675 11.0509 4.67675 10.576 4.96964 10.2831L9.96964 5.28315C10.2625 4.99025 10.7374 4.99025 11.0303 5.28315Z"
                        fill="currentColor" />
                </svg>
            </div>
        <?php } else { ?>
            <a href="<?= get_pagenum_link($current_page - 1); ?>" class="pagination__link pagination__link--arrow">
                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M11.0303 5.28315C11.3232 5.57604 11.3232 6.05091 11.0303 6.34381L7.31063 10.0635H15.5C15.9142 10.0635 16.25 10.3993 16.25 10.8135C16.25 11.2277 15.9142 11.5635 15.5 11.5635H7.31063L11.0303 15.2831C11.3232 15.576 11.3232 16.0509 11.0303 16.3438C10.7374 16.6367 10.2625 16.6367 9.96964 16.3438L4.96964 11.3438C4.67675 11.0509 4.67675 10.576 4.96964 10.2831L9.96964 5.28315C10.2625 4.99025 10.7374 4.99025 11.0303 5.28315Z"
                        fill="currentColor" />
                </svg>
            </a>
        <?php }

        echo '<ul class="pagination__list">';

        foreach ($pages as $page) {
            $page = str_replace('page-numbers', 'pagination__link', $page);

            echo "<li class='pagination__item'>$page</li>";
        }

        echo '</ul>';

        if ($current_page == $total_pages) { ?>
            <div class="pagination__link pagination__link--arrow pagination__link--disabled">
                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M9.96967 5.28315C10.2626 4.99025 10.7374 4.99025 11.0303 5.28315L16.0303 10.2831C16.3232 10.576 16.3232 11.0509 16.0303 11.3438L11.0303 16.3438C10.7374 16.6367 10.2626 16.6367 9.96967 16.3438C9.67678 16.0509 9.67678 15.576 9.96967 15.2831L13.6893 11.5635H5.5C5.08579 11.5635 4.75 11.2277 4.75 10.8135C4.75 10.3993 5.08579 10.0635 5.5 10.0635H13.6893L9.96967 6.34381C9.67678 6.05091 9.67678 5.57604 9.96967 5.28315Z"
                        fill="currentColor" />
                </svg>
            </div>
        <?php } else { ?>
            <a href="<?= get_pagenum_link($current_page + 1); ?>" class="pagination__link pagination__link--arrow">
                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M9.96967 5.28315C10.2626 4.99025 10.7374 4.99025 11.0303 5.28315L16.0303 10.2831C16.3232 10.576 16.3232 11.0509 16.0303 11.3438L11.0303 16.3438C10.7374 16.6367 10.2626 16.6367 9.96967 16.3438C9.67678 16.0509 9.67678 15.576 9.96967 15.2831L13.6893 11.5635H5.5C5.08579 11.5635 4.75 11.2277 4.75 10.8135C4.75 10.3993 5.08579 10.0635 5.5 10.0635H13.6893L9.96967 6.34381C9.67678 6.05091 9.67678 5.57604 9.96967 5.28315Z"
                        fill="currentColor" />
                </svg>
            </a>
<?php }
    }
}

function get_article_headings($content)
{
    $matches = [];
    preg_match_all('/<h([2])[^>]*class="wp-block-heading"[^>]*>(.*?)<\/h\1>/i', $content, $matches, PREG_SET_ORDER);

    $headings = [];

    $headings[] = [
        'slug'    => sanitize_title(get_the_title()),
        'level' => 1,
        'title' => get_the_title(),
    ];

    foreach ($matches as $match) {
        $headings[] = [
            'slug'    => sanitize_title(trim(strip_tags($match[2]))),
            'level' => (int) $match[1],
            'title' => trim(strip_tags($match[2]))
        ];
    }

    return $headings;
}
