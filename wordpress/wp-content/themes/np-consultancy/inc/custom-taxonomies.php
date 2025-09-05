<?php


function crypto_register_custom_taxonomies()
{
    register_faq_category_taxonomy();
}

function register_faq_category_taxonomy()
{
    $taxonomy_name = 'faq-category';
    $taxonomy_posts = ['faq'];
    $labels = [
        'name'              => 'Категории',
        'singular_name'     => 'Категория',
        'search_items'      => 'Поиск категорий',
        'all_items'         => 'Все категории',
        'parent_item'       => 'Родительская категория',
        'parent_item_colon' => 'Родительская категория:',
        'edit_item'         => 'Редактировать категорию',
        'update_item'       => 'Обновить категорию',
        'add_new_item'      => 'Добавить новую категорию',
        'new_item_name'     => 'Новая категория',
        'not_found'         => 'Категории не найдены',
        'menu_name'         => 'Категории',
    ];
    $args = [
        'labels'            => $labels,
        'public'            => false,
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
    ];

    register_taxonomy($taxonomy_name, $taxonomy_posts, $args);
}

add_action('init', 'crypto_register_custom_taxonomies');
