<?php
$offer = $args['offer'] ?? [];
?>
<div class="promo__offer">
    <h1 class="promo__title title"><?php echo wp_kses(!empty($offer['title']) ? $offer['title'] : get_the_title(), ['br' => []]); ?></h1>
    <?php if (!empty($offer['subtitle'])) : ?>
        <p class="promo__subtitle"><?php echo esc_html($offer['subtitle']); ?></p>
    <?php endif; ?>
    <?php if (!empty($offer['btns'])) : ?>
        <div class="promo__btns">
            <?php foreach ($offer['btns'] as $btn_item) {
                if (!empty($btn_item['btn'])) {
                    get_template_part('templates/components/button', null, ['data' => $btn_item['btn'], 'class' => 'promo__btn']);
                }
            } ?>
        </div>
    <?php endif; ?>
</div>
