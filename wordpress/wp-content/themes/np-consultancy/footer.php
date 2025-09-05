<?php
// Helper: detect current language from URL path prefix (/en...)
$request_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($request_uri, PHP_URL_PATH);
if (!$path) {
    $path = '/';
}
$path = '/' . ltrim($path, '/');
$is_en = (strpos($path, '/en') === 0) && (strlen($path) === 3 || substr($path, 0, 4) === '/en/');
$lang_slug = $is_en ? 'en' : 'ru';

// Optional debug: add ?npdebug=1 to URL (visible for admins only)
if (!empty($_GET['npdebug']) && current_user_can('manage_options')) {
    $dbg_offer = $is_en ? get_field('modal_offer_en', 'option') : get_field('modal_offer_ru', 'option');
    $dbg_success = $is_en ? get_field('modal_success_en', 'option') : get_field('modal_success_ru', 'option');
    $dbg_form = $is_en ? get_field('modal_form_en', 'option') : get_field('modal_form_ru', 'option');
    echo "\n<!-- NP MODAL DEBUG: lang={$lang_slug}; offer=" . (empty($dbg_offer) ? '0' : '1') . "; success=" . (empty($dbg_success) ? '0' : '1') . "; form=" . (empty($dbg_form) ? '0' : '1') . " -->\n";
}

// Renderer for simple modals (offer/success) based on ACF options
function np_render_modal_from_options($id_attr, $modal_data, $type)
{
    $title = isset($modal_data['title']) ? trim((string) $modal_data['title']) : '';
    $text = isset($modal_data['text']) ? $modal_data['text'] : '';
    $btn_label = isset($modal_data['button_label']) ? trim((string) $modal_data['button_label']) : '';
    ?>
    <div id="<?= esc_attr($id_attr); ?>" class="modal ">
        <div class="modal__window">
            <div class="modal__body">
                <?php if ($title !== ''): ?>
                    <h2 class="modal__title"><?= esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if ($text): ?>
                    <div class="modal__text"><?= wp_kses_post($text); ?></div>
                <?php endif; ?>
                <?php if ($type === 'offer' && $btn_label !== ''): ?>
                    <button class=" np-button open-modal-button"
                        data-open-modal-with-id="modal-form"><?= esc_html($btn_label); ?></button>
                <?php elseif ($type === 'success' && $btn_label !== ''): ?>
                    <button class=" np-button modal__close"><?= esc_html($btn_label); ?></button>
                <?php endif; ?>
            </div>
            <button class="modal__close modal__cross-button "><span class="cross-icon"></span></button>
        </div>
    </div>
    <?php
}
$modal_offer = $is_en ? get_field('modal_offer_en', 'option') : get_field('modal_offer_ru', 'option');
if (empty($modal_offer)) {
    // Fallback: try a page that uses the fallback template
    $settings_page = get_pages(['meta_key' => '_wp_page_template', 'meta_value' => 'templates/settings.php', 'number' => 1]);
    if (!empty($settings_page)) {
        $settings_id = $settings_page[0]->ID;
        $modal_offer = $is_en ? get_field('modal_offer_en', $settings_id) : get_field('modal_offer_ru', $settings_id);
    }
}
if (!empty($modal_offer) && is_array($modal_offer)) {
    np_render_modal_from_options('modal-offer', $modal_offer, 'offer');
} else {
    ?>
    <div id="modal-offer" class="modal ">
        <div class="modal__window">
            <div class="modal__body">
                <h2 class="modal__title"><?= $is_en ? 'Need a consultation?' : 'Нужна консультация?'; ?></h2>
                <p class="modal__text">
                    <?= $is_en ? 'Contact us — we will explain how we can solve your specific task.' : 'Свяжитесь с нами — и мы расскажем, как сможем решить именно вашу задачу.'; ?>
                </p>
                <button data-open-modal-with-id="modal-form"
                    class=" np-button open-modal-button"><?= $is_en ? 'Contact us' : 'Связаться с нами'; ?></button>
            </div>
            <button class="modal__close modal__cross-button "><span class="cross-icon"></span></button>
        </div>
    </div>
<?php } ?>

<?php
$form_cfg = $is_en ? get_field('modal_form_en', 'option') : get_field('modal_form_ru', 'option');
if (empty($form_cfg)) {
    $settings_page = isset($settings_page) ? $settings_page : get_pages(['meta_key' => '_wp_page_template', 'meta_value' => 'templates/settings.php', 'number' => 1]);
    if (!empty($settings_page)) {
        $settings_id = $settings_page[0]->ID;
        $form_cfg = $is_en ? get_field('modal_form_en', $settings_id) : get_field('modal_form_ru', $settings_id);
    }
}
$form_title = $form_cfg['title'] ?? ($is_en ? 'Leave a request' : 'Оставьте заявку');
$name_label = $form_cfg['name_label'] ?? ($is_en ? 'Your name' : 'Ваше имя');
$name_ph = $form_cfg['name_placeholder'] ?? ($is_en ? 'John Doe' : 'Иван Иванов');
$way_label = $form_cfg['way_label'] ?? ($is_en ? 'Preferred contact method' : 'Предпочтительный способ связи');
$way_default = $form_cfg['way_default'] ?? 'phone';
$opt_phone = $form_cfg['way_phone_label'] ?? ($is_en ? 'Phone' : 'Телефон');
$opt_tg = $form_cfg['way_telegram_label'] ?? 'Telegram';
$opt_email = $form_cfg['way_email_label'] ?? 'Email';
$phone_label = $form_cfg['phone_label'] ?? ($is_en ? 'Your phone' : 'Ваш телефон');
$phone_ph = $form_cfg['phone_placeholder'] ?? '+7 (976) 777-77-77';
$tg_label = $form_cfg['telegram_label'] ?? ($is_en ? 'Your Telegram' : 'Ваш Telegram');
$tg_ph = $form_cfg['telegram_placeholder'] ?? '@accountname';
$email_label = $form_cfg['email_label'] ?? ($is_en ? 'Your email' : 'Ваш email');
$email_ph = $form_cfg['email_placeholder'] ?? 'example@gmail.com';
$checkbox_text = $form_cfg['checkbox_text'] ?? '';
$checkbox_file_text = $form_cfg['checkbox_file_text'] ?? '';
$checkbox_file_url = $form_cfg['checkbox_file_url'] ?? '';

$submit_label = $form_cfg['submit_label'] ?? ($is_en ? 'Send request' : 'Оставить заявку');
?>
<div id="modal-form" class="modal">
    <div class="modal__window">
        <form id="form" class="modal__form form">
            <h2 class="modal__title form__title"><?= esc_html($form_title); ?></h2>
            <div class="form__body">
                <div class="form__input name">
                    <p class="input__label"><?= esc_html($name_label); ?></p>
                    <input class="input " name="name" placeholder="<?= esc_attr($name_ph); ?>" type="text">

                </div>

                <div class="form__input way">
                    <p class="input__label"><?= esc_html($way_label); ?></p>
                    <div tabindex="0" class="select input">
                        <input type="text" name="way" value="<?= esc_attr($way_default); ?>" hidden>

                        <div class="select__value">
                            <?= esc_html($way_default === 'telegram' ? $opt_tg : ($way_default === 'email' ? $opt_email : $opt_phone)); ?>
                        </div>
                        <span class="select__arrow"></span>
                        <div class="select__dropdown">
                            <ul class="select__options">
                                <li class="select__item">
                                    <button data-value="phone"
                                        class="select__option<?= $way_default === 'phone' ? ' selected' : ''; ?>"><?= esc_html($opt_phone); ?></button>
                                </li>
                                <li class="select__item">
                                    <button data-value="telegram"
                                        class="select__option<?= $way_default === 'telegram' ? ' selected' : ''; ?>"><?= esc_html($opt_tg); ?></button>
                                </li>
                                <li class="select__item">
                                    <button data-value="email"
                                        class="select__option<?= $way_default === 'email' ? ' selected' : ''; ?>"><?= esc_html($opt_email); ?></button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="form__input phone ">
                    <p class="input__label"><?= esc_html($phone_label); ?></p>
                    <input class="input " name="phone" autocomplete="tel" placeholder="<?= esc_attr($phone_ph); ?>"
                        type="text">
                </div>
                <div class="form__input telegram">
                    <p class="input__label"><?= esc_html($tg_label); ?></p>
                    <input class="input " name="telegram" placeholder="<?= esc_attr($tg_ph); ?>" type="text">
                </div>
                <div class="form__input email">
                    <p class="input__label"><?= esc_html($email_label); ?></p>
                    <input class="input " placeholder="<?= esc_attr($email_ph); ?>" name="email" type="text">
                </div>
                <div class="form__checkbox checkbox agreement">
                    <input type="checkbox" checked name="agreement" hidden>
                    <button class="checkbox__button checked">
                    </button>
                    <div class="checkbox__label">
                       <?=$checkbox_text?> <a target="_blank" href="<?=$checkbox_file_url?>"><?=$checkbox_file_text?></a>. 
                    </div>
                </div>
            </div>
            <button type="submit" class="np-button form__button submit "><?= esc_html($submit_label); ?></button>
        </form>

        <button class="modal__close modal__cross-button">
            <span class="cross-icon"></span>
        </button>
    </div>
</div>
<?php
$modal_success = $is_en ? get_field('modal_success_en', 'option') : get_field('modal_success_ru', 'option');
if (empty($modal_success)) {
    $settings_page = isset($settings_page) ? $settings_page : get_pages(['meta_key' => '_wp_page_template', 'meta_value' => 'templates/settings.php', 'number' => 1]);
    if (!empty($settings_page)) {
        $settings_id = $settings_page[0]->ID;
        $modal_success = $is_en ? get_field('modal_success_en', $settings_id) : get_field('modal_success_ru', $settings_id);
    }
}
if (!empty($modal_success) && is_array($modal_success)) {
    np_render_modal_from_options('modal-success', $modal_success, 'success');
} else {
    ?>
    <div id="modal-success" class="modal ">
        <div class="modal__window">
            <div class="modal__body">
                <h2 class="modal__title"><?= $is_en ? 'Your request has been sent!' : 'Ваша заявка отправлена!'; ?></h2>
                <p class="modal__text">
                    <?= $is_en ? 'Our manager will contact you within one business day.' : 'Оператор свяжется с вами <br /> в течении рабочего дня.'; ?>
                </p>
                <button class=" np-button modal__close"><?= $is_en ? 'OK' : 'Понятно'; ?></button>
            </div>
            <button class="modal__close modal__cross-button"><span class="cross-icon"></span></button>
        </div>
    </div>
<?php } ?>
<div id="modal-text" class="modal ">
    <div class="modal__window">
        <div class="modal__body">
            <div class="modal__text">

            </div>
        </div>
        <button class="modal__close modal__cross-button">
            <span class="cross-icon"></span>
        </button>
    </div>
</div>
<?php wp_footer(); ?>
</body>

</html>