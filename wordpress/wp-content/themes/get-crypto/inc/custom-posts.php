<?php


function crypto_register_custom_posts()
{
    register_faq_post_type();
}

function register_faq_post_type()
{
    $post_type = 'faq';
    $labels = [
        'name'               => 'FAQ',
        'singular_name'      => 'FAQ',
        'add_new'            => 'Добавить новый',
        'add_new_item'       => 'Добавить новый FAQ',
        'edit_item'          => 'Редактировать FAQ',
        'new_item'           => 'Новый FAQ',
        'view_item'          => 'Просмотреть FAQ',
        'search_items'       => 'Поиск FAQ',
        'not_found'          => 'FAQ не найдены',
        'menu_name'          => 'FAQ',
    ];
    $args = [
        'labels'             => $labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-format-chat',
        'supports'           => ['title', 'editor']
    ];

    register_post_type($post_type, $args);
}

add_action('init', 'crypto_register_custom_posts');
