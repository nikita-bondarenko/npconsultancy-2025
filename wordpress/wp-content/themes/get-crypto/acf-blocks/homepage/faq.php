<section class="faqs-block">
    <div class="container">
        <div class="faqs-block__header section-header">
            <?php
            $faq_icon = get_field('faq_icon') ? get_image_data(get_field('faq_icon')) : null;

            if ($faq_icon) { ?>
                <div class="faqs-block__header-icon section-header__icon colored-icon colored-icon--<?= the_field('faq_icon_bg'); ?>">
                    <img width="24" height="24" data-lozad src="<?= get_image_placeholder(); ?>" data-src="<?= $faq_icon['url']; ?>" alt="<?= $faq_icon['alt']; ?>" title="<?= $faq_icon['title']; ?>" />
                </div>
            <?php } ?>
            <h2 class="faqs-block__title section-header__title h2">
                <?= the_field('faq_title'); ?>
            </h2>
        </div>
        <?php $faq_categories = get_field('faq_categories'); ?>
        <div data-tabs class="faqs-block__body" itemscope itemtype="https://schema.org/FAQPage">
            <div class="faqs-block__tabs tabs">
                <ul class="tabs__list">
                    <?php
                    $counter = 1;

                    foreach ($faq_categories as $faq_category) { ?>
                        <li class="tabs__tab">
                            <button type="button" data-tab="<?= $counter; ?>" class="tabs__tab-button <?= $counter == 1 ? 'is-active' : ''; ?>"><?= $faq_category['title']; ?></button>
                        </li>
                    <?php
                        $counter++;
                    } ?>
                </ul>
            </div>
            <?php
            $counter = 1;

            foreach ($faq_categories as $faq_category) {
                $faq = $faq_category['faq'];

                if ($faq) { ?>
                    <ul data-tabcontent="<?= $counter; ?>" data-accordion class="faqs-block__list <?= $counter == 1 ? 'is-active' : ''; ?>">
                        <?php foreach ($faq as $faq_item) { ?>
                            <li data-fold class="faqs-block__faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                <div data-fold-btn class="faqs-block__faq-button">
                                    <h3 class="faqs-block__faq-answer h3" itemprop="name">
                                        <?= $faq_item['question']; ?>
                                    </h3>
                                    <span class="faqs-block__faq-arrow">
                                        <svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.15225 1.15128C9.62088 0.682647 10.3807 0.682647 10.8493 1.15128L18.8493 9.15128C19.3179 9.61991 19.3179 10.3797 18.8493 10.8483C18.3807 11.317 17.6209 11.317 17.1523 10.8483L10.0008 3.69686L2.84931 10.8483C2.38068 11.317 1.62088 11.317 1.15225 10.8483C0.683624 10.3797 0.683624 9.61991 1.15225 9.15128L9.15225 1.15128Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                </div>
                                <div data-fold-content class="faqs-block__faq-wrapper" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                    <div class="faqs-block__faq-content p-body" itemprop="text">
                                        <?= $faq_item['answer']; ?>
                                    </div>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } ?>
            <?php
                $counter++;
            } ?>
        </div>
    </div>
</section>