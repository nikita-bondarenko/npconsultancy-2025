  <section id="feedbacks-section" class="feedbacks  section_indent">
            <div class="container">
                <div class="feedbacks__top">
                    <?php $title = get_field('feedbacks_title') ?: 'Отзывы'; ?>
                    <h2 class="feedbacks__title title-section"><?php echo esc_html($title); ?></h2>
                    <div class="feedbacks__arrows">
                        <button type="button" class="feedbacks__arrow arrow arrow--prev">
                            <svg width="29" height="52" viewBox="0 0 29 52" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M7.70853e-07 26C8.71951e-07 23.6871 1.43977 22.2553 2.95593 20.7497L22.65 1.08916C24.1025 -0.363055 26.4581 -0.363055 27.9106 1.08916C29.3631 2.53885 29.3631 4.8898 27.9106 6.33942L8.21913 26L27.9106 45.6606C29.3631 47.1103 29.3631 49.4612 27.9106 50.9108C26.4581 52.3631 24.1025 52.3631 22.65 50.9108L2.95593 31.2502C1.43984 29.7447 6.69754e-07 28.3129 7.70853e-07 26Z"
                                    fill="currentColor" />
                            </svg>
                        </button>
                        <button type="button" class="feedbacks__arrow arrow arrow--next">
                            <svg width="29" height="52" viewBox="0 0 29 52" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M7.70853e-07 26C8.71951e-07 23.6871 1.43977 22.2553 2.95593 20.7497L22.65 1.08916C24.1025 -0.363055 26.4581 -0.363055 27.9106 1.08916C29.3631 2.53885 29.3631 4.8898 27.9106 6.33942L8.21913 26L27.9106 45.6606C29.3631 47.1103 29.3631 49.4612 27.9106 50.9108C26.4581 52.3631 24.1025 52.3631 22.65 50.9108L2.95593 31.2502C1.43984 29.7447 6.69754e-07 28.3129 7.70853e-07 26Z"
                                    fill="currentColor" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="swiper feedbacks__swiper">

                    <div class="swiper-wrapper">
                        <?php if (have_rows('feedbacks_items')): ?>
                            <?php while (have_rows('feedbacks_items')): the_row(); ?>
                                <?php 
                                $text = get_sub_field('item_text');
                                $client = get_sub_field('item_client');
                                ?>
                                <div class="swiper-slide feedbacks__card">
                                    <div class="feedback">
                                        <div class="feedback__text">
                                            <?php if ($text) { echo wp_kses_post($text); } ?>
                                        </div>
                                        <?php if ($client): ?>
                                            <h3 class="feedback__client"><?php echo esc_html($client); ?></h3>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                    <div class="feedbacks__pagination swiper-pagination"></div>

                </div>
            </div>
        </section>