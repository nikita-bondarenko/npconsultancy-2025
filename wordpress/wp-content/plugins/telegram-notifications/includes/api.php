<?php
/**
 * API функции для Telegram Notifications
 * Позволяет другим плагинам и темам отправлять уведомления
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Отправить уведомление в Telegram
 * 
 * @param string $message Текст сообщения
 * @param array $chat_ids Массив Chat ID (опционально, если не указан - берется из настроек)
 * @param array $options Дополнительные опции
 * @return array Результат отправки
 */
function telegram_send_notification($message, $chat_ids = null, $options = [])
{
    $telegram = TelegramNotifications::getInstance();
    
    if ($chat_ids === null) {
        $settings = get_option('telegram_notifications_settings', []);
        $chat_ids_string = isset($settings['chat_ids']) ? $settings['chat_ids'] : '';
        $chat_ids = array_filter(array_map('trim', explode("\n", $chat_ids_string)));
    }
    
    if (empty($chat_ids)) {
        return ['success' => false, 'error' => 'No chat IDs provided'];
    }
    
    $results = [];
    foreach ($chat_ids as $chat_id) {
        $result = $telegram->sendTelegramMessage($chat_id, $message);
        $results[$chat_id] = $result;
    }
    
    return $results;
}

/**
 * Отправить уведомление о новом заказе WooCommerce
 * 
 * @param int $order_id ID заказа
 */
function telegram_send_woocommerce_order($order_id)
{
    if (!function_exists('wc_get_order')) {
        return false;
    }
    
    $order = wc_get_order($order_id);
    if (!$order) {
        return false;
    }
    
    $message = "🛒 <b>Новый заказ WooCommerce</b>\n\n";
    $message .= "📋 <b>Номер заказа:</b> #{$order->get_order_number()}\n";
    $message .= "💰 <b>Сумма:</b> " . $order->get_formatted_order_total() . "\n";
    $message .= "👤 <b>Покупатель:</b> " . $order->get_billing_first_name() . " " . $order->get_billing_last_name() . "\n";
    $message .= "📧 <b>Email:</b> " . $order->get_billing_email() . "\n";
    $message .= "📱 <b>Телефон:</b> " . $order->get_billing_phone() . "\n\n";
    
    $message .= "<b>Товары:</b>\n";
    foreach ($order->get_items() as $item) {
        $product_name = $item->get_name();
        $quantity = $item->get_quantity();
        $message .= "• {$product_name} x{$quantity}\n";
    }
    
    $message .= "\n⏰ <b>Время:</b> " . current_time('d.m.Y H:i:s');
    $message .= "\n🔗 <b>Ссылка:</b> " . $order->get_edit_order_url();
    
    return telegram_send_notification($message);
}

/**
 * Отправить уведомление о новом комментарии
 * 
 * @param int $comment_id ID комментария
 */
function telegram_send_comment_notification($comment_id)
{
    $comment = get_comment($comment_id);
    if (!$comment) {
        return false;
    }
    
    $post = get_post($comment->comment_post_ID);
    if (!$post) {
        return false;
    }
    
    $message = "💬 <b>Новый комментарий</b>\n\n";
    $message .= "📝 <b>Запись:</b> " . $post->post_title . "\n";
    $message .= "👤 <b>Автор:</b> " . $comment->comment_author . "\n";
    $message .= "📧 <b>Email:</b> " . $comment->comment_author_email . "\n";
    $message .= "🌐 <b>Сайт:</b> " . $comment->comment_author_url . "\n\n";
    $message .= "<b>Комментарий:</b>\n" . wp_trim_words($comment->comment_content, 50) . "\n\n";
    $message .= "⏰ <b>Время:</b> " . current_time('d.m.Y H:i:s');
    $message .= "\n🔗 <b>Ссылка:</b> " . get_comment_link($comment);
    
    return telegram_send_notification($message);
}

/**
 * Отправить уведомление о новом пользователе
 * 
 * @param int $user_id ID пользователя
 */
function telegram_send_user_registration($user_id)
{
    $user = get_user_by('id', $user_id);
    if (!$user) {
        return false;
    }
    
    $message = "👤 <b>Новая регистрация</b>\n\n";
    $message .= "📛 <b>Логин:</b> " . $user->user_login . "\n";
    $message .= "📧 <b>Email:</b> " . $user->user_email . "\n";
    $message .= "🏷️ <b>Имя:</b> " . $user->display_name . "\n";
    $message .= "🔐 <b>Роль:</b> " . implode(', ', $user->roles) . "\n\n";
    $message .= "⏰ <b>Время:</b> " . current_time('d.m.Y H:i:s');
    $message .= "\n🔗 <b>Профиль:</b> " . get_edit_user_link($user_id);
    
    return telegram_send_notification($message);
}

/**
 * Отправить пользовательское уведомление
 * 
 * @param string $title Заголовок
 * @param array $data Данные для отображения
 * @param array $options Дополнительные опции
 */
function telegram_send_custom_notification($title, $data = [], $options = [])
{
    $emoji = isset($options['emoji']) ? $options['emoji'] : '📢';
    $message = "{$emoji} <b>{$title}</b>\n\n";
    
    foreach ($data as $key => $value) {
        if (!empty($value)) {
            $formatted_key = ucfirst(str_replace(['_', '-'], ' ', $key));
            $message .= "• <b>{$formatted_key}:</b> {$value}\n";
        }
    }
    
    if (isset($options['url'])) {
        $message .= "\n🔗 <b>Ссылка на страницу:</b> " . $options['url'];
    }
    
    if (!isset($options['no_time']) || !$options['no_time']) {
        $message .= "\n⏰ <b>Время:</b> " . current_time('d.m.Y H:i:s');
    }
    
    $chat_ids = isset($options['chat_ids']) ? $options['chat_ids'] : null;
    
    return telegram_send_notification($message, $chat_ids);
}

/**
 * Получить статистику уведомлений
 * 
 * @param int $days Количество дней для анализа
 * @return array Статистика
 */
function telegram_get_stats($days = 30)
{
    return TelegramNotificationsHelpers::getNotificationStats($days);
}

/**
 * Проверить настройки Telegram
 * 
 * @return array Результат проверки
 */
function telegram_check_settings()
{
    $settings = get_option('telegram_notifications_settings', []);
    $bot_token = isset($settings['bot_token']) ? $settings['bot_token'] : '';
    $chat_ids = isset($settings['chat_ids']) ? $settings['chat_ids'] : '';
    
    $result = [
        'configured' => false,
        'bot_valid' => false,
        'chats_accessible' => 0,
        'errors' => []
    ];
    
    if (empty($bot_token)) {
        $result['errors'][] = 'Bot token not configured';
        return $result;
    }
    
    if (empty($chat_ids)) {
        $result['errors'][] = 'Chat IDs not configured';
        return $result;
    }
    
    // Проверка бота
    $bot_info = TelegramNotificationsHelpers::getBotInfo($bot_token);
    if ($bot_info['success']) {
        $result['bot_valid'] = true;
        $result['bot_info'] = $bot_info['data'];
    } else {
        $result['errors'][] = 'Invalid bot token: ' . $bot_info['error'];
        return $result;
    }
    
    // Проверка доступности чатов
    $chat_ids_array = array_filter(array_map('trim', explode("\n", $chat_ids)));
    foreach ($chat_ids_array as $chat_id) {
        $chat_check = TelegramNotificationsHelpers::checkChatAccess($bot_token, $chat_id);
        if ($chat_check['success']) {
            $result['chats_accessible']++;
        } else {
            $result['errors'][] = "Chat {$chat_id}: " . $chat_check['error'];
        }
    }
    
    $result['configured'] = $result['bot_valid'] && $result['chats_accessible'] > 0;
    
    return $result;
}

// Автоматические хуки для популярных событий (можно включить в настройках)
add_action('init', function() {
    $settings = get_option('telegram_notifications_settings', []);
    
    // WooCommerce заказы
    if (isset($settings['woocommerce_orders']) && $settings['woocommerce_orders']) {
        add_action('woocommerce_new_order', 'telegram_send_woocommerce_order');
    }
    
    // Новые комментарии
    if (isset($settings['new_comments']) && $settings['new_comments']) {
        add_action('comment_post', 'telegram_send_comment_notification');
    }
    
    // Регистрация пользователей
    if (isset($settings['user_registration']) && $settings['user_registration']) {
        add_action('user_register', 'telegram_send_user_registration');
    }
});
