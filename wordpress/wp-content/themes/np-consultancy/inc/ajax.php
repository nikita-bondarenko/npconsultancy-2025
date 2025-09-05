<?php

function crypto_get_sorted_articles()
{
    if (!wp_verify_nonce($_POST['nonce'], 'crypto-nonce')) wp_die();

    $posts_per_page = get_option('posts_per_page');
    $current_category = $_POST['current_category'];
    $best_article_id = $_POST['best_article_id'];
    $sort = $_POST['sort'];
    $search = $_POST['search'];
    $current_page = $_POST['current_page'];
    $args = [
        's'              => $search ? $search : false,
        'post_type'      => 'post',
        "post__not_in"   => [$best_article_id],
        'posts_per_page' => $posts_per_page,
        'paged'          => $current_page,
        'post_status'    => 'publish'
    ];

    if ($current_category) {
        $args['cat'] = $current_category;
    }

    switch ($sort) {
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

    if ($post_query->have_posts()) {
        while ($post_query->have_posts()) {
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
                                    <!-- <li class="article-card__stats-item">
                                        <span class="article-card__stats-item-icon">
                                            <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/like.svg" alt="Like icon" title="Like icon" />
                                        </span>
                                        <?= the_field('likes'); ?>
                                    </li> -->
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
        <?php }
    }

    wp_reset_postdata();
    wp_die();
}

add_action('wp_ajax_get_sorted_articles', 'crypto_get_sorted_articles');
add_action('wp_ajax_nopriv_get_sorted_articles', 'crypto_get_sorted_articles');

function crypto_search_articles()
{
    if (!wp_verify_nonce($_POST['nonce'], 'crypto-nonce')) wp_die();

    $posts_per_page = get_option('posts_per_page');
    $current_category = $_POST['current_category'];
    $best_article_id = $_POST['best_article_id'];
    $sort = $_POST['sort'];
    $search = $_POST['search'];
    $args = [
        's'              => $search ? $search : false,
        'post_type'      => 'post',
        "post__not_in"   => [$best_article_id],
        'posts_per_page' => $posts_per_page,
        'post_status'    => 'publish'
    ];

    if ($current_category) {
        $args['cat'] = $current_category;
    }

    switch ($sort) {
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


    if ($post_query->have_posts()) {
        echo '<ul class="blog__list">';
        while ($post_query->have_posts()) {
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
                                    <!-- <li class="article-card__stats-item">
                                        <span class="article-card__stats-item-icon">
                                            <img width="20" height="20" src="<?= CRYPTO_THEME_URI; ?>/assets/images/icons/like.svg" alt="Like icon" title="Like icon" />
                                        </span>
                                        <?= the_field('likes'); ?>
                                    </li> -->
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
        <?php }
        echo '</ul>';
    }


    if ($post_query->found_posts > $posts_per_page) { ?>
        <nav class="blog__pagination pagination">
            <?= crypto_pagination($post_query); ?>
        </nav>
        <?php }

    wp_reset_postdata();
    wp_die();
}

add_action('wp_ajax_search_articles', 'crypto_search_articles');
add_action('wp_ajax_nopriv_search_articles', 'crypto_search_articles');

function crypto_search_faq()
{
    if (!wp_verify_nonce($_POST['nonce'], 'crypto-nonce')) wp_die();

    $search = $_POST['search'];
    $args = [
        's'              => $search ? $search : false,
        'post_type'      => 'faq',
        'posts_per_page' => -1,
        'post_status'    => 'publish'
    ];

    $faq_query = new WP_Query($args);

    if ($faq_query->have_posts()) {
        while ($faq_query->have_posts()) {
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
    }

    wp_reset_postdata();
    wp_die();
}

add_action('wp_ajax_search_faq', 'crypto_search_faq');
add_action('wp_ajax_nopriv_search_faq', 'crypto_search_faq');

// Adding a viewer of views for articles

function track_article_views()
{
    if (!isset($_POST['post_id'])) {
        wp_send_json_error('No post ID');
    }

    $post_id = intval($_POST['post_id']);

    if (get_post_type($post_id) !== 'post') {
        wp_send_json_error('Not a post type "post"');
    }

    $cookie_name = 'viewed_post_' . $post_id;

    if (isset($_COOKIE[$cookie_name])) {
        wp_send_json_success(['message' => 'Already counted']);
    }

    $views = get_field('views', $post_id);
    $views = $views ? intval($views) : 0;

    update_field('views', $views + 1, $post_id);

    setcookie($cookie_name, '1', time() + 86400, "/");

    wp_send_json_success(['views' => $views + 1]);
}


add_action('wp_ajax_nopriv_track_article_views', 'track_artice_views');
add_action('wp_ajax_track_article_views', 'track_article_views');
