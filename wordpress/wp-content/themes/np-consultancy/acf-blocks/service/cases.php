<?php
$cases_title = trim((string) get_field('cases_title'));
if ($cases_title === '') { $cases_title = 'Наши кейсы'; }
$button_default_label = 'Читать все';
$button_default_modal = 'modal-text';
?>

<section id="cases-section" class="service-cases">
    <div class="container">
        <div class="service-cases__top">
            <h2 class="service-cases__title title-section"><?= esc_html($cases_title); ?></h2>
            <div class="service-cases__arrows">
                <button type="button" class="service-cases__arrow arrow arrow--prev">
                    <svg width="29" height="52" viewBox="0 0 29 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.70853e-07 26C8.71951e-07 23.6871 1.43977 22.2553 2.95593 20.7497L22.65 1.08916C24.1025 -0.363055 26.4581 -0.363055 27.9106 1.08916C29.3631 2.53885 29.3631 4.8898 27.9106 6.33942L8.21913 26L27.9106 45.6606C29.3631 47.1103 29.3631 49.4612 27.9106 50.9108C26.4581 52.3631 24.1025 52.3631 22.65 50.9108L2.95593 31.2502C1.43984 29.7447 6.69754e-07 28.3129 7.70853e-07 26Z" fill="currentColor" />
                    </svg>
                </button>
                <button type="button" class="service-cases__arrow arrow arrow--next">
                    <svg width="29" height="52" viewBox="0 0 29 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.70853e-07 26C8.71951e-07 23.6871 1.43977 22.2553 2.95593 20.7497L22.65 1.08916C24.1025 -0.363055 26.4581 -0.363055 27.9106 1.08916C29.3631 2.53885 29.3631 4.8898 27.9106 6.33942L8.21913 26L27.9106 45.6606C29.3631 47.1103 29.3631 49.4612 27.9106 50.9108C26.4581 52.3631 24.1025 52.3631 22.65 50.9108L2.95593 31.2502C1.43984 29.7447 6.69754e-07 28.3129 7.70853e-07 26Z" fill="currentColor" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="swiper service-cases__swiper">
            <div class="swiper-wrapper">
                <?php if (have_rows('cases_items')): ?>
                    <?php while (have_rows('cases_items')): the_row();
                        $preview = get_sub_field('case_preview');
                        $content = get_sub_field('case_full');
                        $btn_label = trim((string) get_sub_field('case_button_label'));
                        if ($btn_label === '') { $btn_label = $button_default_label; }
                        
                    ?>
                        <div class="swiper-slide service-cases__card">
                            <div class="service-case">
                                <div class="service-case__text">
                                    <?= $preview ? wp_kses_post($preview) : ''; ?>
                                </div>
                                <button class="np-button service-case__button open-modal-button" data-open-modal-with-id="modal-text"><?= esc_html($btn_label); ?></button>
                                <div class="service-case__content" hidden>
                                    <?= $content ? wp_kses_post($content) : ''; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="service-cases__pagination swiper-pagination"></div>
        </div>
    </div>
</section>