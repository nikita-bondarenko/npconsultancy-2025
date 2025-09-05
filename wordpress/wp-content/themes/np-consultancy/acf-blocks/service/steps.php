<?php
$steps_title = trim((string) get_field('steps_title'));
if ($steps_title === '') { $steps_title = 'Этапы работы'; }
$steps_label = trim((string) get_field('steps_heading_label'));
if ($steps_label === '') { $steps_label = 'Этап'; }
$bg = get_field('steps_background_image');
if (!$bg) { $bg = get_template_directory_uri() . '/assets/images/service-steps/1.png'; }
?>

<section id="service-steps" class="service-steps">
    <div class="container">
        <h2 class="service-steps__title title-section"><?= esc_html($steps_title); ?></h2>
        <div class="service-steps__body">
            <ul class="service-steps__list">
                <?php if (have_rows('steps_items')): ?>
                    <?php $i = 1; ?>
                    <?php while (have_rows('steps_items')): the_row();
                        $text = get_sub_field('step_text');
                    ?>
                        <li class="service-steps__item accordion-item">
                            <h3 class="accordion-item__heading service-steps__heading">{<?= esc_html($i); ?>} <?= esc_html($steps_label); ?></h3>
                            <div class="accordion-item__wrapper">
                                <div class="accordion-item__content service-steps__content">
                                    <?= $text ? wp_kses_post($text) : ''; ?>
                                </div>
                            </div>
                        </li>
                    <?php $i++; endwhile; ?>
                <?php endif; ?>
            </ul>
            <div class="service-steps__image" style="background-image: url(<?= esc_url($bg); ?>)"></div>
        </div>
    </div>
</section>