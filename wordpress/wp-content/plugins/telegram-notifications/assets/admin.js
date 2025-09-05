jQuery(document).ready(function($) {
    // Тестирование отправки сообщения
    $('#test-telegram-message').on('click', function() {
        var $button = $(this);
        var $result = $('#test-result');
        
        $button.prop('disabled', true).text(telegramNotifications.strings.testing);
        $result.removeClass('notice-success notice-error').hide();
        
        $.ajax({
            url: telegramNotifications.ajax_url,
            type: 'POST',
            data: {
                action: 'test_telegram_message',
                nonce: telegramNotifications.nonce
            },
            success: function(response) {
                if (response.success) {
                    $result.addClass('notice-success')
                           .html('<p>' + response.data + '</p>')
                           .show();
                } else {
                    $result.addClass('notice-error')
                           .html('<p>' + telegramNotifications.strings.test_error + ': ' + response.data + '</p>')
                           .show();
                }
            },
            error: function() {
                $result.addClass('notice-error')
                       .html('<p>' + telegramNotifications.strings.test_error + '</p>')
                       .show();
            },
            complete: function() {
                $button.prop('disabled', false).text('Отправить тестовое сообщение');
            }
        });
    });

    // Проверка доступа к чатам
    $('#check-chat-access').on('click', function() {
        var $button = $(this);
        var $result = $('#chat-check-result');
        var chatIds = $('textarea[name="telegram_notifications_settings[chat_ids]"]').val();
        
        if (!chatIds.trim()) {
            $result.addClass('notice-error')
                   .html('<p>Пожалуйста, введите Chat ID для проверки</p>')
                   .show();
            return;
        }
        
        $button.prop('disabled', true).text('Проверка...');
        $result.removeClass('notice-success notice-error').hide();
        
        var chatIdsArray = chatIds.split('\n').filter(function(id) {
            return id.trim() !== '';
        });
        
        var results = [];
        var completed = 0;
        
        chatIdsArray.forEach(function(chatId) {
            chatId = chatId.trim();
            
            $.ajax({
                url: telegramNotifications.ajax_url,
                type: 'POST',
                data: {
                    action: 'check_chat_access',
                    nonce: telegramNotifications.nonce,
                    chat_id: chatId
                },
                success: function(response) {
                    if (response.success) {
                        results.push('✅ ' + chatId + ': ' + response.data);
                    } else {
                        results.push('❌ ' + chatId + ': ' + response.data);
                    }
                },
                error: function() {
                    results.push('❌ ' + chatId + ': Ошибка соединения');
                },
                complete: function() {
                    completed++;
                    if (completed === chatIdsArray.length) {
                        $result.addClass('notice-info')
                               .html('<p>' + results.join('<br>') + '</p>')
                               .show();
                        $button.prop('disabled', false).text('Проверить доступ к чатам');
                    }
                }
            });
        });
    });

    // Валидация токена бота
    $('input[name="telegram_notifications_settings[bot_token]"]').on('blur', function() {
        var token = $(this).val();
        var $field = $(this);
        
        if (token && !isValidBotToken(token)) {
            $field.css('border-color', '#dc3232');
            if ($field.next('.invalid-token-message').length === 0) {
                $field.after('<p class="invalid-token-message" style="color: #dc3232; margin-top: 5px;">Неверный формат токена бота</p>');
            }
        } else {
            $field.css('border-color', '');
            $field.next('.invalid-token-message').remove();
        }
    });

    // Валидация Chat ID
    $('textarea[name="telegram_notifications_settings[chat_ids]"]').on('blur', function() {
        var chatIds = $(this).val();
        var $field = $(this);
        var lines = chatIds.split('\n').filter(function(line) {
            return line.trim() !== '';
        });
        
        var hasInvalid = false;
        lines.forEach(function(line) {
            var chatId = line.trim();
            if (chatId && !isValidChatId(chatId)) {
                hasInvalid = true;
            }
        });
        
        if (hasInvalid) {
            $field.css('border-color', '#dc3232');
            if ($field.next('.invalid-chatid-message').length === 0) {
                $field.after('<p class="invalid-chatid-message" style="color: #dc3232; margin-top: 5px;">Один или несколько Chat ID имеют неверный формат</p>');
            }
        } else {
            $field.css('border-color', '');
            $field.next('.invalid-chatid-message').remove();
        }
    });

    // Функция валидации токена бота
    function isValidBotToken(token) {
        // Формат: число:строка (например, 123456789:ABCdefGHIjklMNOpqrsTUVwxyz)
        var botTokenRegex = /^\d+:[A-Za-z0-9_-]+$/;
        return botTokenRegex.test(token);
    }

    // Функция валидации Chat ID
    function isValidChatId(chatId) {
        // Chat ID может быть числом (положительным или отрицательным) или начинаться с @
        var chatIdRegex = /^(@[a-zA-Z0-9_]+|[-]?\d+)$/;
        return chatIdRegex.test(chatId);
    }

    // Автосохранение настроек при изменении
    var saveTimeout;
    $('.wrap form input, .wrap form textarea, .wrap form select').on('input change', function() {
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(function() {
            $('#submit').addClass('button-primary-highlighted');
        }, 1000);
    });

    // Подсветка кнопки сохранения
    $('#submit').on('click', function() {
        $(this).removeClass('button-primary-highlighted');
    });
});
