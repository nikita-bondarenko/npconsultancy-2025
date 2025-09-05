<?php
$allowed_blocks = ['core/paragraph', 'core/heading', 'core/image', 'core/list', 'core/list-item', 'acf/article-button']
?>

<div class='article-block content-block'>
    <InnerBlocks allowedBlocks="<?= esc_attr(wp_json_encode($allowed_blocks)); ?>" />
</div>