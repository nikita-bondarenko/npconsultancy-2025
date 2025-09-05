<?php


function np_register_custom_posts()
{
    register_service_post_type();
}

function register_service_post_type()
{
    $post_type = 'service';
    $labels = [
        'name'               => 'Услуги',
        'singular_name'      => 'Услуга',
        'add_new'            => 'Добавить новую услугу',
        'add_new_item'       => 'Добавить новую услугу',
        'edit_item'          => 'Редактировать услугу',
        'new_item'           => 'Новая услуга',
        'view_item'          => 'Просмотреть услугу',
        'search_items'       => 'Поиск услуги',
        'not_found'          => 'Услуга не найдены',
        'menu_name'          => 'Услуги',
    ];
    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,         // для редактора/Polylang
        'has_archive'        => 'services',    // архив (или true)
        'rewrite'            => ['slug' => 'service','with_front' => false],
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-format-chat',
        'supports'           => ['title','editor','thumbnail','excerpt','custom-fields','revisions']
    ];

    register_post_type($post_type, $args);
}

add_action('init', 'np_register_custom_posts');
