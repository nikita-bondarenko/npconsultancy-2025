<section class="we-work-for">
    <div class="container">
        <div class="we-work-for__body">
            <div class="we-work-for__left">
                <h2 class="we-work-for__title h2">
                    <?= the_field('we_work_for_title'); ?>
                </h2>
                <?php
                $we_work_for_text = get_field('we_work_for_text');

                if ($we_work_for_text) { ?>
                    <p class="we-work-for__text p-body"><?= $we_work_for_text; ?></p>
                <?php } ?>
            </div>
            <?php
            $we_work_for_categories = get_field('we_work_for_categories');

            if ($we_work_for_categories) { ?>
                <ul class="we-work-for__list">
                    <?php
                    foreach ($we_work_for_categories as $category) {
                        $category_icon = $category['icon'] ? get_image_data($category['icon']) : null;
                    ?>
                        <li class="we-work-for__item">
                            <div class="we-work-for__item-icon colored-icon colored-icon--<?= $category['icon_bg']; ?>">
                                <img width="24" height="24" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= $category_icon['url']; ?>" alt="<?= $category_icon['alt']; ?>" title="<?= $category_icon['title']; ?>" />
                            </div>
                            <h3 class="we-work-for__item-title h3">
                                <?= $category['title']; ?>
                            </h3>
                            <?php
                            if ($category['text']) { ?>
                                <div class="we-work-for__item-text p-body">
                                    <?= $category['text'];  ?>
                                </div>
                            <?php } ?>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
    </div>
</section>