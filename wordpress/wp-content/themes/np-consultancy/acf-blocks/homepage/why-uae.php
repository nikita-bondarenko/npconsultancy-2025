<section id="why-uae" class="why-uae">
    <div class="container">
        <div class="why-uae__top">
            <?php $title = get_field('why_uae_title') ?: 'Почему ОАЭ'; ?>
            <h2 class="why-uae__title"><?php echo esc_html($title); ?></h2>
            <div class="why-uae__arrows">
                <button type="button" class="why-uae__arrow arrow arrow--prev">
                    <svg width="29" height="52" viewBox="0 0 29 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M7.70853e-07 26C8.71951e-07 23.6871 1.43977 22.2553 2.95593 20.7497L22.65 1.08916C24.1025 -0.363055 26.4581 -0.363055 27.9106 1.08916C29.3631 2.53885 29.3631 4.8898 27.9106 6.33942L8.21913 26L27.9106 45.6606C29.3631 47.1103 29.3631 49.4612 27.9106 50.9108C26.4581 52.3631 24.1025 52.3631 22.65 50.9108L2.95593 31.2502C1.43984 29.7447 6.69754e-07 28.3129 7.70853e-07 26Z"
                            fill="currentColor" />
                    </svg>
                </button>
                <button type="button" class="why-uae__arrow arrow arrow--next">
                    <svg width="29" height="52" viewBox="0 0 29 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M7.70853e-07 26C8.71951e-07 23.6871 1.43977 22.2553 2.95593 20.7497L22.65 1.08916C24.1025 -0.363055 26.4581 -0.363055 27.9106 1.08916C29.3631 2.53885 29.3631 4.8898 27.9106 6.33942L8.21913 26L27.9106 45.6606C29.3631 47.1103 29.3631 49.4612 27.9106 50.9108C26.4581 52.3631 24.1025 52.3631 22.65 50.9108L2.95593 31.2502C1.43984 29.7447 6.69754e-07 28.3129 7.70853e-07 26Z"
                            fill="currentColor" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="why-uae__slider swiper">
            <div class="why-uae__slider-wrapper swiper-wrapper">
                <?php if (have_rows('why_uae_slides')): ?>
                    <?php while (have_rows('why_uae_slides')):
                        the_row(); ?>
                        <?php
                        $slide_image = get_sub_field('slide_image'); // url
                        $title_main = get_sub_field('slide_title_main');
                        $title = preg_replace('/<br\s*\/?>/i', "\n", $title_main);
                        $text = get_sub_field('slide_text'); // wysiwyg
                        ?>
                        <div class="why-uae-card swiper-slide">
                            <div class="why-uae-card__image">
                                <picture>
                                    <?php if ($slide_image): ?>
                                        <img width="570" height="300" loading="lazy" src="<?php echo esc_url($slide_image); ?>"
                                            alt="<?php echo esc_attr(trim($title_main . ' ' . $title_second)); ?>" />
                                    <?php else: ?>
                                        <img width="570" height="300" loading="lazy" src="/assets/images/why-uae/01.png"
                                            alt="Почему ОАЭ" />
                                    <?php endif; ?>
                                </picture>
                            </div>
                            <div class="why-uae-card__content">
                                    <h3 class="why-uae-card__title">
                                        <?php echo nl2br(esc_html($title)); ?>
                                    </h3>
                                <?php if ($text): ?>
                                    <div class="why-uae-card__text"><?php echo wp_kses_post($text); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="why-uae__slider-pagination swiper-pagination"></div>
        </div>
    </div>
</section>