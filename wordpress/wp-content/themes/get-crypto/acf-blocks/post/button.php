<?php

$button = get_field('button');

if ($button) { ?>
    <a href="<?= $button['url'] ? $button['url'] : "#"; ?>" class="crypto-button"><?= $button['title'] ?></a>
<?php } ?>