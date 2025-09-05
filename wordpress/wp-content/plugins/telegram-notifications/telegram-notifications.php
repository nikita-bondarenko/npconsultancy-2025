<?php
/**
 * Plugin Name: Telegram Notifications
 * Plugin URI: https://npconsultancy.com
 * Description: Отправка уведомлений о формах сайта в Telegram
 * Version: 1.0.0
 * Author: NP Consultancy
 * Text Domain: telegram-notifications
 * Domain Path: /languages
 */

// Предотвращение прямого доступа
if (!defined('ABSPATH')) {
    exit;
}

// Определение констант плагина
define('TELEGRAM_NOTIFICATIONS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TELEGRAM_NOTIFICATIONS_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('TELEGRAM_NOTIFICATIONS_VERSION', '1.0.0');

// Подключение вспомогательных файлов
require_once TELEGRAM_NOTIFICATIONS_PLUGIN_PATH . 'includes/helpers.php';
require_once TELEGRAM_NOTIFICATIONS_PLUGIN_PATH . 'includes/api.php';

// Основной класс плагина
class TelegramNotifications
{
    private static $instance = null;
    private $bot_token;
    private $chat_ids;

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->init();
    }

    private function init()
    {
        // Хуки активации и деактивации
        register_activation_hook(__FILE__, [$this, 'activate']);
        register_deactivation_hook(__FILE__, [$this, 'deactivate']);

        // Хуки инициализации
        add_action('init', [$this, 'loadTextDomain']);
        add_action('admin_menu', [$this, 'addAdminMenu']);
        add_action('admin_init', [$this, 'adminInit']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdminScripts']);

        // AJAX хуки
        add_action('wp_ajax_test_telegram_message', [$this, 'testTelegramMessage']);
        add_action('wp_ajax_send_telegram_notification', [$this, 'sendTelegramNotification']);
        add_action('wp_ajax_check_chat_access', [$this, 'checkChatAccess']);
        add_action('wp_ajax_send_telegram_form_notification', [$this, 'sendTelegramFormNotification']);
        add_action('wp_ajax_nopriv_send_telegram_form_notification', [$this, 'sendTelegramFormNotification']);

        // Хук для обработки форм
        add_action('wp_footer', [$this, 'addFormHandler']);

        $this->loadSettings();
    }

    public function activate()
    {
        // Создание таблицы для логов (опционально)
        $this->createLogTable();
        
        // Установка настроек по умолчанию
        if (!get_option('telegram_notifications_settings')) {
            add_option('telegram_notifications_settings', [
                'bot_token' => '',
                'chat_ids' => '',
                'enable_logging' => true,
                'form_selectors' => 'form'
            ]);
        }
    }

    public function deactivate()
    {
        // Очистка крон-задач если есть
    }

    private function createLogTable()
    {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'telegram_notifications_log';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            message text NOT NULL,
            chat_id varchar(100) NOT NULL,
            status varchar(20) NOT NULL,
            response text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    public function loadTextDomain()
    {
        load_plugin_textdomain('telegram-notifications', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }

    private function loadSettings()
    {
        $settings = get_option('telegram_notifications_settings', []);
        $this->bot_token = isset($settings['bot_token']) ? $settings['bot_token'] : '';
        $this->chat_ids = isset($settings['chat_ids']) ? $settings['chat_ids'] : '';
    }

    public function addAdminMenu()
    {
        add_options_page(
            __('Настройки Telegram уведомлений', 'telegram-notifications'),
            __('Telegram уведомления', 'telegram-notifications'),
            'manage_options',
            'telegram-notifications',
            [$this, 'adminPage']
        );
    }

    public function adminInit()
    {
        register_setting('telegram_notifications_settings', 'telegram_notifications_settings');
        
        add_settings_section(
            'telegram_notifications_main',
            __('Основные настройки', 'telegram-notifications'),
            [$this, 'settingsSection'],
            'telegram-notifications'
        );

        add_settings_field(
            'bot_token',
            __('Токен бота', 'telegram-notifications'),
            [$this, 'botTokenField'],
            'telegram-notifications',
            'telegram_notifications_main'
        );

        add_settings_field(
            'chat_ids',
            __('ID чатов', 'telegram-notifications'),
            [$this, 'chatIdsField'],
            'telegram-notifications',
            'telegram_notifications_main'
        );

        add_settings_field(
            'form_selectors',
            __('Селекторы форм', 'telegram-notifications'),
            [$this, 'formSelectorsField'],
            'telegram-notifications',
            'telegram_notifications_main'
        );

        add_settings_field(
            'enable_logging',
            __('Включить логирование', 'telegram-notifications'),
            [$this, 'enableLoggingField'],
            'telegram-notifications',
            'telegram_notifications_main'
        );
    }

    public function enqueueAdminScripts($hook)
    {
        if ($hook !== 'settings_page_telegram-notifications') {
            return;
        }

        wp_enqueue_script(
            'telegram-notifications-admin',
            TELEGRAM_NOTIFICATIONS_PLUGIN_URL . 'assets/admin.js',
            ['jquery'],
            TELEGRAM_NOTIFICATIONS_VERSION,
            true
        );

        wp_localize_script('telegram-notifications-admin', 'telegramNotifications', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('telegram_notifications_nonce'),
            'strings' => [
                'testing' => __('Тестирование...', 'telegram-notifications'),
                'test_success' => __('Тестовое сообщение отправлено успешно!', 'telegram-notifications'),
                'test_error' => __('Ошибка при отправке тестового сообщения', 'telegram-notifications')
            ]
        ]);

        wp_enqueue_style(
            'telegram-notifications-admin',
            TELEGRAM_NOTIFICATIONS_PLUGIN_URL . 'assets/admin.css',
            [],
            TELEGRAM_NOTIFICATIONS_VERSION
        );
    }

    public function adminPage()
    {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <form method="post" action="options.php">
                <?php
                settings_fields('telegram_notifications_settings');
                do_settings_sections('telegram-notifications');
                ?>
                
                <div class="telegram-test-section">
                    <h3><?php _e('Тестирование соединения', 'telegram-notifications'); ?></h3>
                    <p>
                        <button type="button" id="test-telegram-message" class="button button-secondary">
                            <?php _e('Отправить тестовое сообщение', 'telegram-notifications'); ?>
                        </button>
                        <button type="button" id="check-chat-access" class="button button-secondary" style="margin-left: 10px;">
                            <?php _e('Проверить доступ к чатам', 'telegram-notifications'); ?>
                        </button>
                    </p>
                    <div id="test-result" class="notice" style="display: none;"></div>
                    <div id="chat-check-result" class="notice" style="display: none;"></div>
                </div>
                
                <div class="telegram-help">
                    <h4><?php _e('💡 Как получить Chat ID?', 'telegram-notifications'); ?></h4>
                    <p><strong><?php _e('Для личного чата:', 'telegram-notifications'); ?></strong></p>
                    <ol>
                        <li><?php _e('Найдите бота @userinfobot в Telegram', 'telegram-notifications'); ?></li>
                        <li><?php _e('Отправьте ему любое сообщение', 'telegram-notifications'); ?></li>
                        <li><?php _e('Скопируйте ваш Chat ID из ответа', 'telegram-notifications'); ?></li>
                    </ol>
                    
                    <p><strong><?php _e('Для группового чата:', 'telegram-notifications'); ?></strong></p>
                    <ol>
                        <li><?php _e('Добавьте вашего бота в группу', 'telegram-notifications'); ?></li>
                        <li><?php _e('Добавьте бота @getidsbot в группу', 'telegram-notifications'); ?></li>
                        <li><?php _e('Отправьте команду /start в группе', 'telegram-notifications'); ?></li>
                        <li><?php _e('Скопируйте Group Chat ID (начинается с минуса)', 'telegram-notifications'); ?></li>
                    </ol>
                    
                    <p><strong><?php _e('Важно:', 'telegram-notifications'); ?></strong> <?php _e('Бот должен иметь возможность отправлять сообщения в чат. Убедитесь, что вы не заблокировали бота и он добавлен в группу (если это групповой чат).', 'telegram-notifications'); ?></p>
                </div>
                
                <?php submit_button(); ?>
            </form>
            
            <div class="telegram-logs-section">
                <h3><?php _e('Последние логи', 'telegram-notifications'); ?></h3>
                <?php $this->displayLogs(); ?>
            </div>
        </div>
        <?php
    }

    public function settingsSection()
    {
        echo '<p>' . __('Настройте параметры для отправки уведомлений в Telegram.', 'telegram-notifications') . '</p>';
    }

    public function botTokenField()
    {
        $settings = get_option('telegram_notifications_settings');
        $value = isset($settings['bot_token']) ? $settings['bot_token'] : '';
        echo '<input type="text" name="telegram_notifications_settings[bot_token]" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<p class="description">' . __('Токен бота, полученный от @BotFather', 'telegram-notifications') . '</p>';
    }

    public function chatIdsField()
    {
        $settings = get_option('telegram_notifications_settings');
        $value = isset($settings['chat_ids']) ? $settings['chat_ids'] : '';
        echo '<textarea name="telegram_notifications_settings[chat_ids]" rows="5" class="regular-text">' . esc_textarea($value) . '</textarea>';
        echo '<p class="description">' . __('ID чатов для отправки уведомлений (по одному на строку)', 'telegram-notifications') . '</p>';
    }

    public function formSelectorsField()
    {
        $settings = get_option('telegram_notifications_settings');
        $value = isset($settings['form_selectors']) ? $settings['form_selectors'] : 'form';
        echo '<input type="text" name="telegram_notifications_settings[form_selectors]" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<p class="description">' . __('CSS селекторы форм для отслеживания (через запятую)', 'telegram-notifications') . '</p>';
    }

    public function enableLoggingField()
    {
        $settings = get_option('telegram_notifications_settings');
        $value = isset($settings['enable_logging']) ? $settings['enable_logging'] : true;
        echo '<input type="checkbox" name="telegram_notifications_settings[enable_logging]" value="1" ' . checked(1, $value, false) . ' />';
        echo '<label>' . __('Включить логирование отправленных сообщений', 'telegram-notifications') . '</label>';
    }

    public function checkChatAccess()
    {
        check_ajax_referer('telegram_notifications_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die(__('Недостаточно прав доступа', 'telegram-notifications'));
        }

        $chat_id = isset($_POST['chat_id']) ? sanitize_text_field($_POST['chat_id']) : '';
        $settings = get_option('telegram_notifications_settings');
        $bot_token = isset($settings['bot_token']) ? $settings['bot_token'] : '';

        if (empty($bot_token) || empty($chat_id)) {
            wp_send_json_error(__('Не указан токен бота или Chat ID', 'telegram-notifications'));
        }

        $result = TelegramNotificationsHelpers::checkChatAccess($bot_token, $chat_id);
        
        if ($result['success']) {
            $chat_info = $result['data'];
            $response = __('Чат найден: ', 'telegram-notifications');
            $response .= isset($chat_info['title']) ? $chat_info['title'] : 
                         (isset($chat_info['first_name']) ? $chat_info['first_name'] . ' ' . ($chat_info['last_name'] ?? '') : 
                          (isset($chat_info['username']) ? '@' . $chat_info['username'] : 'ID: ' . $chat_id));
            wp_send_json_success($response);
        } else {
            wp_send_json_error($result['error']);
        }
    }

    public function testTelegramMessage()
    {
        check_ajax_referer('telegram_notifications_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die(__('Недостаточно прав доступа', 'telegram-notifications'));
        }

        $settings = get_option('telegram_notifications_settings');
        $bot_token = isset($settings['bot_token']) ? $settings['bot_token'] : '';
        $chat_ids = isset($settings['chat_ids']) ? $settings['chat_ids'] : '';

        if (empty($bot_token) || empty($chat_ids)) {
            wp_send_json_error(__('Пожалуйста, заполните токен бота и ID чатов', 'telegram-notifications'));
        }

        $message = __('🧪 Тестовое сообщение от WordPress сайта', 'telegram-notifications') . "\n";
        $message .= __('Время: ', 'telegram-notifications') . current_time('Y-m-d H:i:s') . "\n";
        $message .= __('Сайт: ', 'telegram-notifications') . get_site_url();

        $chat_ids_array = array_filter(array_map('trim', explode("\n", $chat_ids)));
        $success_count = 0;
        $errors = [];

        foreach ($chat_ids_array as $chat_id) {
            $result = $this->sendTelegramMessage($chat_id, $message);
            if ($result['success']) {
                $success_count++;
            } else {
                $errors[] = "Chat ID {$chat_id}: " . $result['error'];
            }
        }

        if ($success_count > 0) {
            $response_message = sprintf(__('Тестовое сообщение отправлено в %d чатов', 'telegram-notifications'), $success_count);
            if (!empty($errors)) {
                $response_message .= "\n" . __('Ошибки: ', 'telegram-notifications') . implode(', ', $errors);
            }
            wp_send_json_success($response_message);
        } else {
            wp_send_json_error(__('Не удалось отправить сообщение: ', 'telegram-notifications') . implode(', ', $errors));
        }
    }

    public function sendTelegramMessage($chat_id, $message)
    {
        $settings = get_option('telegram_notifications_settings');
        $bot_token = $settings['bot_token'];

        $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
        
        $data = [
            'chat_id' => $chat_id,
            'text' => $message,
            'parse_mode' => 'HTML'
        ];

        $response = wp_remote_post($url, [
            'body' => $data,
            'timeout' => 15
        ]);

        if (is_wp_error($response)) {
            $error = $response->get_error_message();
            $this->logMessage($message, $chat_id, 'error', $error);
            return ['success' => false, 'error' => $error];
        }

        $body = wp_remote_retrieve_body($response);
        $result = json_decode($body, true);

        if (isset($result['ok']) && $result['ok']) {
            $this->logMessage($message, $chat_id, 'success', $body);
            return ['success' => true, 'response' => $result];
        } else {
            $error = isset($result['description']) ? $result['description'] : 'Unknown error';
            $this->logMessage($message, $chat_id, 'error', $error);
            return ['success' => false, 'error' => $error];
        }
    }

    private function logMessage($message, $chat_id, $status, $response)
    {
        $settings = get_option('telegram_notifications_settings');
        if (!isset($settings['enable_logging']) || !$settings['enable_logging']) {
            return;
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'telegram_notifications_log';

        $wpdb->insert(
            $table_name,
            [
                'message' => $message,
                'chat_id' => $chat_id,
                'status' => $status,
                'response' => $response,
                'created_at' => current_time('mysql')
            ]
        );
    }

    private function displayLogs()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'telegram_notifications_log';

        $logs = $wpdb->get_results(
            "SELECT * FROM {$table_name} ORDER BY created_at DESC LIMIT 10"
        );

        if (empty($logs)) {
            echo '<p>' . __('Логи отсутствуют', 'telegram-notifications') . '</p>';
            return;
        }

        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>' . __('Время', 'telegram-notifications') . '</th>';
        echo '<th>' . __('Chat ID', 'telegram-notifications') . '</th>';
        echo '<th>' . __('Статус', 'telegram-notifications') . '</th>';
        echo '<th>' . __('Сообщение', 'telegram-notifications') . '</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        foreach ($logs as $log) {
            echo '<tr>';
            echo '<td>' . esc_html($log->created_at) . '</td>';
            echo '<td>' . esc_html($log->chat_id) . '</td>';
            echo '<td><span class="status-' . esc_attr($log->status) . '">' . esc_html($log->status) . '</span></td>';
            echo '<td>' . esc_html(wp_trim_words($log->message, 10)) . '</td>';
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
    }

    public function addFormHandler()
    {
        $settings = get_option('telegram_notifications_settings');
        $form_selectors = isset($settings['form_selectors']) ? $settings['form_selectors'] : 'form';
        
        if (empty($this->bot_token) || empty($this->chat_ids)) {
            return;
        }
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            var selectors = '<?php echo esc_js($form_selectors); ?>';
            var selectorsArray = selectors.split(',').map(function(s) { return s.trim(); });
            
            selectorsArray.forEach(function(selector) {
                $(selector).on('submit', function(e) {
                    var formData = $(this).serialize();
                    var formAction = $(this).attr('action') || window.location.href;
                    
                    // Отправляем уведомление в Telegram
                    $.ajax({
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        type: 'POST',
                        data: {
                            action: 'send_telegram_notification',
                            nonce: '<?php echo wp_create_nonce('telegram_notifications_public'); ?>',
                            form_data: formData,
                            form_action: formAction,
                            page_url: window.location.href,
                            page_title: document.title
                        }
                    });
                });
            });
        });
        </script>
        <?php
    }

    public function sendTelegramNotification()
    {
        check_ajax_referer('telegram_notifications_public', 'nonce');

        $form_data = isset($_POST['form_data']) ? sanitize_text_field($_POST['form_data']) : '';
        $form_action = isset($_POST['form_action']) ? esc_url_raw($_POST['form_action']) : '';
        $page_url = isset($_POST['page_url']) ? esc_url_raw($_POST['page_url']) : '';
        $page_title = isset($_POST['page_title']) ? sanitize_text_field($_POST['page_title']) : '';

        // Парсим данные формы
        parse_str($form_data, $parsed_data);
        
        $message = "📝 <b>Новая заявка с сайта</b>\n\n";
        $message .= "🌐 <b>Страница:</b> {$page_title}\n";
        $message .= "🔗 <b>URL:</b> {$page_url}\n\n";
        $message .= "<b>Данные формы:</b>\n";

        foreach ($parsed_data as $key => $value) {
            if (!empty($value) && !in_array($key, ['action', 'nonce', '_wp_http_referer'])) {
                $clean_key = ucfirst(str_replace(['_', '-'], ' ', $key));
                $clean_value = is_array($value) ? implode(', ', $value) : $value;
                $message .= "• <b>{$clean_key}:</b> {$clean_value}\n";
            }
        }

        $message .= "\n⏰ <b>Время:</b> " . current_time('Y-m-d H:i:s');

        $chat_ids_array = array_filter(array_map('trim', explode("\n", $this->chat_ids)));
        
        foreach ($chat_ids_array as $chat_id) {
            $this->sendTelegramMessage($chat_id, $message);
        }

        wp_send_json_success('Notification sent');
    }

    public function sendTelegramFormNotification()
    {
        // Проверяем nonce для безопасности
        if (!wp_verify_nonce($_POST['nonce'], 'telegram_form_nonce')) {
            wp_send_json_error('Invalid nonce');
        }

        $form_data = isset($_POST['form_data']) ? json_decode(stripslashes($_POST['form_data']), true) : [];
        $page_url = isset($_POST['page_url']) ? esc_url_raw($_POST['page_url']) : '';
        $page_title = isset($_POST['page_title']) ? sanitize_text_field($_POST['page_title']) : '';

        if (empty($form_data)) {
            wp_send_json_error('No form data provided');
        }

        // Проверяем настройки плагина
        $settings = get_option('telegram_notifications_settings', []);
        if (empty($settings['bot_token']) || empty($settings['chat_ids'])) {
            wp_send_json_error('Telegram notifications not configured');
        }

        // Форматируем данные для лучшего отображения
        $formatted_data = [];
        foreach ($form_data as $key => $value) {
            if (!empty($value)) {
                $formatted_key = TelegramNotificationsHelpers::formatFieldName($key);
                $formatted_value = TelegramNotificationsHelpers::formatFieldValue($key, $value);
                if (!empty($formatted_value)) {
                    $formatted_data[$formatted_key] = $formatted_value;
                }
            }
        }

        // Добавляем информацию о странице
        if (!empty($page_title)) {
            $formatted_data['Тайтл страницы'] = $page_title;
        }

        // Используем функцию из API для отправки уведомления
        $result = telegram_send_custom_notification(
            'Новая заявка с сайта',
            $formatted_data,
            [
                'emoji' => '📝',
                'url' => $page_url,
                'no_time' => false
            ]
        );

        if ($result) {
            wp_send_json_success('Form notification sent successfully');
        } else {
            wp_send_json_error('Failed to send form notification');
        }
    }
}

// Инициализация плагина
TelegramNotifications::getInstance();
