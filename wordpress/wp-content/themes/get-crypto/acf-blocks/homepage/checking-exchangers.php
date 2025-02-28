<section class="checking-exchangers">
    <div class="container">
        <div class="checking-exchangers__header section-header">
            <?php
            $checking_exchangers_icon = get_field('checking_exchangers_icon') ? get_image_data(get_field('checking_exchangers_icon')) : null;

            if ($checking_exchangers_icon) { ?>
                <div class="checking-exchangers__header-icon section-header__icon colored-icon colored-icon--<?= the_field('checking_exchangers_icon_bg'); ?>">
                    <img width="24" height="24" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= $checking_exchangers_icon['url']; ?>" alt="<?= $checking_exchangers_icon['alt']; ?>" title="<?= $checking_exchangers_icon['title']; ?>" />
                </div>
            <?php } ?>
            <h2 class="checking-exchangers__title section-header__title h2"><?= the_field('checking_exchangers_title'); ?></h2>
        </div>
        <div class="checking-exchangers__body">
            <div class="checking-exchangers__block">
                <div class="checking-exchangers__block-content">
                    <h3 class="checking-exchangers__block-title h3"><?= the_field('checking_exchangers_first_title'); ?></h3>
                    <?php
                    $checking_exchangers_first_text = get_field('checking_exchangers_first_text');

                    if ($checking_exchangers_first_text) { ?>
                        <p class="checking-exchangers__block-text p-body"><?= $checking_exchangers_first_text; ?></p>
                    <?php } ?>
                </div>
                <div class="checking-exchangers__block-image">
                    <div class="checking-exchangers__block-image-ibg ibg">
                        <picture>
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/reviews-mobile.png" media="(max-width: 767px)">
                            <img width="690" height="411" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/reviews.png" alt="Reviews image" title="Reviews image" />
                        </picture>
                    </div>
                </div>
            </div>
            <div class="checking-exchangers__block">
                <div class="checking-exchangers__block-content">
                    <h3 class="checking-exchangers__block-title h3"><?= the_field('checking_exchangers_second_title'); ?></h3>
                    <?php
                    $checking_exchangers_second_text = get_field('checking_exchangers_second_text');

                    if ($checking_exchangers_second_text) { ?>
                        <p class="checking-exchangers__block-text p-body"><?= $checking_exchangers_second_text; ?></p>
                    <?php } ?>
                </div>
                <div class="checking-exchangers__block-image">
                    <div class="checking-exchangers__block-image-ibg ibg">
                        <picture>
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/legality-mobile.png" media="(max-width: 767px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/legality-tablet.png" media="(max-width: 991px)" />
                            <img width="690" height="411" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/legality.png" alt="Legality image" title="Legality image" />
                        </picture>
                    </div>
                </div>
            </div>
            <div class="checking-exchangers__block checking-exchangers__block--row">
                <div class="checking-exchangers__block-content checking-exchangers__block-content--in-row">
                    <h3 class="checking-exchangers__block-title h3"><?= the_field('checking_exchangers_third_title'); ?></h3>
                    <?php
                    $checking_exchangers_third_text = get_field('checking_exchangers_third_text');

                    if ($checking_exchangers_third_text) { ?>
                        <p class="checking-exchangers__block-text p-body"><?= $checking_exchangers_third_text; ?></p>
                    <?php } ?>
                </div>
                <div class="checking-exchangers__block-image checking-exchangers__block-image--big">
                    <div class="checking-exchangers__block-image-ibg checking-exchangers__block-image-ibg--big ibg">
                        <picture>
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/history-mobile.png" media="(max-width: 767px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/history-tablet.png" media="(max-width: 991px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/history-1280.png" media="(max-width: 1439px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/history-1440.png" media="(max-width: 1919px)" />
                            <img width="690" height="411" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/checking-exchangers/history.png" alt="History image" title="History image" />
                        </picture>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>