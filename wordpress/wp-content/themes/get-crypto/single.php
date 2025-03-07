<?php

get_header();

$previous_article = get_previous_post(true);
$next_article = get_next_post(true);
$article_tags = get_the_tags();
$article_categories = wp_get_post_categories(get_the_ID());
$article_headings = get_article_headings(get_the_content());
$faq = get_field('faq');

?>

<main class="site-page site-page--article">
    <div class="article">
        <div class="article__container container">
            <?= crypto_breadcrumbs('article__breadcrumbs'); ?>
            <div class="article__body">
                <div class="article__left">
                    <?php if ($article_headings) { ?>
                        <aside class="article-navigation">
                            <ul class="article-navigation__list">
                                <?php foreach ($article_headings as $heading) { ?>
                                    <li class="article-navigation__item">
                                        <a data-anchor href="#<?= $heading['slug']; ?>" rel="nofollow" class="article-navigation__link">
                                            <?= $heading['title']; ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </aside>
                    <?php } ?>
                    <?php
                    $socials = get_field('socials', 'option');
                    $socials_sidebar_enable = get_field('socials_sidebar_enable', 'option');
                    $socials_sidebar_title = get_field('socials_sidebar_title', 'option');

                    if ($socials && $socials_sidebar_enable) { ?>
                        <aside class="socials-sidebar">
                            <p class="socials-sidebar__title"><?= $socials_sidebar_title; ?></p>
                            <ul class="socials-sidebar__list">
                                <?php foreach ($socials as $social) {
                                    $social_icon = get_image_data($social['icon']);
                                ?>
                                    <li class="socials-sidebar__list-item">
                                        <a href="<?= $social['link']['url']; ?>" class="socials-sidebar__link">
                                            <span class="socials-sidebar__link-icon">
                                                <img width="20" height="20" src="<?= $social_icon['url']; ?>" alt="<?= $social_icon['alt']; ?>" title="<?= $social_icon['title']; ?>" />
                                            </span>
                                            <?= $social['link']['title']; ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </aside>
                    <?php } ?>
                </div>
                <div class="article__center">
                    <article class="article__content">
                        <header class="article__header">
                            <div class="article__header-top">
                                <div class="article__author">
                                    <span class="article__author-icon">
                                        <img src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/user-black.svg" alt="User icon" title="User icon" />
                                    </span>
                                    <?= the_field('author'); ?>
                                </div>
                                <?php if ($article_tags) { ?>
                                    <ul class="article__tags tags">
                                        <?php foreach ($article_tags as $tag) { ?>
                                            <li class="tags__item tags__item--black-text tags__item--<?= the_field('color', $tag); ?>"><?= $tag->name; ?></li>
                                        <?php } ?>
                                    </ul>
                                <?php } ?>
                            </div>
                            <div class="article__header-content">
                                <div class="article__info">
                                    <div class="article__time">
                                        <span class="article__time-icon">
                                            <img src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/timer.svg" alt="Timer icon" title="Timer icon" />
                                        </span>
                                        <?= "~" . get_field('reading_time'); ?>
                                    </div>
                                    <time datetime="<?= get_the_date('Y-m-d') ?>" class="article__info-item article__info-item--date"><?= get_the_date('d F Y'); ?></time>
                                    <div class="article__info-item article__info-item--views">
                                        <span class="article__info-item-icon">
                                            <img src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/eye-gray.svg" alt="Eye icon" title="Eye icon" />
                                        </span>
                                        <?= the_field('views'); ?>
                                    </div>
                                </div>
                                <h1 id="<?= sanitize_title(get_the_title()); ?>" class="article__title h3">
                                    <?= the_title(); ?>
                                </h1>
                                <?php
                                $article_header_text = get_field('article_header_text');

                                if ($article_header_text) { ?>
                                    <div class="article__header-text content-block">
                                        <?= $article_header_text; ?>
                                    </div>
                                <?php }
                                ?>
                            </div>
                        </header>
                        <?= the_content(); ?>
                        <?php if ($faq) { ?>
                            <div class="article-block article-faq" itemscope itemtype="https://schema.org/FAQPage">
                                <h2 class="article-faq__title h3">F.A.Q.</h2>
                                <ul data-accordion class="article-faq__list">
                                    <?php foreach ($faq as $faq_item) { ?>
                                        <li data-fold class="article-faq__item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <div data-fold-btn class="article-faq__item-button">
                                                <h2 id="<?= sanitize_title($faq_item['question']); ?>" class="article-faq__item-question" itemprop="name">
                                                    <?= $faq_item['question']; ?>
                                                </h2>
                                                <span class="article-faq__item-arrow">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            fill-rule="evenodd"
                                                            clip-rule="evenodd"
                                                            d="M5.36321 8.36358C5.71469 8.01211 6.28453 8.01211 6.63601 8.36358L11.9996 13.7272L17.3632 8.36358C17.7147 8.01211 18.2845 8.01211 18.636 8.36358C18.9875 8.71505 18.9875 9.2849 18.636 9.63637L12.636 15.6364C12.2845 15.9878 11.7147 15.9878 11.3632 15.6364L5.36321 9.63637C5.01174 9.2849 5.01174 8.71505 5.36321 8.36358Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                            </div>
                                            <div
                                                data-fold-content
                                                class="article-faq__item-wrapper"
                                                itemscope
                                                itemprop="acceptedAnswer"
                                                itemtype="https://schema.org/Answer">
                                                <div class="article-faq__item-content content-block" itemprop="text">
                                                    <?= $faq_item['answer']; ?>
                                                </div>
                                            </div>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>
                    </article>
                    <?php
                    $article_footer_title = get_field('article_footer_title');
                    $article_footer_text = get_field('article_footer_text');
                    $article_footer_button = get_field('article_footer_button');
                    ?>
                    <footer class="article__footer article-block">
                        <?php if ($article_footer_title) { ?>
                            <h2 class="article__footer-title h3"><?= $article_footer_title ?></h2>
                        <?php } ?>
                        <?php if ($article_footer_text) { ?>
                            <div class="article__footer-text content-block">
                                <?= $article_footer_text; ?>
                            </div>
                        <?php } ?>
                        <?php if ($article_footer_button) { ?>
                            <a href="<?= $article_footer_button['url']; ?>" class="article__footer-button crypto-button"><?= $article_footer_button['title']; ?></a>
                        <?php } ?>
                        <div class="article__share">
                            <p class="article__share-title">Поделиться</p>
                            <ul class="article__share-list">
                                <li class="article__share-item">
                                    <a target="_blank" rel="nofollow" href="https://t.me/share/url?url=<?= get_permalink(); ?>&text=Посмотрите эту интересную статью!" class="article__share-link">
                                        <span class="article__share-icon">
                                            <img src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/telegram.svg" alt="Telegram icon" title="Telegram icon" />
                                        </span>
                                        Telegram
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <?php if ($next_article || $previous_article) { ?>
                            <div class="article__navigation">
                                <?php if ($previous_article) { ?>
                                    <article class="article__navigation-item">
                                        <a href="<?= get_permalink($previous_article->ID); ?>" class="article__navigation-link article__navigation-link--prev">
                                            <span class="article__navigation-link-icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        fill-rule="evenodd"
                                                        clip-rule="evenodd"
                                                        d="M12.6365 5.36321C12.988 5.71469 12.988 6.28453 12.6365 6.63601L8.17289 11.0996H18.0001C18.4972 11.0996 18.9001 11.5026 18.9001 11.9996C18.9001 12.4967 18.4972 12.8996 18.0001 12.8996H8.17289L12.6365 17.3632C12.988 17.7147 12.988 18.2845 12.6365 18.636C12.285 18.9875 11.7152 18.9875 11.3637 18.636L5.3637 12.636C5.01223 12.2845 5.01223 11.7147 5.3637 11.3632L11.3637 5.36321C11.7152 5.01174 12.285 5.01174 12.6365 5.36321Z"
                                                        fill="currentColor" />
                                                </svg>
                                            </span>
                                            Предыдущая статья
                                        </a>
                                        <h3 class="article__navigation-item-title"> <?= $previous_article->post_title; ?></h3>
                                    </article>
                                <?php } ?>
                                <?php if ($next_article) { ?>
                                    <article class="article__navigation-item">
                                        <a href="<?= get_permalink($next_article->ID); ?>" class="article__navigation-link article__navigation-link--next">
                                            Следующая статья
                                            <span class="article__navigation-link-icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        fill-rule="evenodd"
                                                        clip-rule="evenodd"
                                                        d="M11.3636 5.3637C11.7151 5.01223 12.2849 5.01223 12.6364 5.3637L18.6364 11.3637C18.9878 11.7152 18.9878 12.285 18.6364 12.6365L12.6364 18.6365C12.2849 18.988 11.7151 18.988 11.3636 18.6365C11.0121 18.285 11.0121 17.7152 11.3636 17.3637L15.8272 12.9001H5.99998C5.50292 12.9001 5.09998 12.4972 5.09998 12.0001C5.09998 11.503 5.50292 11.1001 5.99998 11.1001H15.8272L11.3636 6.63649C11.0121 6.28502 11.0121 5.71517 11.3636 5.3637Z"
                                                        fill="currentColor" />
                                                </svg>
                                            </span>
                                        </a>
                                        <h3 class="article__navigation-item-title article__navigation-item-title--next">
                                            <?= $next_article->post_title; ?>
                                        </h3>
                                    </article>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </footer>
                    <?php
                    $article_first_category = $article_categories ? $article_categories[0] : null;
                    if ($article_first_category) {
                        $args = [
                            'post_type'      => 'post',
                            'cat' => $article_first_category,
                            "post__not_in"   => [get_the_ID()],
                            'posts_per_page' => 2
                        ];
                        $other_articles_query = new WP_Query($args);

                        if ($other_articles_query->have_posts()) { ?>
                            <div class="article-block other-articles">
                                <h2 class="other-articles__title h4"><?= the_field('other_articles_title', 'option'); ?></h2>
                                <ul class="other-articles__list">
                                    <?php while ($other_articles_query->have_posts()) {
                                        $other_articles_query->the_post();
                                        $article_tags = get_the_tags();
                                        $article_thumbnail = has_post_thumbnail() ? get_image_data(get_post_thumbnail_id(), 'medium_large') : null;
                                    ?>
                                        <li class="other-articles__item">
                                            <article class="article-card">
                                                <a href="<?= the_permalink(); ?>" class="article-card__link">
                                                    <?php if ($article_thumbnail) { ?>
                                                        <div class="article-card__thumbnail">
                                                            <div class="article-card__thumbnail-ibg article-card__thumbnail-ibg--other-article ibg">
                                                                <img
                                                                    width="462"
                                                                    height="228"
                                                                    src="<?= $article_thumbnail['url']; ?>"
                                                                    alt="<?= $article_thumbnail['alt']; ?>"
                                                                    title="<?= $article_thumbnail['title']; ?>" />
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                    <div class="article-card__body">
                                                        <?php if ($article_tags) { ?>
                                                            <ul class="article-card__tags tags">
                                                                <?php foreach ($article_tags as $tag) { ?>
                                                                    <li class="tags__item tags__item--<?= the_field('color', $tag); ?>"><?= $tag->name; ?></li>
                                                                <?php } ?>
                                                            </ul>
                                                        <?php } ?>
                                                        <h2 class="article-card__title h4">
                                                            <?= the_title(); ?>
                                                        </h2>
                                                        <p class="article-card__excerpt">
                                                            <?= crypto_get_excerpt(["text" => get_the_excerpt(), "maxchar" => 178, "autop" => false, "save_tags" => ""]); ?>
                                                        </p>
                                                        <div class="article-card__info">
                                                            <ul class="article-card__timestamp">
                                                                <li class="article-card__timestamp-item">
                                                                    <time datetime="<?= get_the_date('Y-m-d') ?>"><?= get_the_date('d F Y'); ?></time>
                                                                </li>
                                                                <li class="article-card__timestamp-item"><?= "~" . get_field('reading_time'); ?></li>
                                                            </ul>
                                                            <ul class="article-card__stats">
                                                                <li class="article-card__stats-item">
                                                                    <span class="article-card__stats-item-icon">
                                                                        <img
                                                                            width="20"
                                                                            height="20"
                                                                            src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/like.svg"
                                                                            alt="Like icon"
                                                                            title="Like icon" />
                                                                    </span>
                                                                    <?= the_field('likes'); ?>
                                                                </li>
                                                                <li class="article-card__stats-item">
                                                                    <span class="article-card__stats-item-icon">
                                                                        <img
                                                                            width="20"
                                                                            height="20"
                                                                            src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/eye-gray.svg"
                                                                            alt="Eye icon"
                                                                            title="Eye icon" />
                                                                    </span>
                                                                    <?= the_field('views'); ?>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </a>
                                            </article>
                                        </li>
                                    <?php }
                                    wp_reset_postdata(); ?>
                                </ul>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
                <div class="article__right">
                    <aside class="article-cta">
                        <p class="article-cta__text">
                            <?= the_field('article_sidebar_cta_title', 'option'); ?>
                            <span class="article-cta__logo">
                                <span class="article-cta__logo-ibg ibg">
                                    <img src="<?= CRYPTO_THEME_URI; ?>/assets/images/logo.svg" alt="Get Crypto Logo" title="Get Crypto Logo" />
                                </span>
                            </span>
                        </p>
                        <?php $article_sidebar_cta_link = get_field('article_sidebar_cta_link', 'option'); ?>
                        <a href="<?= $article_sidebar_cta_link['url']; ?>" class="article-cta__button crypto-button"><?= $article_sidebar_cta_link['title']; ?></a>
                    </aside>
                    <?php if ($faq) { ?>
                        <aside class="article-navigation article-navigation--faq">
                            <p class="article-navigation__title">FAQ</p>
                            <ul class="article-navigation__list">
                                <?php foreach ($faq as $faq_item) { ?>
                                    <li class="article-navigation__item">
                                        <a
                                            data-anchor
                                            href="#<?= sanitize_title($faq_item['question']); ?>"
                                            rel="nofollow"
                                            class="article-navigation__link article-navigation__link--faq">
                                            <?= $faq_item['question']; ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </aside>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>