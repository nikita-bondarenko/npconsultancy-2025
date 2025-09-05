<section id="contacts" class="has-request">
        <div class="container">
            <div class="has-request__body">
                <div class="has-request__content">
                    <?php 
                    $title          = get_field('consult_title') ?: 'Если у вас есть уже сформированный запрос или вам необходима первичная консультация, то мы всегда готовы помочь.';
                    $text           = get_field('consult_text') ?: 'Свяжитесь с нами и мы расскажем, как сможем решить именно вашу задачу.';
                    $button_label   = get_field('consult_button_label') ?: 'Нужна консультация';
                    $button_onclick = get_field('consult_button_onclick');
                    $image_url      = get_field('consult_image'); // expected return format: url
                    ?>
                    <h2 class="has-request__title"><?php echo esc_html($title); ?></h2>
                    <p class="has-request__text"><?php echo esc_html($text); ?></p>
                    <button data-open-modal-with-id="modal-form" class="has-request__button np-button open-modal-button" <?php echo $button_onclick ? 'onclick="' . esc_attr($button_onclick) . '"' : ''; ?>><?php echo esc_html($button_label); ?></button>
                </div>
                <div class="has-request__image">
                    <picture>
                        <?php if ($image_url): ?>
                            <img width="570" height="480" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($button_label); ?>" />
                        <?php else: ?>
                            <img width="570" height="480" src="<?= get_template_directory_uri(); ?>/assets/images/has-request/image.png" alt="Консультация в ОАЭ NP Consultancy" title="Консультация в ОАЭ NP Consultancy" />
                        <?php endif; ?>
                    </picture>
                </div>
            </div>
        </div>
    </section>