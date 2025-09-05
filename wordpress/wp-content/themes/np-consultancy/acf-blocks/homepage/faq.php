 <section id="faqs" class="faqs">
        <div class="container">
            <?php $faq_title = get_field('faq_title') ?: 'Вопросы и ответы'; ?>
            <h2 class="faqs__title"><?php echo esc_html($faq_title); ?></h2>
            <div data-accordion class="faqs__body" itemscope itemtype="https://schema.org/FAQPage">
                <?php if (have_rows('faq_columns')): ?>
                    <?php while (have_rows('faq_columns')): the_row(); ?>
                        <ul class="faqs__list">
                            <?php if (have_rows('faq_items')): ?>
                                <?php while (have_rows('faq_items')): the_row(); ?>
                                    <?php 
                                    $q = get_sub_field('question');
                                    $a = get_sub_field('answer'); // WYSIWYG/textarea
                                    ?>
                                    <li data-fold class="faqs__item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                        <div data-fold-btn class="faqs__item-body">
                                            <?php if ($q): ?>
                                                <h3 class="faqs__item-question" itemprop="name"><?php echo esc_html($q); ?></h3>
                                            <?php endif; ?>
                                            <div data-fold-content class="faqs__item-wrapper" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <div class="faqs__item-answer" itemprop="text">
                                                    <?php if ($a) { echo wp_kses_post($a); } ?>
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