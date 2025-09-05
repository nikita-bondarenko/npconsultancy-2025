    <section id="about-section" class="about section_indent">
        <div class="container">
            <h2 class="title-section about__title">
                <?php the_field('about_title'); ?>
            </h2>
            <div class="about__body">
                <div class="about__text">
                    <?php if( have_rows('about_texts') ): ?>
                        <?php while( have_rows('about_texts') ): the_row(); ?>
                            <p><?php the_sub_field('text'); ?></p>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="about__image" style="background-image: url('<?php the_field('about_image'); ?>');"></div>
            </div>
            <ul class="about__list">
                <?php if( have_rows('about_cards') ): ?>
                    <?php while( have_rows('about_cards') ): the_row(); ?>
                        <li class="about__item">
                            <div class="about__card">
                                <h3 class="about__subtitle"><?php the_sub_field('card_number'); ?></h3>
                                <p class="about__info"><?php the_sub_field('card_text'); ?></p>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php endif; ?>
            </ul>
        </div>
    </section>
