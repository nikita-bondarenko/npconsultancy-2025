# 🔌 API для разработчиков

Плагин Telegram Notifications предоставляет простой API для отправки уведомлений из кода.

## 📨 Основные функции

### telegram_send_notification()
Базовая функция для отправки уведомлений:

```php
// Простая отправка (в настроенные чаты)
telegram_send_notification('Привет из WordPress!');

// Отправка в конкретные чаты
telegram_send_notification('Сообщение', ['123456789', '-987654321']);

// С дополнительными опциями
telegram_send_notification('Текст', null, [
    'parse_mode' => 'HTML',
    'disable_notification' => true
]);
```

### telegram_send_custom_notification()
Отправка структурированного уведомления:

```php
telegram_send_custom_notification('Новая заявка', [
    'name' => 'Иван Петров',
    'email' => 'ivan@example.com',
    'phone' => '+7 900 123-45-67'
], [
    'emoji' => '📝',
    'url' => 'https://site.com/admin/orders'
]);
```

## 🛒 WooCommerce интеграция

```php
// Автоматическое уведомление о новом заказе
add_action('woocommerce_new_order', function($order_id) {
    telegram_send_woocommerce_order($order_id);
});

// Уведомление об изменении статуса заказа
add_action('woocommerce_order_status_changed', function($order_id, $old_status, $new_status) {
    if ($new_status === 'completed') {
        $order = wc_get_order($order_id);
        telegram_send_custom_notification('Заказ выполнен', [
            'order_number' => $order->get_order_number(),
            'customer' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
            'total' => $order->get_formatted_order_total()
        ], ['emoji' => '✅']);
    }
});
```

## 👤 Пользователи и комментарии

```php
// Уведомление о новом пользователе
add_action('user_register', function($user_id) {
    telegram_send_user_registration($user_id);
});

// Уведомление о новом комментарии
add_action('comment_post', function($comment_id) {
    telegram_send_comment_notification($comment_id);
});
```

## 📊 Статистика и проверки

```php
// Получить статистику за 30 дней
$stats = telegram_get_stats(30);
echo "Отправлено: {$stats['total']}, Успешно: {$stats['success']}";

// Проверить настройки
$check = telegram_check_settings();
if ($check['configured']) {
    echo "Telegram настроен корректно";
} else {
    echo "Ошибки: " . implode(', ', $check['errors']);
}
```

## 🎨 Кастомные уведомления

### Уведомление о продаже товара
```php
function notify_product_sale($product_id, $quantity = 1) {
    $product = wc_get_product($product_id);
    
    telegram_send_custom_notification('Продажа товара', [
        'product' => $product->get_name(),
        'price' => $product->get_price_html(),
        'quantity' => $quantity,
        'stock' => $product->get_stock_quantity()
    ], [
        'emoji' => '💰',
        'url' => $product->get_permalink()
    ]);
}
```

### Уведомление о низком остатке
```php
function check_low_stock() {
    $low_stock_products = wc_get_products([
        'status' => 'publish',
        'manage_stock' => true,
        'stock_status' => 'instock'
    ]);
    
    foreach ($low_stock_products as $product) {
        if ($product->get_stock_quantity() <= 5) {
            telegram_send_custom_notification('Низкий остаток', [
                'product' => $product->get_name(),
                'stock' => $product->get_stock_quantity(),
                'sku' => $product->get_sku()
            ], [
                'emoji' => '⚠️',
                'url' => admin_url('post.php?post=' . $product->get_id() . '&action=edit')
            ]);
        }
    }
}

// Запуск проверки каждый день
add_action('init', function() {
    if (!wp_next_scheduled('check_low_stock_daily')) {
        wp_schedule_event(time(), 'daily', 'check_low_stock_daily');
    }
});
add_action('check_low_stock_daily', 'check_low_stock');
```

### Уведомление о новых контактах Contact Form 7
```php
add_action('wpcf7_mail_sent', function($contact_form) {
    $submission = WPCF7_Submission::get_instance();
    $posted_data = $submission->get_posted_data();
    
    telegram_send_custom_notification('Новая заявка CF7', [
        'form' => $contact_form->title(),
        'name' => $posted_data['your-name'] ?? 'Не указано',
        'email' => $posted_data['your-email'] ?? 'Не указано',
        'message' => wp_trim_words($posted_data['your-message'] ?? '', 20)
    ], [
        'emoji' => '📧'
    ]);
});
```

### Уведомление об ошибках 404
```php
add_action('wp', function() {
    if (is_404()) {
        $url = $_SERVER['REQUEST_URI'];
        $referer = $_SERVER['HTTP_REFERER'] ?? 'Прямой переход';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Неизвестно';
        
        telegram_send_custom_notification('Ошибка 404', [
            'url' => $url,
            'referer' => $referer,
            'user_agent' => wp_trim_words($user_agent, 10),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Неизвестно'
        ], [
            'emoji' => '❌'
        ]);
    }
});
```

## 🔄 Хуки плагина

Плагин предоставляет свои хуки для расширения:

```php
// Перед отправкой сообщения
add_filter('telegram_notifications_before_send', function($message, $chat_id) {
    // Модификация сообщения
    return $message . "\n\n— Автоматическое уведомление";
}, 10, 2);

// После отправки сообщения
add_action('telegram_notifications_after_send', function($result, $chat_id, $message) {
    if ($result['success']) {
        error_log("Telegram message sent to {$chat_id}");
    } else {
        error_log("Failed to send Telegram message: " . $result['error']);
    }
}, 10, 3);
```

## 🎛️ Расширенные настройки

```php
// Добавление собственных настроек
add_filter('telegram_notifications_settings_fields', function($fields) {
    $fields['custom_notifications'] = [
        'title' => 'Дополнительные уведомления',
        'type' => 'checkbox',
        'description' => 'Включить уведомления о кастомных событиях'
    ];
    return $fields;
});
```

## 📱 Форматирование сообщений

Telegram поддерживает HTML разметку:

```php
$message = "<b>Жирный текст</b>\n";
$message .= "<i>Курсив</i>\n";
$message .= "<code>Код</code>\n";
$message .= "<a href='https://example.com'>Ссылка</a>\n";
$message .= "<pre>Блок кода</pre>";

telegram_send_notification($message);
```

## 🔒 Безопасность

- Всегда очищайте пользовательский ввод
- Используйте `esc_html()` для HTML содержимого
- Проверяйте права доступа перед отправкой

```php
function safe_telegram_notification($user_input) {
    if (!current_user_can('manage_options')) {
        return false;
    }
    
    $clean_input = sanitize_text_field($user_input);
    telegram_send_notification(esc_html($clean_input));
}
```

---

💡 **Совет**: Тестируйте уведомления в отдельном чате перед внедрением в продакшн!
