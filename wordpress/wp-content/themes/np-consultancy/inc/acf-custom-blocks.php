<?php

// Register custom categories

function crypto_add_custom_blocks_categories($categories, $post)
{
    $custom_categories = [
        [
            'slug'  => 'homepage-blocks',
            'title' => "Блоки главной страницы",
            'icon'  => 'admin-customizer',
        ],
        [
            'slug'  => 'service-blocks',
            'title' => "Блоки страницы услуги",
            'icon'  => 'admin-customizer',
        ],
           [
            'slug'  => 'layout',
            'title' => "Общие секции",
            'icon'  => 'admin-customizer',
        ],
    ];

    return array_merge(
        $categories,
        $custom_categories
    );
}

add_filter('block_categories_all', 'crypto_add_custom_blocks_categories', 10, 2);

// Register custom blocks

function crypto_register_acf_custom_blocks()
{
    if (function_exists('acf_register_block_type')) {
        register_homepage_blocks();
        if (function_exists('register_services_blocks')) {
            register_services_blocks();
        }
        register_layout_blocks();
    }
}

function register_layout_blocks() 
{
$layout_blocks = [
            [
            'name'              => 'header',
            'title'             => "Шапка",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/layout/header.php',
            'category'          => 'layout',
            'icon'              => 'block-default',
            'keywords'          => ['Шапка'],
        ],
            [
            'name'              => 'footer',
            'title'             => "Подвал",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/layout/footer.php',
            'category'          => 'layout',
            'icon'              => 'block-default',
            'keywords'          => ['Подвал'],
        ],
    ];

    register_blocks(($layout_blocks));
}



function register_homepage_blocks()
{
    $homepage_blocks = [

            [
            'name'              => 'hero',
            'title'             => "Первый блок",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/hero.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ["Первый блок"],
            ],
            [
            'name'              => 'services',
            'title'             => "Услуги",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/services.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Услуги'],
        ],
            [
            'name'              => 'about',
            'title'             => "О нас",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/about.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['О нас'],
        ],
            [
            'name'              => 'auditory',
            'title'             => "Для кого",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/auditory.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Для кого'],
        ],
            [
            'name'              => 'team',
            'title'             => "Команда",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/team.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Команда'],
        ],
            [
            'name'              => 'advantages',
            'title'             => "Преимущества",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/advantages.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Преимущества'],
        ],
            [
            'name'              => 'why-uae',
            'title'             => "Почему ЮАЭ",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/why-uae.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Почему ЮАЭ'],
        ],
            [
            'name'              => 'offer',
            'title'             => "Переход к форме 1",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/offer.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Переход к форме 1'],
        ],
            [
            'name'              => 'faq',
            'title'             => "Вопросы",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/faq.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Вопросы'],
        ],
            [
            'name'              => 'feedbacks',
            'title'             => "Отзывы",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/feedbacks.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Отзывы'],
        ],
          [
            'name'              => 'consult',
            'title'             => "Переход к форме 2",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/homepage/consult.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Переход к форме 2'],
        ],
      
    ];

    register_blocks(($homepage_blocks));
}

function register_services_blocks()
{
    $service_blocks = [
        [
            'name'              => 'hero',
            'title'             => "Первый блок",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/service/hero.php',
            'category'          => 'service-blocks',
            'icon'              => 'block-default',
            'keywords'          => ["Первый блок"],
            ],

         [
            'name'              => 'advantages',
            'title'             => "Преимущества",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/service/advantages.php',
            'category'          => 'service-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Преимущества'],
        ],
         [
            'name'              => 'components',
            'title'             => "Что входит",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/service/components.php',
            'category'          => 'service-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Что входит'],
        ],
          [
            'name'              => 'steps',
            'title'             => "Этапы",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/service/steps.php',
            'category'          => 'service-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Этапы'],
        ],
         [
            'name'              => 'cases',
            'title'             => "Кейсы",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/service/cases.php',
            'category'          => 'service-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Кейсы'],
        ],
         [
            'name'              => 'consult',
            'title'             => "Переход к форме",
            'render_template'   => NP_THEME_DIR . '/acf-blocks/service/consult.php',
            'category'          => 'service-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Переход к форме'],
        ],
    ];

    register_blocks($service_blocks);
}

function register_blocks($blocks)
{
    foreach ($blocks as $block) {
        acf_register_block_type($block);
    }
}

add_action('acf/init', 'crypto_register_acf_custom_blocks');

// Categorization blocks on templates and pages

add_filter('allowed_block_types_all', function ($allowed_blocks, $editor_context) {
    // Debug: allow all blocks when explicitly requested by admin
    if (isset($_GET['allow_all_blocks']) && current_user_can('manage_options')) {
        return true;
    }
    // Ignore incoming list and build a strict whitelist of our blocks only
    $allowed_types = [];

    // Our ACF blocks (layout + homepage + service)
    $acf_layout = ['acf/header', 'acf/footer'];
    $acf_homepage = [
        'acf/hero',
        'acf/services',
        'acf/about',
        'acf/auditory',
        'acf/team',
        'acf/advantages',
        'acf/why-uae',
        'acf/offer',
        'acf/faq',
        'acf/feedbacks',
        'acf/consult'
    ];
    $acf_service = [
        'acf/hero',
        'acf/advantages',
        'acf/components',
        'acf/steps',
        'acf/cases',
        'acf/consult'
    ];

    // Detect current post_type (object or array context)
    $post_obj = (is_object($editor_context) && isset($editor_context->post)) ? $editor_context->post : (is_array($editor_context) && isset($editor_context['post']) ? $editor_context['post'] : null);
    $post_type = (is_object($post_obj) && isset($post_obj->post_type)) ? $post_obj->post_type : null;

    // Always allow layout blocks
    $allowed_types = array_merge($allowed_types, $acf_layout);

    // Allow homepage blocks for pages; service blocks for service CPT; nothing extra elsewhere
    if ($post_type === 'page') {
        $allowed_types = array_merge($allowed_types, $acf_homepage);
    } elseif ($post_type === 'service') {
        $allowed_types = array_merge($allowed_types, $acf_service);
    }

    // Ensure uniqueness
    $allowed_types = array_values(array_unique($allowed_types));

    return $allowed_types;
}, 10, 2);

// Admin-only debug helper: list registered ACF blocks in an admin notice when ?show_acf_blocks=1
add_action('admin_notices', function () {
    if (!current_user_can('manage_options')) {
        return;
    }
    if (!isset($_GET['show_acf_blocks'])) {
        return;
    }
    if (!class_exists('WP_Block_Type_Registry')) {
        return;
    }
    $registry = WP_Block_Type_Registry::get_instance();
    $types = $registry->get_all_registered();
    $acf_blocks = [];
    foreach ($types as $name => $type) {
        if (strpos($name, 'acf/') === 0) {
            $acf_blocks[] = esc_html($name);
        }
    }
    $theme_dir = esc_html(get_template_directory());
    echo '<div class="notice notice-info"><p><strong>ACF blocks registered:</strong> ' . ($acf_blocks ? implode(', ', $acf_blocks) : 'none') . '<br><small>Theme dir: ' . $theme_dir . '</small></p></div>';
});
