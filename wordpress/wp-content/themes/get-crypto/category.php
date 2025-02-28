<?php

get_header();

$current_category = get_queried_object();
$current_search = isset($_GET['search']) ? $_GET['search'] : false;
$current_sort = isset($_GET['sort']) ? $_GET['sort'] : 'new';
$posts_per_page = get_option('posts_per_page');

?>

<main class="site-page site-page--blog">
    <section class="blog">
        <div class="blog__container container">
            <?= crypto_breadcrumbs(); ?>
            <h1 class="blog__title h2"><?= the_field('blog_title', 192); ?></h1>
            <?php
            $blog_text = get_field('blog_text', 192);

            if ($blog_text) { ?>
                <div class="blog__text">
                    <?= $blog_text; ?>
                </div>
            <?php } ?>

            <div class="blog__top">
                <div class="blog__categories categories">
                    <?php $categories = get_terms([
                        "taxonomy" => 'category',
                        "orderby"  => 'menu_order'
                    ]); ?>
                    <ul class="categories__list categories__list--in-blog">
                        <?php $all_articles_link = get_all_articles_link(); ?>
                        <li class="categories__item">
                            <a href="<?= $all_articles_link ?>" class="categories__category">Все статьи</a>
                        </li>
                        <?php foreach ($categories as $category) {
                            $is_current_category = $category->term_id == $current_category->term_id;
                            $active_class = $is_current_category ? "is-current" : "";
                        ?>
                            <li class="categories__item">
                                <a href="<?= get_term_link($category); ?>" class="categories__category <?= $active_class; ?>"><?= $category->name; ?></a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="blog__top-right">
                    <form class="blog__search search">
                        <div class="search__icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    fill-rule="evenodd"
                                    clip-rule="evenodd"
                                    d="M12.4876 13.5479C11.3483 14.4568 9.9044 15 8.33366 15C4.65176 15 1.66699 12.0152 1.66699 8.33332C1.66699 4.65143 4.65176 1.66666 8.33366 1.66666C12.0156 1.66666 15.0003 4.65143 15.0003 8.33332C15.0003 9.90405 14.4571 11.3479 13.5483 12.4873L18.0307 16.9697C18.3236 17.2626 18.3236 17.7374 18.0307 18.0303C17.7378 18.3232 17.2629 18.3232 16.97 18.0303L12.4876 13.5479ZM13.5003 8.33332C13.5003 11.1868 11.1871 13.5 8.33366 13.5C5.48019 13.5 3.16699 11.1868 3.16699 8.33332C3.16699 5.47985 5.48019 3.16666 8.33366 3.16666C11.1871 3.16666 13.5003 5.47985 13.5003 8.33332Z"
                                    fill="currentColor" />
                            </svg>
                        </div>
                        <input type="text" name="search" placeholder="Поиск" value="<?= $current_search; ?>" class="search__input input" />
                    </form>
                    <div class="blog__sort sort">
                        <button type="button" class="sort__button">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.36366 3.63633C6.07077 3.34343 5.5959 3.34343 5.303 3.63633L1.96967 6.96966C1.67678 7.26255 1.67678 7.73743 1.96967 8.03032C2.26256 8.32321 2.73744 8.32321 3.03033 8.03032L5.08333 5.97732V15.8333C5.08333 16.2475 5.41912 16.5833 5.83333 16.5833C6.24755 16.5833 6.58333 16.2475 6.58333 15.8333V5.97732L8.63634 8.03032C8.92923 8.32321 9.4041 8.32321 9.697 8.03032C9.98989 7.73743 9.98989 7.26255 9.697 6.96966L6.36366 3.63633Z"
                                    fill="#0B0C0E" />
                                <path
                                    d="M13.6364 16.3637C13.777 16.5043 13.9678 16.5834 14.1667 16.5834C14.3656 16.5834 14.5564 16.5043 14.697 16.3637L18.0304 13.0304C18.3233 12.7375 18.3233 12.2626 18.0304 11.9697C17.7375 11.6768 17.2626 11.6768 16.9697 11.9697L14.9167 14.0227V4.1667C14.9167 3.75248 14.5809 3.4167 14.1667 3.4167C13.7525 3.4167 13.4167 3.75248 13.4167 4.1667L13.4167 14.0227L11.3637 11.9697C11.0708 11.6768 10.5959 11.6768 10.303 11.9697C10.0102 12.2626 10.0102 12.7375 10.303 13.0304L13.6364 16.3637Z"
                                    fill="#0B0C0E" />
                            </svg>
                        </button>
                        <ul class="sort__list">
                            <li data-sort="new" class="sort__item <?= $current_sort === 'new' ? "is-active" : ''; ?>">
                                <span class="sort__item-text"> Сначала новые </span>
                                <div class="sort__item-icon">
                                    <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/check.svg" alt="Check icon" title="Check icon" />
                                </div>
                            </li>
                            <li data-sort="old" class="sort__item <?= $current_sort === 'old' ? "is-active" : ''; ?>">
                                <span class="sort__item-text"> Сначала старые </span>
                                <div class="sort__item-icon">
                                    <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/check.svg" alt="Check icon" title="Check icon" />
                                </div>
                            </li>
                            <li data-sort="popular" class="sort__item <?= $current_sort === 'popular' ? "is-active" : ''; ?>">
                                <span class="sort__item-text"> Самые популярные </span>
                                <div class="sort__item-icon">
                                    <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/check.svg" alt="Check icon" title="Check icon" />
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="blog__wrapper">
                <div class="blog__body">
                    <?php
                    $best_article = get_best_article();

                    if ($best_article) {
                        $post = $best_article;

                        setup_postdata($post);
                        $best_article_tags = get_the_tags();
                        $best_article_thumbnail = has_post_thumbnail() ? get_image_data(get_post_thumbnail_id(), 'medium_large') : null;
                    ?>
                        <article class="blog__best-article article-card article-card--best">
                            <a href="<?= the_permalink(); ?>" class="article-card__link article-card__link--in-best">
                                <?php if ($best_article_thumbnail) { ?>
                                    <div class="article-card__thumbnail article-card__thumbnail--in-best">
                                        <div class="article-card__thumbnail-ibg ibg">
                                            <img width="462" height="228" src="<?= $best_article_thumbnail['url']; ?>" alt="<?= $best_article_thumbnail['alt']; ?>" title="<?= $best_article_thumbnail['title']; ?>" />
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="article-card__body">
                                    <?php if ($best_article_tags) { ?>
                                        <ul class="article-card__tags tags">
                                            <?php foreach ($best_article_tags as $tag) { ?>
                                                <li class="tags__item tags__item--<?= the_field('color', $tag); ?>"><?= $tag->name; ?></li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                    <h2 class="article-card__title h3"><?= the_title(); ?></h2>
                                    <p class="article-card__excerpt article-card__excerpt--in-best">
                                        <?= crypto_get_excerpt(["text" => get_the_excerpt(), "maxchar" => 178, "autop" => false, "save_tags" => ""]); ?>
                                    </p>
                                    <div class="article-card__info">
                                        <ul class="article-card__timestamp">
                                            <li class="article-card__timestamp-item">
                                                <time datetime="<?= get_the_date('Y-m-d') ?>"><?= get_the_date('d F Y'); ?></time>
                                            </li>
                                            <li class="article-card__timestamp-item">~ <?= the_field('reading_time'); ?></li>
                                        </ul>
                                        <ul class="article-card__stats">
                                            <li class="article-card__stats-item">
                                                <span class="article-card__stats-item-icon">
                                                    <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/like.svg" alt="Like icon" title="Like icon" />
                                                </span>
                                                <?= the_field('likes'); ?>
                                            </li>
                                            <li class="article-card__stats-item">
                                                <span class="article-card__stats-item-icon">
                                                    <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/eye-gray.svg" alt="Eye icon" title="Eye icon" />
                                                </span>
                                                <?= the_field('views'); ?>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </a>
                        </article>
                    <?php }
                    wp_reset_postdata(); ?>

                    <?php
                    $current_page = max(1, get_query_var('paged'));

                    $args = [
                        's'              => $current_search,
                        'post_type'      => 'post',
                        'cat' => $current_category->term_id,
                        "post__not_in"   => [$best_article->ID],
                        'posts_per_page' => $posts_per_page,
                        'paged'          => $current_page
                    ];

                    switch ($current_sort) {
                        case 'old': {
                                $args['order'] = 'ASC';
                                break;
                            }
                        case 'popular': {
                                $args['orderby'] = 'meta_value';
                                $args['meta_key'] = 'views';
                                break;
                            }
                    }

                    $post_query = new WP_Query($args);

                    if ($post_query->have_posts()) { ?>
                        <div class="blog__articles">
                            <ul class="blog__list">
                                <?php while ($post_query->have_posts()) {
                                    $post_query->the_post();
                                    $post_thumbnail = has_post_thumbnail() ? get_image_data(get_post_thumbnail_id()) : null;
                                    $post_tags = get_the_tags();
                                ?>
                                    <li class="blog__item">
                                        <article class="article-card">
                                            <a href="<?= the_permalink(); ?>" class="article-card__link">
                                                <?php if ($post_thumbnail) { ?>
                                                    <div class="article-card__thumbnail">
                                                        <div class="article-card__thumbnail-ibg ibg">
                                                            <img
                                                                width="462"
                                                                height="228"
                                                                src="<?= $post_thumbnail['url']; ?>"
                                                                alt="<?= $post_thumbnail['alt']; ?>"
                                                                title="<?= $post_thumbnail['title']; ?>" />
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <div class="article-card__body">
                                                    <?php if ($post_tags) { ?>
                                                        <ul class="article-card__tags tags">
                                                            <?php foreach ($post_tags as $tag) { ?>
                                                                <li class="tags__item tags__item--<?= the_field('color', $tag); ?>"><?= $tag->name; ?></li>
                                                            <?php } ?>
                                                        </ul>
                                                    <?php } ?>
                                                    <h2 class="article-card__title h4">
                                                        <?= the_title(); ?>
                                                    </h2>
                                                    <p class="article-card__excerpt">
                                                        <?= crypto_get_excerpt(["text" => get_the_excerpt(), "maxchar" => 120, "autop" => false, "save_tags" => ""]); ?>
                                                    </p>
                                                    <div class="article-card__info">
                                                        <ul class="article-card__timestamp">
                                                            <li class="article-card__timestamp-item">
                                                                <time datetime="<?= get_the_date('Y-m-d') ?>"><?= get_the_date('d F Y'); ?></time>
                                                            </li>
                                                            <li class="article-card__timestamp-item">~ <?= the_field('reading_time'); ?></li>
                                                        </ul>
                                                        <ul class="article-card__stats">
                                                            <li class="article-card__stats-item">
                                                                <span class="article-card__stats-item-icon">
                                                                    <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/like.svg" alt="Like icon" title="Like icon" />
                                                                </span>
                                                                <?= the_field('likes'); ?>
                                                            </li>
                                                            <li class="article-card__stats-item">
                                                                <span class="article-card__stats-item-icon">
                                                                    <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/eye-gray.svg" alt="Eye icon" title="Eye icon" />
                                                                </span>
                                                                <?= the_field('views'); ?>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </a>
                                        </article>
                                    </li>
                                <?php } ?>
                            </ul>
                            <?php if ($post_query->found_posts > $posts_per_page) { ?>
                                <nav class="blog__pagination pagination">
                                    <?= crypto_pagination($post_query); ?>
                                </nav>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <div class="blog__not-found h3 <?= !$current_search || $post_query->have_posts() ? "blog__not-found--is-hidden" : ""; ?>">По вашему запросу ничего не найдено</div>

                    <?php wp_reset_postdata(); ?>
                </div>
                <?php
                $blog_sidebar = get_field('blog_sidebar');

                if ($blog_sidebar) {
                    $blog_sidebar_image = $blog_sidebar['image'] ? get_image_data($blog_sidebar['image']) : null;
                ?>
                    <aside class="blog__sidebar cta-sidebar">
                        <?php if ($blog_sidebar_image) { ?>
                            <div class="cta-sidebar__image">
                                <div class="cta-sidebar__image-ibg ibg">
                                    <img width="163" height="145" src="<?= $blog_sidebar_image['url']; ?>" alt="<?= $blog_sidebar_image['alt']; ?>" title="<?= $blog_sidebar_image['title']; ?>" />
                                </div>
                            </div>
                        <?php } ?>
                        <div class="cta-sidebar__title h4"><?= $blog_sidebar['text']; ?></div>
                        <div class="cta-sidebar__text">
                            на
                            <div class="cta-sidebar__text-logo">
                                <img width="99" height="24" src="<?= CRYPTO_THEME_URI; ?>/assets/images/logo.svg" alt="Get Crypto Logo" title="Get Crypto Logo" />
                            </div>
                        </div>
                        <a href="<?= $blog_sidebar['link']['url']; ?>" class="cta-sidebar__button crypto-button"><?= $blog_sidebar['link']['title']; ?></a>
                    </aside>
                <?php } ?>

            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>