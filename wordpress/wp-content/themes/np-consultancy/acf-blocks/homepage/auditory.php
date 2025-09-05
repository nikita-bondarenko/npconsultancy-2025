 <section id="for-whom" class="we-work-for">
        <div class="container">
            <?php 
            $title = get_field('we_work_for_title');
            $title = $title ? $title : 'Для кого мы работаем';
            ?>
            <h2 class="we-work-for__title"><?php echo esc_html($title); ?></h2>

            <?php if (have_rows('we_work_for_items')): ?>
                <ul class="we-work-for__list">
                    <?php while (have_rows('we_work_for_items')): the_row(); ?>
                        <?php 
                        $item_title = get_sub_field('item_title');
                        $item_text  = get_sub_field('item_text');
                        ?>
                        <li class="we-work-for__item">
                            <?php if ($item_title): ?>
                                <h3 class="we-work-for__item-title"><?php echo esc_html($item_title); ?></h3>
                            <?php endif; ?>
                            <?php if ($item_text): ?>
                                <p class="we-work-for__item-text"><?php echo esc_html($item_text); ?></p>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>