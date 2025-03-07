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
            'slug'  => 'article-blocks',
            'title' => "Блоки статьи",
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
        register_articles_blocks();
    }
}

function register_homepage_blocks()
{
    $homepage_blocks = [
        [
            'name'              => 'hero-homepage',
            'title'             => "Главный экран (Главная)",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/homepage/hero.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Главный экран', 'Первый экран'],
        ],
        [
            'name'              => 'advantages',
            'title'             => "Преимущества",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/homepage/advantages.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Преимущества'],
        ],
        [
            'name'              => 'pay-comfortably',
            'title'             => "Платите так, как удобно вам",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/homepage/pay-comfortably.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Платите', 'Удобно'],
        ],
        [
            'name'              => 'we-work-for',
            'title'             => "Для кого мы работаем",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/homepage/we-work-for.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Работаем', 'Для кого'],
        ],
        [
            'name'              => 'checking-exchangers',
            'title'             => "Проверка обменников",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/homepage/checking-exchangers.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Проверка', 'Обменники'],
        ],
        [
            'name'              => 'cta',
            'title'             => "CTA",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/homepage/cta.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['cta'],
        ],
        [
            'name'              => 'faq',
            'title'             => "FAQ",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/homepage/faq.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['FAQ', 'faq'],
        ],
        [
            'name'              => 'register-button-block',
            'title'             => "Кнопка регистрации",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/homepage/register-button.php',
            'category'          => 'homepage-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Регистрация'],
        ],
    ];

    register_blocks(($homepage_blocks));
}

function register_articles_blocks()
{
    $article_blocks = [
        [
            'name'              => 'article-block',
            'title'             => "Блок статьи",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/post/article-block.php',
            'category'          => 'article-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Блок'],
            'supports'        => [
                'jsx'             => true,
            ],
        ],
        [
            'name'              => 'article-button',
            'title'             => "Кнопка",
            'render_template'   => CRYPTO_THEME_DIR . '/acf-blocks/post/button.php',
            'category'          => 'article-blocks',
            'icon'              => 'block-default',
            'keywords'          => ['Кнопка'],
        ],
    ];

    register_blocks($article_blocks);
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
    $is_homepage = isset($editor_context->post) && $editor_context->post->ID == get_option('page_on_front');
    $is_article = isset($editor_context->post) && $editor_context->post->post_type == 'post';

    if ($is_homepage) {
        $homepage_blocks = ['acf/hero-homepage', 'acf/advantages', 'acf/pay-comfortably', 'acf/we-work-for', 'acf/checking-exchangers', 'acf/cta', 'acf/faq', 'acf/register-button-block'];

        return $homepage_blocks;
    }

    if ($is_article) {
        $article_blocks = ['core/paragraph', 'core/heading', 'core/image', 'core/list', 'core/list-item', 'acf/article-block', 'acf/article-button'];

        return $article_blocks;
    }

    return $allowed_blocks;
}, 10, 2);
