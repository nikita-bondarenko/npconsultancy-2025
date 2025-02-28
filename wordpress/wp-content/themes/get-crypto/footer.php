<footer class="site-footer">
    <div class="container">
        <div class="site-footer__body">
            <div class="site-footer__column">
                <p class="site-footer__column-title"><?= the_field('footer_menu_title', 'option'); ?></p>
                <ul class="site-footer__list">
                    <?php
                    wp_nav_menu([
                        'theme_location'  => 'footer_menu',
                        'container'       => false,
                        'items_wrap'      => '%3$s',
                        'depth'           => 0,
                        'walker'          => new Crypto_Footer_Walker(),
                    ]);
                    ?>
                </ul>
            </div>
            <?php
            $socials = get_field('socials', 'option');

            if ($socials) { ?>
                <div class="site-footer__column">
                    <p class="site-footer__column-title"><?= the_field('footer_socials_title', 'option'); ?></p>
                    <ul class="site-footer__list">
                        <?php foreach ($socials as $social) {
                            $social_icon = get_image_data($social['icon']);
                        ?>
                            <li class="site-footer__list-item">
                                <a href="<?= $social['link']['url']; ?>" class="site-footer__link">
                                    <span class="site-footer__link-icon">
                                        <img width="20" height="20" src="<?= $social_icon['url']; ?>" alt="<?= $social_icon['alt']; ?>" title="<?= $social_icon['title']; ?>" />
                                    </span>
                                    <?= $social['link']['title']; ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
            <div class="site-footer__column">
                <p class="site-footer__column-title site-footer__column-title--copyright">© GetCrypto, <?= date('Y'); ?></p>
                <ul class="site-footer__list">
                    <?php
                    wp_nav_menu([
                        'theme_location'  => 'terms_menu',
                        'container'       => false,
                        'items_wrap'      => '%3$s',
                        'depth'           => 0,
                        'walker'          => new Crypto_Footer_Walker(),
                    ]);
                    ?>
                </ul>
            </div>
        </div>
        <button type="button" class="site-footer__scroll-top scroll-top">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                <path
                    d="M5.71967 0.21967C6.01256 -0.0732233 6.48744 -0.0732233 6.78033 0.21967L11.7803 5.21967C12.0732 5.51256 12.0732 5.98744 11.7803 6.28033C11.4874 6.57322 11.0126 6.57322 10.7197 6.28033L7 2.56066V10.75C7 11.1642 6.66421 11.5 6.25 11.5C5.83579 11.5 5.5 11.1642 5.5 10.75V2.56066L1.78033 6.28033C1.48744 6.57322 1.01256 6.57322 0.71967 6.28033C0.426777 5.98744 0.426777 5.51256 0.71967 5.21967L5.71967 0.21967Z"
                    fill="currentColor" />
            </svg>
        </button>
    </div>
</footer>
</div>
<?php wp_footer(); ?>
</body>

</html>