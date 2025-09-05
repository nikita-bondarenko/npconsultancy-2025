<?php
/**
 * Хелперы и дополнительные функции для Telegram Notifications
 */

if (!defined('ABSPATH')) {
    exit;
}

class TelegramNotificationsHelpers
{
    /**
     * Получить информацию о боте
     */
    public static function getBotInfo($bot_token)
    {
        $url = "https://api.telegram.org/bot{$bot_token}/getMe";
        
        $response = wp_remote_get($url, ['timeout' => 10]);
        
        if (is_wp_error($response)) {
            return ['success' => false, 'error' => $response->get_error_message()];
        }
        
        $body = wp_remote_retrieve_body($response);
        $result = json_decode($body, true);
        
        if (isset($result['ok']) && $result['ok']) {
            return ['success' => true, 'data' => $result['result']];
        }
        
        return ['success' => false, 'error' => $result['description'] ?? 'Unknown error'];
    }
    
    /**
     * Проверить доступность чата
     */
    public static function checkChatAccess($bot_token, $chat_id)
    {
        $url = "https://api.telegram.org/bot{$bot_token}/getChat";
        
        $response = wp_remote_post($url, [
            'body' => ['chat_id' => $chat_id],
            'timeout' => 10
        ]);
        
        if (is_wp_error($response)) {
            return ['success' => false, 'error' => $response->get_error_message()];
        }
        
        $body = wp_remote_retrieve_body($response);
        $result = json_decode($body, true);
        
        if (isset($result['ok']) && $result['ok']) {
            return ['success' => true, 'data' => $result['result']];
        }
        
        return ['success' => false, 'error' => $result['description'] ?? 'Unknown error'];
    }
    
    /**
     * Форматирование сообщения для разных типов форм
     */
    public static function formatFormMessage($form_data, $page_data = [])
    {
        $message = "📝 <b>Новая заявка с сайта</b>\n\n";
        
        // Информация о странице
        if (!empty($page_data['title'])) {
            $message .= "🌐 <b>Тайтл страницы:</b> " . esc_html($page_data['title']) . "\n";
        }
        
        if (!empty($page_data['url'])) {
            $message .= "🔗 <b>Ссылка на страницу:</b> " . esc_url($page_data['url']) . "\n";
        }
        
        $message .= "\n<b>Данные формы:</b>\n";
        
        // Приоритетные поля (будут показаны первыми)
        $priority_fields = ['name', 'first_name', 'last_name', 'email', 'phone', 'tel', 'message', 'subject'];
        
        $processed_fields = [];
        
        // Обработка приоритетных полей
        foreach ($priority_fields as $field) {
            foreach ($form_data as $key => $value) {
                if (stripos($key, $field) !== false && !in_array($key, $processed_fields)) {
                    $formatted_value = self::formatFieldValue($key, $value);
                    if (!empty($formatted_value)) {
                        $message .= "• <b>" . self::formatFieldName($key) . ":</b> {$formatted_value}\n";
                        $processed_fields[] = $key;
                    }
                }
            }
        }
        
        // Обработка остальных полей
        foreach ($form_data as $key => $value) {
            if (!in_array($key, $processed_fields) && !self::isSystemField($key)) {
                $formatted_value = self::formatFieldValue($key, $value);
                if (!empty($formatted_value)) {
                    $message .= "• <b>" . self::formatFieldName($key) . ":</b> {$formatted_value}\n";
                }
            }
        }
        
        $message .= "\n⏰ <b>Время:</b> " . current_time('d.m.Y H:i:s');
        
        return $message;
    }
    
    /**
     * Форматирование имени поля
     */
    public static function formatFieldName($field_name)
    {
        // Словарь переводов
        $translations = [
            'name' => 'Имя',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'email' => 'Email',
            'phone' => 'Телефон',
            'tel' => 'Телефон',
            'message' => 'Сообщение',
            'subject' => 'Тема',
            'company' => 'Компания',
            'website' => 'Сайт',
            'address' => 'Адрес',
            'city' => 'Город',
            'country' => 'Страна',
            'service' => 'Услуга',
            'budget' => 'Бюджет',
            'timeline' => 'Сроки',
            'description' => 'Описание',
            'preferred_contact' => 'Предпочтительный способ связи',
            'telegram' => 'Telegram',
            'page' => 'Тайтл страницы',
            'страница' => 'Тайтл страницы'
        ];
        
        $clean_name = strtolower(trim($field_name));
        
        // Проверяем точные совпадения
        if (isset($translations[$clean_name])) {
            return $translations[$clean_name];
        }
        
        // Проверяем частичные совпадения
        foreach ($translations as $key => $translation) {
            if (stripos($clean_name, $key) !== false) {
                return $translation;
            }
        }
        
        // Если перевод не найден, форматируем имя поля
        return ucfirst(str_replace(['_', '-', '[', ']'], [' ', ' ', ' ', ''], $field_name));
    }
    
    /**
     * Форматирование значения поля
     */
    public static function formatFieldValue($field_name, $value)
    {
        if (is_array($value)) {
            return implode(', ', array_filter($value));
        }
        
        $value = trim($value);
        
        if (empty($value)) {
            return '';
        }
        
        // Очищаем HTML-теги и лишние пробелы
        $value = strip_tags($value);
        $value = preg_replace('/\s+/', ' ', $value); // Заменяем множественные пробелы на один
        $value = trim($value);
        
        // Специальная обработка для поля "preferred_contact"
        if (stripos($field_name, 'preferred_contact') !== false) {
            $value = preg_replace('/\s+/', ' ', $value); // Дополнительная очистка пробелов
            $value = trim($value);
        }
        
        if (empty($value)) {
            return '';
        }
        
        // Форматирование email
        if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return $value;
        }
        
        // Форматирование телефона
        if (preg_match('/[\d\+\-\(\)\s]+/', $value) && strlen(preg_replace('/[^\d]/', '', $value)) >= 7) {
            return $value;
        }
        
        // Ограничение длины для длинных текстов
        if (strlen($value) > 500) {
            return substr($value, 0, 500) . '...';
        }
        
        return $value;
    }
    
    /**
     * Проверка системных полей
     */
    private static function isSystemField($field_name)
    {
        $system_fields = [
            'action',
            'nonce',
            '_wp_http_referer',
            '_wpnonce',
            'submit',
            'form_id',
            'form_name',
            '_wpcf7',
            '_wpcf7_version',
            '_wpcf7_locale',
            '_wpcf7_unit_tag',
            '_wpcf7_container_post'
        ];
        
        return in_array(strtolower($field_name), $system_fields);
    }
    
    /**
     * Получить статистику отправки
     */
    public static function getNotificationStats($days = 30)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'telegram_notifications_log';
        
        $date_from = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        $stats = $wpdb->get_results($wpdb->prepare("
            SELECT 
                status,
                COUNT(*) as count,
                DATE(created_at) as date
            FROM {$table_name} 
            WHERE created_at >= %s
            GROUP BY status, DATE(created_at)
            ORDER BY date DESC
        ", $date_from));
        
        $result = [
            'total' => 0,
            'success' => 0,
            'error' => 0,
            'by_date' => []
        ];
        
        foreach ($stats as $stat) {
            $result['total'] += $stat->count;
            $result[$stat->status] += $stat->count;
            
            if (!isset($result['by_date'][$stat->date])) {
                $result['by_date'][$stat->date] = ['success' => 0, 'error' => 0];
            }
            $result['by_date'][$stat->date][$stat->status] = $stat->count;
        }
        
        return $result;
    }
    
    /**
     * Очистка старых логов
     */
    public static function cleanupOldLogs($days = 90)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'telegram_notifications_log';
        
        $date_limit = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        $deleted = $wpdb->query($wpdb->prepare("
            DELETE FROM {$table_name} 
            WHERE created_at < %s
        ", $date_limit));
        
        return $deleted;
    }
    
    /**
     * Экспорт настроек
     */
    public static function exportSettings()
    {
        $settings = get_option('telegram_notifications_settings', []);
        
        // Удаляем токен из экспорта по соображениям безопасности
        if (isset($settings['bot_token'])) {
            $settings['bot_token'] = '***';
        }
        
        return [
            'version' => TELEGRAM_NOTIFICATIONS_VERSION,
            'settings' => $settings,
            'export_date' => current_time('mysql')
        ];
    }
    
    /**
     * Импорт настроек
     */
    public static function importSettings($data)
    {
        if (!isset($data['settings']) || !is_array($data['settings'])) {
            return false;
        }
        
        $current_settings = get_option('telegram_notifications_settings', []);
        
        // Сохраняем токен если он есть
        if (isset($current_settings['bot_token']) && !empty($current_settings['bot_token'])) {
            $data['settings']['bot_token'] = $current_settings['bot_token'];
        }
        
        return update_option('telegram_notifications_settings', $data['settings']);
    }
}

// Хук для очистки логов (выполняется ежедневно)
add_action('init', function() {
    if (!wp_next_scheduled('telegram_notifications_cleanup')) {
        wp_schedule_event(time(), 'daily', 'telegram_notifications_cleanup');
    }
});

add_action('telegram_notifications_cleanup', function() {
    TelegramNotificationsHelpers::cleanupOldLogs(90);
});
