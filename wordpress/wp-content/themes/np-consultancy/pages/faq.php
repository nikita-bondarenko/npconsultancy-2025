<?php

/* Template name: FAQ */

get_header();

$current_search = isset($_GET['search']) ? $_GET['search'] : false;
$faqs_categories = get_terms('faq-category');

?>

<main class="site-page">
    <section class="faqs" itemscope itemtype="https://schema.org/FAQPage">
        <div class="container">
            <?= crypto_breadcrumbs('faqs__breadcrumbs'); ?>
            <h1 class="faqs__title h2"><?= the_field('faq_title'); ?></h1>
            <?php $faq_text = get_field('faq_text');

            if ($faq_text) { ?>
                <div class="faqs__text">
                    <?= $faq_text; ?>
                </div>
            <?php } ?>
            <div data-tabs class="faqs__wrapper">
                <div class="faqs__top">
                    <div class="faqs__small-title">F.A.Q</div>
                    <form action="#" class="faqs__search search">
                        <div class="search__icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4876 13.5479C11.3483 14.4568 9.9044 15 8.33366 15C4.65176 15 1.66699 12.0152 1.66699 8.33332C1.66699 4.65143 4.65176 1.66666 8.33366 1.66666C12.0156 1.66666 15.0003 4.65143 15.0003 8.33332C15.0003 9.90405 14.4571 11.3479 13.5483 12.4873L18.0307 16.9697C18.3236 17.2626 18.3236 17.7374 18.0307 18.0303C17.7378 18.3232 17.2629 18.3232 16.97 18.0303L12.4876 13.5479ZM13.5003 8.33332C13.5003 11.1868 11.1871 13.5 8.33366 13.5C5.48019 13.5 3.16699 11.1868 3.16699 8.33332C3.16699 5.47985 5.48019 3.16666 8.33366 3.16666C11.1871 3.16666 13.5003 5.47985 13.5003 8.33332Z" fill="currentColor" />
                            </svg>
                        </div>
                        <input type="text" name="search" placeholder="Поиск" value="<?= $current_search ? $current_search : ""; ?>" class="search__input input" />
                    </form>
                </div>
                <div class="faqs__body">
                    <div data-tabs class="faqs__content">
                        <div class="faqs__categories">
                            <p class="faqs__categories-title">Выберите категорию</p>
                            <button type="button" class="faqs__categories-button">
                                <span class="faqs__categories-button-text"> Все </span>
                                <span class="faqs__categories-button-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.36321 8.36358C5.71469 8.01211 6.28453 8.01211 6.63601 8.36358L11.9996 13.7272L17.3632 8.36358C17.7147 8.01211 18.2845 8.01211 18.636 8.36358C18.9875 8.71505 18.9875 9.2849 18.636 9.63637L12.636 15.6364C12.2845 15.9878 11.7147 15.9878 11.3632 15.6364L5.36321 9.63637C5.01174 9.2849 5.01174 8.71505 5.36321 8.36358Z" fill="currentColor" />
                                    </svg>
                                </span>
                            </button>
                            <ul class="faqs__categories-list">
                                <li class="faqs__categories-item">
                                    <button type="button" data-tab="all" class="faqs__categories-item-button is-active">Все</button>
                                </li>
                                <?php foreach ($faqs_categories as $category) { ?>
                                    <li class="faqs__categories-item">
                                        <button type="button" data-tab="<?= $category->term_id; ?>" class="faqs__categories-item-button"><?= $category->name; ?></button>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                        <div data-tabcontent="all" class="faqs__all is-active">
                            <ul data-accordion class="faqs__list is-active">
                                <?php
                                $args = [
                                    's'                => $current_search,
                                    'post_type'        => 'faq',
                                    'posts_per_page'   => -1,
                                    'order'            => 'ASC',
                                    'orderby'          => 'menu_order',
                                ];
                                $all_faq_query = new WP_Query($args);

                                if ($all_faq_query->have_posts()) { ?>
                                    <?php while ($all_faq_query->have_posts()) {
                                        $all_faq_query->the_post();
                                    ?>
                                        <li data-fold class="faqs__item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <div data-fold-btn class="faqs__item-button">
                                                <h2 class="faqs__item-question" itemprop="name">
                                                    <?= the_title(); ?>
                                                </h2>
                                                <span class="faqs__item-arrow">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.36321 8.36358C5.71469 8.01211 6.28453 8.01211 6.63601 8.36358L11.9996 13.7272L17.3632 8.36358C17.7147 8.01211 18.2845 8.01211 18.636 8.36358C18.9875 8.71505 18.9875 9.2849 18.636 9.63637L12.636 15.6364C12.2845 15.9878 11.7147 15.9878 11.3632 15.6364L5.36321 9.63637C5.01174 9.2849 5.01174 8.71505 5.36321 8.36358Z" fill="currentColor" />
                                                    </svg>
                                                </span>
                                            </div>
                                            <div data-fold-content class="faqs__item-wrapper" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <div class="faqs__item-content" itemprop="text">
                                                    <?= the_content(); ?>
                                                </div>
                                            </div>
                                        </li>
                                    <?php }
                                    wp_reset_postdata(); ?>
                                <?php }; ?>
                            </ul>
                            <div class="faqs__not-found h3  <?= !$current_search || $all_faq_query->have_posts() ? "faqs__not-found--is-hidden" : ""; ?>">По вашему запросу ничего не найдено</div>
                        </div>
                        <?php wp_reset_postdata(); ?>
                        <?php
                        foreach ($faqs_categories as $category) {
                            $args = [
                                'post_type'        => 'faq',
                                'posts_per_page'   => -1,
                                'order'            => 'ASC',
                                'orderby'          => 'menu_order',
                                'tax_query'        => [
                                    [
                                        'taxonomy' => 'faq-category',
                                        'field'    => 'id',
                                        'terms'    => $category->term_id
                                    ]
                                ]
                            ];
                            $faq_query = new WP_Query($args);

                            if ($faq_query->have_posts()) { ?>
                                <ul data-tabcontent="<?= $category->term_id; ?>" data-accordion class="faqs__list">

                                    <?php while ($faq_query->have_posts()) {
                                        $faq_query->the_post();
                                    ?>
                                        <li data-fold class="faqs__item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <div data-fold-btn class="faqs__item-button">
                                                <h2 class="faqs__item-question" itemprop="name">
                                                    <?= the_title(); ?>
                                                </h2>
                                                <span class="faqs__item-arrow">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.36321 8.36358C5.71469 8.01211 6.28453 8.01211 6.63601 8.36358L11.9996 13.7272L17.3632 8.36358C17.7147 8.01211 18.2845 8.01211 18.636 8.36358C18.9875 8.71505 18.9875 9.2849 18.636 9.63637L12.636 15.6364C12.2845 15.9878 11.7147 15.9878 11.3632 15.6364L5.36321 9.63637C5.01174 9.2849 5.01174 8.71505 5.36321 8.36358Z" fill="currentColor" />
                                                    </svg>
                                                </span>
                                            </div>
                                            <div data-fold-content class="faqs__item-wrapper" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <div class="faqs__item-content" itemprop="text">
                                                    <?= the_content(); ?>
                                                </div>
                                            </div>
                                        </li>
                                <?php }
                                    wp_reset_postdata();
                                } ?>
                                </ul>
                            <?php }; ?>
                    </div>
                    <?php
                    $cta_sidebar = get_field('cta_sidebar', 'option');

                    if ($cta_sidebar) {
                        $cta_sidebar_image = $cta_sidebar['image'] ? get_image_data($cta_sidebar['image']) : null;
                    ?>
                        <aside class="faq__sidebar cta-sidebar">
                            <?php if ($cta_sidebar_image) { ?>
                                <div class="cta-sidebar__image">
                                    <div class="cta-sidebar__image-ibg ibg">
                                        <img width="163" height="145" src="<?= $cta_sidebar_image['url']; ?>" alt="<?= $cta_sidebar_image['alt']; ?>" title="<?= $cta_sidebar_image['title']; ?>" />
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="cta-sidebar__title h4"><?= $cta_sidebar['text']; ?></div>
                            <div class="cta-sidebar__text">
                                на
                                <div class="cta-sidebar__text-logo">
                                    <img width="99" height="24" src="<?= CRYPTO_THEME_URI; ?>/assets/images/logo.svg" alt="Get Crypto Logo" title="Get Crypto Logo" />
                                </div>
                            </div>
                            <a target="_blank" href="<?= $cta_sidebar['link']['url']; ?>" class="cta-sidebar__button crypto-button"><?= $cta_sidebar['link']['title']; ?></a>
                        </aside>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>