<?php



define('NP_VERSION', time());
define('NP_THEME_DIR', get_template_directory());
define('NP_THEME_URI', get_template_directory_uri());
define('NP_THEME_INC', get_template_directory() . '/inc/');

require_once NP_THEME_INC . 'acf-custom-blocks.php';
require_once NP_THEME_INC . 'custom-taxonomies.php';
require_once NP_THEME_INC . 'custom-posts.php';
require_once NP_THEME_INC . 'features.php';
require_once NP_THEME_INC . 'ajax.php';
require_once NP_THEME_INC . 'utm-tracker.php';
require_once NP_THEME_INC . 'options.php';

function NP_enqueue_scripts()
{
    $dependencies = ['gsap', 'swiper', 'scroll-trigger', 'lozad'];

    wp_deregister_script('jquery');
    wp_enqueue_script('lozad', NP_THEME_URI . '/assets/js/lozad.min.js', [], false, true);
    wp_enqueue_script('swiper', NP_THEME_URI . '/assets/js/swiper-bundle.min.js', [], false, true);
    wp_enqueue_script('scroll-trigger', NP_THEME_URI . '/assets/js/scroll-trigger.min.js', [], false, true);
    wp_enqueue_script('gsap', NP_THEME_URI . '/assets/js/gsap.min.js', [], false, true);
    wp_enqueue_script('np-script', NP_THEME_URI . '/assets/js/script.js', $dependencies, NP_VERSION, true);
    wp_add_inline_script('np-script', "const GET_NP_THEME = " . json_encode([
        'ID' => get_the_ID(),
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'restUrl' => get_rest_url(null, '/wp/v2/'),
        'nonce' => wp_create_nonce('np-nonce'),
        'currentPage' => max(1, get_query_var('paged')),
        'bestArticleId' => get_best_article() ? get_best_article()->ID : null,
        'currentCategory' => is_category() ? get_queried_object_id() : null
    ]), 'before');
    
    // Добавляем nonce для Telegram формы
    wp_add_inline_script('np-script', "window.telegramFormNonce = '" . wp_create_nonce('telegram_form_nonce') . "';", 'before');
}

add_action('wp_enqueue_scripts', "NP_enqueue_scripts");

function NP_enqueue_styles()
{
    $dependencies = ['swiper'];

    wp_enqueue_style('swiper', NP_THEME_URI . '/assets/css/swiper-bundle.min.css', []);
    wp_enqueue_style('np-main', NP_THEME_URI . '/assets/css/main.css', $dependencies, NP_VERSION);
    wp_enqueue_style('np-style', NP_THEME_URI, [], NP_VERSION);
}

add_action('wp_enqueue_scripts', "NP_enqueue_styles");

function NP_block_editor_styles()
{
    // Подключаем основные стили темы в редактор
    wp_enqueue_style('np-main-editor', NP_THEME_URI . '/assets/css/main.css', [], NP_VERSION);
    wp_enqueue_style('np-gutenberg', NP_THEME_URI . '/assets/css/gutenberg-editor.css', ['np-main-editor'], NP_VERSION);
}

add_action('enqueue_block_editor_assets', 'NP_block_editor_styles', 100);

function NP_block_editor_scripts()
{

    wp_deregister_script('jquery');
    wp_enqueue_script('lozad', NP_THEME_URI . '/assets/js/lozad.min.js', [], false, true);
    wp_enqueue_script('swiper', NP_THEME_URI . '/assets/js/swiper-bundle.min.js', [], false, true);
    wp_enqueue_script('scroll-trigger', NP_THEME_URI . '/assets/js/scroll-trigger.min.js', [], false, true);
    wp_enqueue_script('gsap', NP_THEME_URI . '/assets/js/gsap.min.js', [], false, true);
    // В редакторе не подключаем фронтенд-скрипты и библиотеки, чтобы избежать конфликтов и зависаний превью
    wp_enqueue_script('np-gutenberg-editor', NP_THEME_URI . '/assets/js/gutenberg-editor.js', [], NP_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
}

add_action('enqueue_block_editor_assets', 'NP_block_editor_scripts');

function NP_setup()
{
    register_nav_menus([
        'header_menu' => "Меню в шапке",
        'footer_menu' => "Меню в подвале",
        'terms_menu' => "Документы в подвале"
    ]);
    add_theme_support('title-tag');

    // Поддержка стилей редактора
    add_theme_support('editor-styles');
    add_editor_style('assets/css/main.css');
    add_editor_style('assets/css/gutenberg-editor.css');
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', "NP_setup");

// ПОЛНОЕ ОТКЛЮЧЕНИЕ СОЗДАНИЯ НАРЕЗОК ИЗОБРАЖЕНИЙ

// 1. Отключаем все промежуточные размеры изображений


// Save sort ans search for categories

function NP_filter_term_link($url, $term, $taxonomy)
{
    $sort = isset($_GET['sort']) && $_GET['sort'] !== 'new' ? $_GET['sort'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    if ($sort || $sort) {
        if ($sort) {
            $url = add_query_arg('sort', $sort, $url);
        }
        ;

        if ($search) {
            $url = add_query_arg('search', $search, $url);
        }
        ;

        return $url;
    } else {
        return $url;
    }
}

add_filter('term_link', 'NP_filter_term_link', 10, 3);

// Add &nbsp to editor

function NP_mce_set($init_array)
{
    $init_array['entity_encoding'] = 'named';
    $init_array['entities'] = '160,nbsp';
    return $init_array;
}

add_filter('tiny_mce_before_init', 'NP_mce_set');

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

add_filter('pll_get_post_types', function($types, $is_settings) {
    $types['service'] = 'service';
    return $types;
  }, 10, 2);
