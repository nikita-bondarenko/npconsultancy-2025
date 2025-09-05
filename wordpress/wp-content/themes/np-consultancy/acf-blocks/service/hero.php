<section id="hero-section" class="hero">
        <div class="container">
            <div class="hero__body">
                <div class="hero__content">
                    <?php 
                    $title_main      = get_field('hero_title_main') ?: 'Экспертное решение ваших личных и бизнес-задач 1';
                    $title_accent    = get_field('hero_title_accent') ?: 'в ОАЭ';
                    $text_main       = get_field('hero_text_main') ?: 'Окажем содействие в получении ипотеки для покупки недвижимости, регистрации компании и оформлении визы.';
                    $text_accent     = get_field('hero_text_accent') ?: 'Быстро и надежно.';
                    $button_label    = get_field('hero_button_label') ?: 'Нужна консультация';
                    $image_url       = get_field('hero_image'); // return_format=url
                    ?>
                    <h1 class="hero__title">
                        <?php 
                        $title_main_processed = (string) $title_main;
                                                 // Превращаем спец. разделители строк и HTML-сущности/переводы строк в реальный <br />
                         $title_main_processed = html_entity_decode($title_main_processed, ENT_QUOTES, 'UTF-8');
                         $title_main_processed = preg_replace('/\x{2028}|\x{2029}/u', '<br />', $title_main_processed); // LINE/PARAGRAPH/POSSIBLE SEPARATORS
                         $title_main_processed = str_replace(["\r\n","\n","\r"], '<br />', $title_main_processed);
                         $title_main_processed = str_replace(['<br/>','<br >','<br>'], '<br />', $title_main_processed);
                         echo wp_kses_post($title_main_processed);
                        ?>
                        <?php if ($title_accent): ?><span><?php echo esc_html($title_accent); ?></span><?php endif; ?>
                    </h1>
                    <p class="hero__text">
                        <?php 
                        $text_main_processed = (string) $text_main;
                                                 $text_main_processed = html_entity_decode($text_main_processed, ENT_QUOTES, 'UTF-8');
                         $text_main_processed = preg_replace('/\x{2028}|\x{2029}/u', '<br />', $text_main_processed);
                         $text_main_processed = str_replace(["\r\n","\n","\r"], '<br />', $text_main_processed);
                         $text_main_processed = str_replace(['<br/>','<br >','<br>'], '<br />', $text_main_processed);
                         echo wp_kses_post($text_main_processed);
                        ?>
                        <?php if ($text_accent): ?><span><?php echo esc_html($text_accent); ?></span><?php endif; ?>
                    </p>
                    <button href="<?php echo esc_url($button_url); ?>" class="hero__button np-button open-modal-button" data-open-modal-with-id="modal-form" ><?php echo esc_html($button_label); ?></button>
                </div>
                <div class="hero__image">
                    <picture>
                        <?php if ($image_url): ?>
                            <img width="688" height="740" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title_main . ' ' . $title_accent); ?>" />
                        <?php else: ?>
                            <img width="688" height="740" src="<?= get_template_directory_uri(); ?>/assets/images/hero/image.png" alt="Экспертное решение ваших личных и бизнес задач в ОАЭ NP Consultancy" title="Экспертное решение ваших личных и бизнес задач в ОАЭ NP Consultancy" />
                        <?php endif; ?>
                    </picture>
                </div>
            </div>
        </div>
    </section>