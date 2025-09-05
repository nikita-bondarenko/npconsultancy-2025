<section id="want-use-section" class="want-use">
        <div class="container">
            <div class="want-use__body">
                <div data-lozad data-toggle-class="is-loaded" class="want-use__background">
                    <div class="want-use__background-image">
                        <picture data-lozad>
                            <?php 
                            $bg_image = get_field('offer_background_image'); // return_format=url
                            ?>
                            <?php if ($bg_image): ?>
                                <img width="1400" height="640" src="<?php echo esc_url($bg_image); ?>" alt="" />
                            <?php else: ?>
                                <img width="1400" height="640" src="<?= get_template_directory_uri(); ?>/assets/images/placeholder.png" alt="Преимущества ведения бизнеса в ОАЭ NP Consultancy" title="Преимущества ведения бизнеса в ОАЭ NP Consultancy" />
                            <?php endif; ?>
                        </picture>
                    </div>
                </div>
                <div class="want-use__content">
                    <?php 
                    $title          = get_field('offer_title') ?: 'Хотите воспользоваться всеми преимуществами ОАЭ для успешного ведения бизнеса и комфортной жизни?';
                    $text           = get_field('offer_text'); // wysiwyg/text
                    $button_label   = get_field('offer_button_label') ?: 'Получить консультацию';
                    $button_onclick = get_field('offer_button_onclick');
                    ?>
                    <h2 class="want-use__title"><?php echo esc_html($title); ?></h2>
                    <div class="want-use__text">
                        <?php 
                        if ($text) { echo wp_kses_post($text); } else {
                            echo '<p>Наши эксперты помогут приобрести в ипотеку желаемую недвижимость, зарегистрировать компанию и получить нужные визы быстро, без лишних усилий и затрат. Свяжитесь с нами прямо сейчас — и мы расскажем больше о наших возможностях.</p>';
                        }
                        ?>
                    </div>
                    <button  class="want-use__button np-button open-modal-button" data-open-modal-with-id="modal-form" <?php echo $button_onclick ? 'onclick="' . esc_attr($button_onclick) . '"' : ''; ?>><?php echo esc_html($button_label); ?></button>
                </div>
            </div>
        </div>
    </section>