<section class="pay-comfortably">
    <div class="container">
        <div class="pay-comfortably__body">
            <div class="pay-comfortably__type pay-comfortably__type--alfa">
                <img width="96" height="96" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/alfa.svg" alt="Alfa bank" title="Alfa bank" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--ozon">
                <img width="48" height="48" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/ozon.svg" alt="Ozon bank" title="Ozon bank" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--sber">
                <img width="80" height="80" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/sber.svg" alt="Sber" title="Sber" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--tbank">
                <img width="90" height="90" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/tbank.svg" alt="T-bank" title="T-bank" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--vtb">
                <img width="48" height="48" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/vtb.svg" alt="VTB" title="VTB" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--tochka">
                <img width="56" height="56" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/tochka.svg" alt="Tochka" title="Tochka" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--usdt">
                <img width="48" height="48" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/usdt.svg" alt="Usdt" title="Usdt" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--open">
                <img width="96" height="96" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/open.svg" alt="Open bank" title="Open bank" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--pochta">
                <img width="72" height="72" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/pochta.svg" alt="Pochta bank" title="Pochta bank" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--sovcom">
                <img width="96" height="96" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/sovcom.svg" alt="Sovcom bank" title="Sovcom bank" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--euro">
                <img width="48" height="48" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/euro.svg" alt="Euro" title="Euro" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--raiffeisen">
                <img width="72" height="72" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/raiffeisen.svg" alt="Raiffeisen bank" title="Raiffeisen bank" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--usd">
                <img width="48" height="48" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/usd.svg" alt="Usd" title="Usd" />
            </div>
            <div class="pay-comfortably__type pay-comfortably__type--rnkb">
                <img width="72" height="72" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= CRYPTO_THEME_URI; ?>/assets/images/homepage/pay-comfortably/rnkb.svg" alt="Rnkb" title="Rnkb" />
            </div>
            <h2 class="pay-comfortably__title"><?= the_field('pay_comfortably_title'); ?></h2>
            <?php
            $pay_comfortably_text = get_field('pay_comfortably_text');

            if ($pay_comfortably_text) { ?>
                <p class="pay-comfortably__text p-body">
                    <?= $pay_comfortably_text; ?>
                </p>
            <?php } ?>
        </div>
    </div>
</section>