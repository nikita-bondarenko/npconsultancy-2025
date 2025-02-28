<section class="hero-homepage">
    <div class="container">
        <div class="hero-homepage__body">
            <h1 class="hero-homepage__title h1"><?= the_field('hero_title'); ?></h1>
            <?php
            $hero_text = get_field('hero_text');

            if ($hero_text) { ?>
                <p class="hero-homepage__text p-body">
                    <?= $hero_text; ?>
                </p>
            <?php } ?>
            <?php $hero_button = get_field('hero_button'); ?>
            <a href="<?= $hero_button['url']; ?>" class="hero-homepage__button crypto-button crypto-button--big"><?= $hero_button['title']; ?></a>
        </div>
    </div>
    <?php
    $hero_marquee = array_merge(get_field('hero_marquee'), get_field('hero_marquee'));
    
    if ($hero_marquee) { ?>
        <div class="hero-homepage__marquee marquee-tabs">
            <div class="marquee-tabs__content">
                <?php foreach ($hero_marquee as $item) { ?>
                    <div class="marquee-tabs__tab">
                        <div class="marquee-tabs__tab-text"><?= $item['left_text']; ?></div>
                        <div class="marquee-tabs__tab-icon">
                            <img src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/swap.svg" alt="Swap icon" title="Swap" />
                        </div>
                        <div class="marquee-tabs__tab-text"><?= $item['right_text']; ?></div>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</section>