<?php

define('CRYPTO_VERSION', '1.0.0');
define('CRYPTO_THEME_DIR', get_template_directory());
define('CRYPTO_THEME_URI', get_template_directory_uri());
define('CRYPTO_THEME_INC', get_template_directory() . '/inc/');

require_once CRYPTO_THEME_INC . 'acf-custom-blocks.php';
require_once CRYPTO_THEME_INC . 'custom-taxonomies.php';
require_once CRYPTO_THEME_INC . 'custom-taxonomies.php';
require_once CRYPTO_THEME_INC . 'custom-taxonomies.php';
require_once CRYPTO_THEME_INC . 'custom-posts.php';
require_once CRYPTO_THEME_INC . 'Crypto_Header_Walker.php';
require_once CRYPTO_THEME_INC . 'Crypto_Footer_Walker.php';
require_once CRYPTO_THEME_INC . 'features.php';
require_once CRYPTO_THEME_INC . 'ajax.php';

function crypto_enqueue_scripts()
{
    $dependencies = ['lozad'];

    wp_deregister_script('jquery');
    wp_enqueue_script('lozad', CRYPTO_THEME_URI . '/assets/js/lozad.min.js', [], false, ['in_footer' => true, 'strategy' => 'defer']);
    wp_enqueue_script('crypto-script', CRYPTO_THEME_URI . '/assets/js/script.js', $dependencies, CRYPTO_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
    wp_add_inline_script('crypto-script', "const GET_CRYPTO_THEME = " . json_encode([
        'ID'              => get_the_ID(),
        'ajaxUrl'         => admin_url('admin-ajax.php'),
        'restUrl'         => get_rest_url(null, '/wp/v2/'),
        'nonce'           => wp_create_nonce('crypto-nonce'),
        'currentPage' => max(1, get_query_var('paged')),
        'bestArticleId'   => get_best_article() ? get_best_article()->ID : null,
        'currentCategory' => is_category() ? get_queried_object_id() : null
    ]), 'before');
}

add_action('wp_enqueue_scripts', "crypto_enqueue_scripts");

function crypto_enqueue_styles()
{
    wp_enqueue_style('crypto-main', CRYPTO_THEME_URI . '/assets/css/main.min.css', [], CRYPTO_VERSION);
    wp_enqueue_style('crypto-style', get_stylesheet_uri(), [], CRYPTO_VERSION);
}

add_action('wp_enqueue_scripts', "crypto_enqueue_styles");

function crypto_block_editor_styles()
{
    wp_enqueue_style('crypto-gutenberg', get_template_directory_uri() . '/assets/css/gutenberg-editor.min.css', []);
}

add_action('enqueue_block_editor_assets', 'crypto_block_editor_styles', 100);

function crypto_block_editor_scripts()
{
    $dependencies = ['lozad'];

    wp_enqueue_script('lozad', CRYPTO_THEME_URI . '/assets/js/lozad.min.js', [], false, ['in_footer' => true, 'strategy' => 'defer']);
    wp_enqueue_script('crypto-gutenberg-editor', CRYPTO_THEME_URI . '/assets/js/gutenberg-editor.js', $dependencies, CRYPTO_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
}

add_action('enqueue_block_editor_assets', 'crypto_block_editor_scripts');

function crypto_setup()
{
    register_nav_menus([
        'header_menu' => "Меню в шапке",
        'footer_menu' => "Меню в подвале",
        'terms_menu' => "Документы в подвале"
    ]);
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', "crypto_setup");

// Save sort ans search for categories

function crypto_filter_term_link($url, $term, $taxonomy)
{
    $sort = isset($_GET['sort']) && $_GET['sort'] !== 'new' ? $_GET['sort'] : '';
    $search = isset($_GET['search'])  ? $_GET['search'] : '';

    if ($sort || $sort) {
        if ($sort) {
            $url = add_query_arg('sort', $sort, $url);
        };

        if ($search) {
            $url = add_query_arg('search', $search, $url);
        };

        return $url;
    } else {
        return $url;
    }
}

add_filter('term_link', 'crypto_filter_term_link', 10, 3);

// Add &nbsp to editor

function crypto_mce_set($init_array)
{
    $init_array['entity_encoding'] = 'named';
    $init_array['entities'] = '160,nbsp';
    return $init_array;
}

add_filter('tiny_mce_before_init', 'crypto_mce_set');

// Adding ID for headlines in articles content

function add_ids_to_headings($content)
{
    if (!is_single() || get_post_type() !== 'post') {
        return $content;
    }

    return preg_replace_callback(
        '/<h([2])([^>]*)class="wp-block-heading"([^>]*)>(.*?)<\/h\1>/i',
        function ($matches) {
            [$full, $level, $attrs_before, $attrs_after, $title] = $matches;

            $id = sanitize_title(strip_tags($title));

            return sprintf(
                '<h%s %s class="wp-block-heading" id="%s" %s>%s</h%s>',
                $level,
                trim($attrs_before),
                $id,
                trim($attrs_after),
                $title,
                $level
            );
        },
        $content
    );
}

add_filter('the_content', 'add_ids_to_headings');
