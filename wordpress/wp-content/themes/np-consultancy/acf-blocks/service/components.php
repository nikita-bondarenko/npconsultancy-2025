<?php
$components_title = trim((string) get_field('components_title'));
if ($components_title === '') { $components_title = 'Наши услуги'; }
?>

<section id="service-components" class="service-components section_indent">
    <div class="container">
        <h2 class="title-section service-components__title"><?= esc_html($components_title); ?></h2>
        <ul class="service-components__list">
            <?php if (have_rows('components_items')): ?>
                <?php $index = 1; ?>
                <?php while (have_rows('components_items')): the_row();
                    $title = trim((string) get_sub_field('component_title'));
                    $text = get_sub_field('component_text');
                ?>
                    <li class="service-components__item">
                        <div class="service-component">
                            <div class="service-component__top">
                                <h3 class="service-component__title"><?= esc_html($title); ?></h3>
                                <span>{<?= esc_html($index); ?>}</span>
                            </div>
                            <div class="service-component__content">
                                <?= $text ? wp_kses_post($text) : ''; ?>
                            </div>
                        </div>
                    </li>
                <?php $index++; endwhile; ?>
            <?php endif; ?>
        </ul>
    </div>
</section>