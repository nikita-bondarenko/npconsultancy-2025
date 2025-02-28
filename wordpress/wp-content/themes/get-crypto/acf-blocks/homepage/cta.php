<section class="cta">
    <div class="container">
        <div class="cta__body cta__body--<?= the_field('cta_color'); ?>">
            <div class="cta__content">
                <?php
                $cta_icon = get_field('cta_icon') ? get_image_data(get_field('cta_icon')) : null;

                if ($cta_icon) { ?>
                    <div class="cta__icon colored-icon colored-icon--<?= the_field('cta_icon_bg'); ?>">
                        <img width="24" height="24" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= $cta_icon['url']; ?>" alt="<?= $cta_icon['alt']; ?>" title="<?= $cta_icon['title']; ?>" />
                    </div>
                <?php } ?>
                <h2 class="cta__title h2"><?= the_field('cta_title'); ?></h2>
                <?php
                if (get_field('cta_text')) { ?>
                    <div class="cta__text p-body">
                        <?= the_field('cta_text'); ?>
                    </div>
                <?php } ?>
                <?php
                $cta_button = get_field('cta_button');

                if ($cta_button) { ?>
                    <a href="<?= $cta_button['url']; ?>" class="cta__button crypto-button crypto-button--big"><?= $cta_button['title']; ?></a>
                <?php } ?>
            </div>
        </div>
    </div>
</section>