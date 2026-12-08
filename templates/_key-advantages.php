<?php
$source = get_field('key_advantages_source') ?: 'global';
$selector = ($source === 'global') ? 'option' : $block['id'];

$show = get_field('show_key_advantages', $selector);

if (!$show) {
    if (is_admin()) {
        render_global_block_notice('Ключевые преимущества (Скрыто)');
    }
    return;
}

if (is_admin() && $source === 'global' && function_exists('get_current_screen')) {
    $screen = get_current_screen();
    if ($screen && $screen->base !== 'toplevel_page_theme-general-settings2') {
        render_global_block_notice('Ключевые преимущества');
        return;
    }
}

$hint     = get_field('key_advantages_hint', $selector);
$title    = get_field('key_advantages_title', $selector);
$subtitle = get_field('key_advantages_subtitle', $selector);
$items    = get_field('key_advantages_list', $selector);
$btn_data = get_field('key_advantages_btn', $selector)['btn'] ?? null;
$section_id = !empty($block['anchor']) ? $block['anchor'] : 'key-advantages';

if (!$items && !is_admin()) {
    return;
}
?>

<section class="key-advantages" id="<?php echo esc_attr($section_id); ?>">
    <div class="key-advantages__content">
        <div class="container">
            <div class="key-advantages__header">
                <?php if ($hint): ?>
                    <div class="key-advantages__hint hint" data-animate="bottom"><?php echo esc_html($hint); ?></div>
                <?php endif; ?>

                <?php if ($title): ?>
                    <h2 class="key-advantages__title title-lg" data-animate="bottom"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>

                <?php if ($subtitle): ?>
                    <p class="key-advantages__subtitle subtitle" data-animate="bottom"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($items): ?>
                <ul class="key-advantages__cards">
                    <?php foreach ($items as $item):
                        $icon = $item['card_icon'] ?? null;
                        $card_title = $item['card_title'] ?? '';
                        $card_desc = $item['card_desc'] ?? '';
                        $popup_image = $item['popup_image'] ?? null;
                        $popup_btn = !empty($item['popup_btn_text']) ? $item['popup_btn_text'] : 'Посмотреть сертификат';
                        $popup_url = '';

                        if (is_array($popup_image) && !empty($popup_image['url'])) {
                            $popup_url = $popup_image['url'];
                        } elseif (is_numeric($popup_image)) {
                            $popup_url = wp_get_attachment_url((int) $popup_image);
                        }
                        ?>
                        <li class="key-advantages__card" data-animate="bottom">
                            <div class="key-advantages__card-icon">
                                <?php
                                if ($icon):
                                    $icon_id = is_array($icon) ? ($icon['id'] ?? 0) : $icon;
                                    $icon_path = $icon_id ? get_attached_file($icon_id) : '';
                                    if ($icon_path && file_exists($icon_path) && pathinfo($icon_path, PATHINFO_EXTENSION) === 'svg'):
                                        echo file_get_contents($icon_path);
                                    else: ?>
                                        <img src="<?php echo esc_url(is_array($icon) ? $icon['url'] : wp_get_attachment_url($icon)); ?>"
                                            alt="<?php echo esc_attr($card_title); ?>">
                                    <?php endif;
                                endif; ?>
                            </div>

                            <?php if ($card_title): ?>
                                <h3 class="key-advantages__card-title why__card-title"><?php echo esc_html($card_title); ?></h3>
                            <?php endif; ?>

                            <?php if ($card_desc): ?>
                                <p class="key-advantages__card-desc why__card-desc"><?php echo esc_html($card_desc); ?></p>
                            <?php endif; ?>

                            <?php if ($popup_url): ?>
                                <?php get_template_part('templates/components/button', null, [
                                    'data' => [
                                        'is_link' => false,
                                        'btn_txt' => $popup_btn,
                                        'btn_popup' => $popup_url,
                                        'btn_style' => 'secondary',
                                    ],
                                    'class' => 'key-advantages__card-link btn-sm',
                                ]); ?>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php
            if ($btn_data):
                get_template_part('templates/components/button', null, [
                    'data'  => $btn_data,
                    'class' => 'key-advantages__btn',
                ]);
            endif;
            ?>
        </div>
    </div>
</section>
