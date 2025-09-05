 <section id="team-section" class="team section_indent">
            <div class="container">
                <?php $title = get_field('team_title') ?: 'Наша команда'; ?>
                <h2 class="title-section team__title"><?php echo esc_html($title); ?></h2>
                <div class="team__body">
                    <div class="team__content">
                        <div class="team__text">
                            <?php 
                            $text = get_field('team_text'); // wysiwyg
                            if ($text) { echo wp_kses_post($text); } else {
                                echo '<p>Мы — консалтинговая компания, которая помогает бизнесу расти, находить новые возможности и справляться с вызовами.</p><p>Работаем с цифрами, стратегиями и людьми — и всегда стремимся к практическому результату.</p>';
                            }
                            ?>
                        </div>
                        <?php 
                        $btn_label = get_field('team_button_label') ?: 'Бесплатная консультация';
                        $modal_id  = get_field('team_button_modal_id') ?: 'modal-form';
                        ?>
                        <button class="btn btn-main open-modal-button np-button" data-open-modal-with-id="modal-form"><?php echo esc_html($btn_label); ?></button>
                    </div>
                    <?php $image = get_field('team_image'); ?>
                    <div class="team__image" style="<?php echo $image ? 'background-image: url(' . esc_url($image) . ');' : "background-image: url('/assets/images/team/1.png');"; ?>"></div>
                </div>
            </div>
        </section>