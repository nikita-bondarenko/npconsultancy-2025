    <section id="advantages-section" class="advantages section_indent">
        <div class="container">
            <h2 class="title-section advantages__title">
                <?php the_field('advantages_title'); // Заголовок блока ?>
            </h2>
            <div class="advantages__body">
                <?php if (have_rows('advantages_lists')): ?>
                    <?php while (have_rows('advantages_lists')): the_row(); ?>
                        <ul class="advantages__list">
                            <?php if (have_rows('advantages_items')): ?>
                                <?php while (have_rows('advantages_items')): the_row(); ?>
                                    <li class="advantages__item">
                                        <div class="advantage">
                                            <div class="advantage__image"
                                                style="background-image: url('<?php the_sub_field('image'); ?>')">
                                            </div>
                                            <div class="accordion-item advantage__content">
                                                <div class="accordion-item__heading advantage__title">
                                                    <?php the_sub_field('title'); ?>
                                                </div>
                                                <div class="accordion-item__wrapper">
                                                    <div class="accordion-item__content advantage__text">
                                                        <p><?php the_sub_field('text'); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </ul>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
