<?php $register_button = get_field('register_button'); ?>

<div class="register-button-block">
    <div class="container">
        <a href="<?= is_array($register_button) ? $register_button['url'] : '#'; ?>" class="register-button-block__button crypto-button">
            <span class="register-button-block__button-text"><?= is_array($register_button) ? $register_button['title'] : 'Текст'; ?></span>
        </a>
    </div>
</div>