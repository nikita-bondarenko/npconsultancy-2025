<!DOCTYPE html>
<html <?= language_attributes(); ?>>

<head>
    <meta charset="<?= bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>

<body <?= !is_front_page() ? "class='is-gray'" : ""; ?>>
    <div class="site-wrapper">
        <header class="site-header <?= is_front_page() ? 'site-header--homepage' : '';  ?>">
            <div class="site-header__container container">
                <div class="site-header__body">
                    <button type="button" class="site-header__burger burger">
                        <span class="burger__line"></span>
                    </button>
                    <a href="<?= home_url('/'); ?>" class="site-header__logo">
                        <?php
                        $logo = get_theme_mod('custom_logo') ? get_image_data(get_theme_mod('custom_logo')) : null;

                        if ($logo) { ?>
                            <div class="site-header__logo-ibg ibg">
                                <img width="131" height="32" src="<?= $logo['url']; ?>" alt="<?= $logo['alt']; ?>" title="<?= $logo['title']; ?>" />
                            </div>
                        <?php }
                        ?>
                    </a>
                    <nav class="site-header__menu menu">
                        <p class="menu__title">Меню</p>
                        <ul class="menu__list">
                            <?php
                            wp_nav_menu([
                                'theme_location'  => 'header_menu',
                                'container'       => false,
                                'items_wrap'      => '%3$s',
                                'depth'           => 0,
                                'walker'          => new Crypto_Header_Walker(),
                            ]);
                            ?>
                        </ul>
                    </nav>
                    <?php
                    $header_support_button = get_field('header_support_button', 'option');

                    if ($header_support_button) { ?>
                        <a href="<?= $header_support_button['url']; ?>" class="site-header__support"><?= $header_support_button['title']; ?></a>
                    <?php } ?>
                    <div class="site-header__buttons">
                        <?php
                        $header_sign_in = get_field('header_sign_in', 'option');

                        if ($header_sign_in) { ?>
                            <a href="<?= $header_sign_in['url']; ?>" class="site-header__sign-in"><?= $header_sign_in['title']; ?></a>
                        <?php } ?>
                        <?php
                        $header_sign_up = get_field('header_sign_up', 'option');

                        if ($header_sign_up) { ?>
                            <a href="<?= $header_sign_up['url']; ?>" class="site-header__sign-up crypto-button"><?= $header_sign_up['title']; ?></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </header>