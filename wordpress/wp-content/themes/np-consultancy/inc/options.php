<?php

// Register ACF Options page and fields when ACF is initialized
add_action('acf/init', function () {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page([
            'page_title' => 'Модальные окна',
            'menu_title' => 'Модальные окна',
            'menu_slug' => 'np-global-settings',
            'capability' => 'manage_options',
            'redirect' => false,
            'position' => 59,
            'icon_url' => 'dashicons-admin-generic',
            'update_button' => __('Сохранить настройки', 'np'),
            'updated_message' => __('Настройки сохранены', 'np'),
        ]);
    }

    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_np_modals_options',
        'title' => 'Модальные окна',
        'fields' => [
            [
                'key' => 'field_np_modals_tab_ru',
                'label' => 'RU — Предложение/Успех',
                'type' => 'tab',
                'placement' => 'top',
            ],
            [
                'key' => 'field_np_modal_offer_ru_group',
                'label' => 'Модалка: Предложение (RU)',
                'name' => 'modal_offer_ru',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    [
                        'key' => 'field_np_modal_offer_ru_title',
                        'label' => 'Заголовок',
                        'name' => 'title',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_np_modal_offer_ru_text',
                        'label' => 'Текст',
                        'name' => 'text',
                        'type' => 'wysiwyg',
                        'tabs' => 'visual',
                        'toolbar' => 'basic',
                        'media_upload' => 0,
                    ],
                    [
                        'key' => 'field_np_modal_offer_ru_btn_label',
                        'label' => 'Текст кнопки',
                        'name' => 'button_label',
                        'type' => 'text',
                    ],
                
                ],
            ],
            [
                'key' => 'field_np_modal_success_ru_group',
                'label' => 'Модалка: Успех (RU)',
                'name' => 'modal_success_ru',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    [
                        'key' => 'field_np_modal_success_ru_title',
                        'label' => 'Заголовок',
                        'name' => 'title',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_np_modal_success_ru_text',
                        'label' => 'Текст',
                        'name' => 'text',
                        'type' => 'wysiwyg',
                        'tabs' => 'visual',
                        'toolbar' => 'basic',
                        'media_upload' => 0,
                    ],
                    [
                        'key' => 'field_np_modal_success_ru_btn_label',
                        'label' => 'Текст кнопки',
                        'name' => 'button_label',
                        'type' => 'text',
                    ],
                ],
            ],
            [
                'key' => 'field_np_modals_tab_en',
                'label' => 'EN — Offer/Success',
                'type' => 'tab',
                'placement' => 'top',
            ],
            [
                'key' => 'field_np_modal_offer_en_group',
                'label' => 'Modal: Offer (EN)',
                'name' => 'modal_offer_en',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    [
                        'key' => 'field_np_modal_offer_en_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_np_modal_offer_en_text',
                        'label' => 'Text',
                        'name' => 'text',
                        'type' => 'wysiwyg',
                        'tabs' => 'visual',
                        'toolbar' => 'basic',
                        'media_upload' => 0,
                    ],
                    [
                        'key' => 'field_np_modal_offer_en_btn_label',
                        'label' => 'Button label',
                        'name' => 'button_label',
                        'type' => 'text',
                    ],
             
                ],
            ],
            [
                'key' => 'field_np_modal_success_en_group',
                'label' => 'Modal: Success (EN)',
                'name' => 'modal_success_en',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    [
                        'key' => 'field_np_modal_success_en_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_np_modal_success_en_text',
                        'label' => 'Text',
                        'name' => 'text',
                        'type' => 'wysiwyg',
                        'tabs' => 'visual',
                        'toolbar' => 'basic',
                        'media_upload' => 0,
                    ],
                    [
                        'key' => 'field_np_modal_success_en_btn_label',
                        'label' => 'Button label',
                        'name' => 'button_label',
                        'type' => 'text',
                    ],
                ],
            ],
            [
                'key' => 'field_np_modal_form_ru_tab',
                'label' => 'RU — Форма',
                'type' => 'tab',
                'placement' => 'top',
            ],
            [
                'key' => 'field_np_modal_form_ru_group',
                'label' => 'Модалка: Форма (RU)',
                'name' => 'modal_form_ru',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_np_modal_form_ru_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_name_label', 'label' => 'Метка — Имя', 'name' => 'name_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_name_ph', 'label' => 'Плейсхолдер — Имя', 'name' => 'name_placeholder', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_way_label', 'label' => 'Метка — Способ связи', 'name' => 'way_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_way_default', 'label' => 'Способ по умолчанию', 'name' => 'way_default', 'type' => 'select', 'choices' => ['phone' => 'phone', 'telegram' => 'telegram', 'email' => 'email'], 'ui' => 1, 'allow_null' => 0],
                    ['key' => 'field_np_modal_form_ru_way_phone', 'label' => 'Опция — Телефон', 'name' => 'way_phone_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_way_telegram', 'label' => 'Опция — Телеграм', 'name' => 'way_telegram_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_way_email', 'label' => 'Опция — Email', 'name' => 'way_email_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_phone_label', 'label' => 'Метка — Телефон', 'name' => 'phone_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_phone_ph', 'label' => 'Плейсхолдер — Телефон', 'name' => 'phone_placeholder', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_tg_label', 'label' => 'Метка — Telegram', 'name' => 'telegram_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_tg_ph', 'label' => 'Плейсхолдер — Telegram', 'name' => 'telegram_placeholder', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_email_label', 'label' => 'Метка — Email', 'name' => 'email_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_email_ph', 'label' => 'Плейсхолдер — Email', 'name' => 'email_placeholder', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_ru_checkbox_text', 'label' => 'Текст чекбокса', 'name' => 'checkbox_text', 'type' => 'text', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0],
                    ['key' => 'field_np_modal_form_ru_checkbox_file_text', 'label' => 'Название файла', 'name' => 'checkbox_file_text', 'type' => 'text', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0],
                    ['key' => 'field_np_modal_form_ru_checkbox_file_url', 'label' => 'Название файла', 'name' => 'checkbox_file_url', 'type' => 'file', 'return_format' => 'url', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0],


                ],
            ],
            [
                'key' => 'field_np_modal_form_en_tab',
                'label' => 'EN — Form',
                'type' => 'tab',
                'placement' => 'top',
            ],
            [
                'key' => 'field_np_modal_form_en_group',
                'label' => 'Modal: Form (EN)',
                'name' => 'modal_form_en',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_np_modal_form_en_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_name_label', 'label' => 'Label — Name', 'name' => 'name_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_name_ph', 'label' => 'Placeholder — Name', 'name' => 'name_placeholder', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_way_label', 'label' => 'Label — Contact method', 'name' => 'way_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_way_default', 'label' => 'Default contact method', 'name' => 'way_default', 'type' => 'select', 'choices' => ['phone' => 'phone', 'telegram' => 'telegram', 'email' => 'email'], 'ui' => 1, 'allow_null' => 0],
                    ['key' => 'field_np_modal_form_en_way_phone', 'label' => 'Option — Phone', 'name' => 'way_phone_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_way_telegram', 'label' => 'Option — Telegram', 'name' => 'way_telegram_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_way_email', 'label' => 'Option — Email', 'name' => 'way_email_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_phone_label', 'label' => 'Label — Phone', 'name' => 'phone_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_phone_ph', 'label' => 'Placeholder — Phone', 'name' => 'phone_placeholder', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_tg_label', 'label' => 'Label — Telegram', 'name' => 'telegram_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_tg_ph', 'label' => 'Placeholder — Telegram', 'name' => 'telegram_placeholder', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_email_label', 'label' => 'Label — Email', 'name' => 'email_label', 'type' => 'text'],
                    ['key' => 'field_np_modal_form_en_email_ph', 'label' => 'Placeholder — Email', 'name' => 'email_placeholder', 'type' => 'text'],
                     ['key' => 'field_np_modal_form_en_checkbox_text', 'label' => 'Checkbox — Text', 'name' => 'checkbox_text', 'type' => 'text', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0],
                    ['key' => 'field_np_modal_form_en_checkbox_file_text', 'label' => 'File name', 'name' => 'checkbox_file_text', 'type' => 'text', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0],
                    ['key' => 'field_np_modal_form_en_checkbox_file_url', 'label' => 'File URL', 'name' => 'checkbox_file_url', 'type' => 'file', 'return_format' => 'url', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'np-global-settings',
                ],
            ],
            [
                [
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'templates/settings.php',
                ],
            ],
        ],
        'position' => 'acf_after_title',
        'style' => 'default',
        'menu_order' => 0,
        'active' => true,
        'description' => 'Настройки контента модальных окон по языкам',
    ]);
});
