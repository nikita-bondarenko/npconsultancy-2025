<section class="advantages">
    <div class="container">
        <div class="advantages__header section-header">
            <?php
            $advantages_icon = get_field('advantages_icon') ? get_image_data(get_field('advantages_icon')) : null;

            if ($advantages_icon) { ?>
                <div class="advantages__header-icon section-header__icon colored-icon colored-icon--<?= the_field('advantages_icon_bg'); ?>">
                    <img width="24" height="24" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= $advantages_icon['url']; ?>" alt="<?= $advantages_icon['alt']; ?>" title="<?= $advantages_icon['title']; ?>" />
                </div>
            <?php } ?>
            <h2 class="advantages__title section-header__title h2"><?= the_field('advantages_title'); ?></h2>
        </div>
        <ul class="advantages__list">
            <li class="advantages__item advantages__item--big">
                <div class="advantages__item-content advantages__item-content--in-big">
                    <h3 class="advantages__item-title h3"><?= the_field('advantages_first_title'); ?></h3>
                    <?php
                    $advantages_first_text = get_field('advantages_first_text');

                    if ($advantages_first_text) { ?>
                        <p class="advantages__item-text p-body">
                            <?= $advantages_first_text; ?>
                        </p>
                    <?php } ?>
                    <?php
                    $advantages_first_button = get_field('advantages_first_button');

                    if ($advantages_first_button) { ?>
                        <a href="<?= $advantages_first_button['url']; ?>" class="advantages__item-button crypto-button crypto-button--white crypto-button--big"> <?= $advantages_first_button['title']; ?> </a>
                    <?php } ?>
                </div>
                <div class="advantages__item-image advantages__item-image--in-big">
                    <div class="advantages__item-image-ibg advantages__item-image-ibg--in-big ibg">
                        <picture>
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/01-mobile.png" media="(max-width: 479px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/01-tablet.png" media="(max-width: 991px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/01-1440.png" media="(max-width: 1919px)" />
                            <img width="622" height="560" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/01.png" alt="Illustration" title="Illustration" />
                        </picture>
                    </div>
                </div>
            </li>
            <li class="advantages__item">
                <div class="advantages__item-content">
                    <h3 class="advantages__item-title h3">
                        <?= the_field('advantages_second_title'); ?>
                    </h3>
                    <?php
                    $advantages_second_text = get_field('advantages_second_text');

                    if ($advantages_second_text) { ?>
                        <p class="advantages__item-text p-body">
                            <?= $advantages_second_text; ?>
                        </p>
                    <?php } ?>
                </div>
                <div class="advantages__item-image">
                    <div class="advantages__item-image-ibg ibg">
                        <picture>
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/02-mobile.png" media="(max-width: 479px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/02-tablet.png" media="(max-width: 991px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/02-1280.png" media="(max-width: 1439px)" />
                            <img width="622" height="369" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/02.png" alt="Illustration" title="Illustration" />
                        </picture>
                    </div>
                </div>
            </li>
            <li class="advantages__item advantages__item--sky">
                <div class="advantages__item-content">
                    <h3 class="advantages__item-title h3">
                        <?= the_field('advantages_third_title'); ?>
                    </h3>
                    <?php
                    $advantages_third_text = get_field('advantages_third_text');

                    if ($advantages_third_text) { ?>
                        <p class="advantages__item-text p-body">
                            <?= $advantages_third_text; ?>
                        </p>
                    <?php } ?>
                </div>
                <div class="advantages__item-image">
                    <div class="advantages__item-image-ibg ibg">
                        <picture>
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/03-mobile.png" media="(max-width: 479px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/03-tablet.png" media="(max-width: 991px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/03-1280.png" media="(max-width: 1439px)" />
                            <img width="622" height="369" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/03.png" alt="Illustration" title="Illustration" />
                        </picture>
                    </div>
                </div>
            </li>
            <li class="advantages__item advantages__item--green">
                <div class="advantages__item-content">
                    <h3 class="advantages__item-title h3">
                        <?= the_field('advantages_fourth_title'); ?>
                    </h3>
                    <?php
                    $advantages_fourth_text = get_field('advantages_fourth_text');

                    if ($advantages_fourth_text) { ?>
                        <p class="advantages__item-text p-body">
                            <?= $advantages_fourth_text; ?>
                        </p>
                    <?php } ?>
                </div>
                <div class="advantages__item-image">
                    <div class="advantages__item-image-ibg ibg">
                        <picture>
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/04-mobile.png" media="(max-width: 479px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/04-tablet.png" media="(max-width: 991px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/04-1280.png" media="(max-width: 1439px)" />
                            <img width="622" height="369" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/04.png" alt="Illustration" title="Illustration" />
                        </picture>
                    </div>
                </div>
            </li>
            <li class="advantages__item">
                <div class="advantages__item-content">
                    <h3 class="advantages__item-title h3">
                        <?= the_field('advantages_fifth_title'); ?>
                    </h3>
                    <?php
                    $advantages_fifth_text = get_field('advantages_fifth_text');

                    if ($advantages_fifth_text) { ?>
                        <p class="advantages__item-text p-body">
                            <?= $advantages_fifth_text; ?>
                        </p>
                    <?php } ?>
                </div>
                <div class="advantages__item-image">
                    <div class="advantages__item-image-ibg ibg">
                        <picture>
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/05-mobile.png" media="(max-width: 479px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/05-tablet.png" media="(max-width: 991px)" />
                            <source srcset="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/05-1280.png" media="(max-width: 1439px)" />
                            <img width="622" height="369" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/advantages/05.png" alt="Illustration" title="Illustration" />
                        </picture>
                    </div>
                </div>
            </li>
        </ul>
        <?php
        $advantages_button = get_field('advantages_button');

        if ($advantages_button) { ?>
            <a href="<?= $advantages_button['url']; ?>" class="advantages__button crypto-button crypto-button--gray crypto-button--big"><?= $advantages_button['title']; ?></a>
        <?php } ?>
    </div>
</section>