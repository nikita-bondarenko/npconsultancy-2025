<?php

/**
 * Простой UTM трекер - сохраняет UTM параметры в куки
 */

class Simple_UTM_Tracker {
    
    const UTM_COOKIE_KEY = 'getcrypto_cookie_utm_params';
    const COOKIE_LIFETIME = YEAR_IN_SECONDS; // 1 год
    
    public function __construct() {
        add_action('init', [$this, 'save_utm_to_cookies']);
        add_action('wp_enqueue_scripts', [$this, 'add_utm_js']);
    }
    
    /**
     * Сохранить UTM параметры в куки (только при первом посещении с UTM)
     */
    public function save_utm_to_cookies() {
        // Если UTM уже сохранены, ничего не делаем
        if (isset($_COOKIE[self::UTM_COOKIE_KEY])) {
            return;
        }
        
        // Проверяем наличие UTM параметров в URL
        if ($this->has_utm_params()) {
            $full_url = $this->get_current_url();
            $this->set_utm_cookie($full_url);
        }
    }
    
    /**
     * Проверить наличие UTM параметров в запросе
     */
    private function has_utm_params() {
        $utm_keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
        
        foreach ($utm_keys as $key) {
            if (isset($_GET[$key]) && !empty($_GET[$key])) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Получить полный текущий URL
     */
    private function get_current_url() {
        $protocol = is_ssl() ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        
        return $protocol . $host . $uri;
    }
    
    /**
     * Установить куки с полным URL
     */
    private function set_utm_cookie($full_url) {
        $domain = $this->get_cookie_domain();
        $expire = time() + self::COOKIE_LIFETIME;
        
        setcookie(
            self::UTM_COOKIE_KEY,
            $full_url,
            $expire,
            '/',
            $domain,
            is_ssl(),
            false // Не HttpOnly, чтобы JS мог читать
        );
    }
    
    /**
     * Определить домен для куки
     */
    private function get_cookie_domain() {
        $hostname = $_SERVER['HTTP_HOST'] ?? '';
        
        if (strpos($hostname, 'getcrypto.ru') !== false) {
            return '.getcrypto.ru';
        }
        
        return '';
    }
    
    /**
     * Добавить JavaScript для клиентской части
     */
    public function add_utm_js() {
        $js_code = "
        (function() {
            const UTM_COOKIE_KEY = '" . self::UTM_COOKIE_KEY . "';
            
            function getCookie(name) {
                const cookies = document.cookie.split(';');
                for (let cookie of cookies) {
                    const [key, value] = cookie.trim().split('=');
                    if (key === name) {
                        return decodeURIComponent(value);
                    }
                }
                return null;
            }
            
            function setCookie(name, value, days) {
                const date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                
                let domain = '';
                if (window.location.hostname.includes('getcrypto.ru')) {
                    domain = '; domain=.getcrypto.ru';
                }
                
                document.cookie = name + '=' + encodeURIComponent(value) + 
                    '; expires=' + date.toUTCString() + 
                    '; path=/' + domain + 
                    '; SameSite=Lax' + 
                    (window.location.protocol === 'https:' ? '; Secure' : '');
            }
            
            function getUtmFromUrl() {
                const urlParams = new URLSearchParams(window.location.search);
                const utmParams = {};
                const utmKeys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
                
                utmKeys.forEach(key => {
                    const value = urlParams.get(key);
                    if (value) {
                        utmParams[key] = value;
                    }
                });
                
                return Object.keys(utmParams).length > 0 ? utmParams : null;
            }
            
                         function saveUtmToCookies() {
                 // Если UTM уже сохранены, не перезаписываем
                 if (getCookie(UTM_COOKIE_KEY)) {
                     return;
                 }
                 
                 const utmParams = getUtmFromUrl();
                 if (utmParams) {
                     const fullUrl = window.location.href;
                     setCookie(UTM_COOKIE_KEY, fullUrl, 365);
                 }
             }
             
             // Глобальная функция для получения UTM URL
             window.getUtmParams = function() {
                 return getCookie(UTM_COOKIE_KEY);
             };
            
            // Автоматически сохраняем UTM при загрузке страницы
            document.addEventListener('DOMContentLoaded', saveUtmToCookies);
        })();
        ";
        
        wp_add_inline_script('crypto-script', $js_code, 'before');
    }
}

// Инициализируем трекер
new Simple_UTM_Tracker();

/**
 * Функция для получения UTM URL (для использования в PHP)
 */
function get_utm_params() {
    if (isset($_COOKIE[Simple_UTM_Tracker::UTM_COOKIE_KEY])) {
        return $_COOKIE[Simple_UTM_Tracker::UTM_COOKIE_KEY];
    }
    
    return '';
}

/**
 * Функция для получения UTM параметров как массив
 */
function get_utm_params_array() {
    $utm_url = get_utm_params();
    
    if (empty($utm_url)) {
        return [];
    }
    
    $parsed_url = parse_url($utm_url);
    $utm_params = [];
    
    if (isset($parsed_url['query'])) {
        parse_str($parsed_url['query'], $query_params);
        
        $utm_keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
        foreach ($utm_keys as $key) {
            if (isset($query_params[$key])) {
                $utm_params[$key] = $query_params[$key];
            }
        }
    }
    
    return $utm_params;
} 