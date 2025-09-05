  <section id="services-section" class="services section_indent">
            <div class="container">
                <?php $title = get_field('services_title') ?: 'Наши услуги'; ?>
                <h2 class="title-section services__title"><?php echo esc_html($title); ?></h2>
                <ul class="services__list">
                    <?php if (have_rows('services_items')): $i = 0; ?>
                        <?php while (have_rows('services_items')): the_row(); $i++; ?>
                            <?php 
                            $title_prefix = get_sub_field('service_title_prefix');
                            $title_accent = get_sub_field('service_title_accent');
                            $bg_image     = get_sub_field('service_background'); // url
                            $link     = get_sub_field(selector: 'service_link');
                            ?>
                            <li class="services__item">
                                <div class="service">
                                    <div class="service__top">
                                        <h3 class="service__title">
                                            <?php echo esc_html($title_prefix); ?><?php if ($title_accent): ?> <strong><?php echo esc_html($title_accent); ?></strong><?php endif; ?>
                                        </h3>
                                        <span>{<?php echo (int)$i; ?>}</span>
                                    </div>
                                    <div class="service__background" style="<?php echo $bg_image ? 'background-image: url(' . esc_url($bg_image) . ');' : ''; ?>"></div>
                                    <div class="service__content">
                                        <ul class="service__list">
                                            <?php if (have_rows('service_points')): ?>
                                                <?php while (have_rows('service_points')): the_row(); ?>
                                                    <?php $point = get_sub_field('point_text'); ?>
                                                    <?php if ($point): ?>
                                                        <li class="service__item"><p class="service__desc"><?php echo esc_html($point); ?></p></li>
                                                    <?php endif; ?>
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </ul>
                                        <?php if ($link): ?>
                                            <a class="btn service__btn np-button" href="<?php echo esc_url($link['url']); ?>">
                                                <?php echo esc_html($link['title']); ?>
                                            </a>
                                        <?php endif; ?>  </div>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </section>