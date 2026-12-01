<?php
$source = get_field('licenses_source') ?: 'global';
$prefix = ($source === 'global') ? 'option' : $block['id'];

$show_block = get_field('show_licenses', $prefix);

if (!$show_block) {
    if (is_admin()) render_global_block_notice('Лицензии (Скрыто)');
    return;
}

if (is_admin() && $source === 'global' && get_current_screen()->base !== 'toplevel_page_theme-general-settings2') {
    render_global_block_notice('Лицензии');
    return;
}

$hint = get_field('licenses_hint', $prefix) ?? "у нас есть";
$title = get_field('licenses_title', $prefix) ?? "Все сертификации";
$subtitle = get_field('licenses_subtitle', $prefix);
$items = get_field('licenses_items', $prefix);

if ($items) :
?>
    <section class="licenses" id="licenses">
        <div class="container">
            <div class="licenses__header">
                <?php if ($hint): ?>
                    <div class="licenses__hint hint" data-animate="bottom"><?php echo esc_html($hint); ?></div>
                <?php endif; ?>

                <?php if ($title): ?>
                    <h2 class="licenses__title title-lg" data-animate="bottom"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>

                <?php if ($subtitle): ?>
                    <p class="licenses__subtitle subtitle" data-animate="bottom"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>

            <ul class="licenses__list">
                <?php foreach ($items as $item) :
                    $image = $item['image'];
                    $name = $item['name'];
                    $has_border = !empty($item['has_border']);

                    $col_value = $item['licenses_columns'] ?: '4';
                    $item_span_class = ($col_value === '5') ? 'licenses__item--span-4' : 'licenses__item--span-5';
                    $only_image_class = (!$name && $image) ? 'only-image' : '';
                ?>
                    <li
                        data-animate="bottom"
                        class="licenses__item <?php echo $item_span_class; ?> <?php echo $only_image_class; ?> <?php echo $has_border ? 'has-border' : ''; ?>">

                        <?php if ($image) : ?>
                            <?php if ($name) : ?>
                                <div class="licenses__item-image">
                                    <img src="<?php echo esc_url($image['url']); ?>"
                                        alt="<?php echo esc_attr(gg_img_alt($image, $name)); ?>">
                                </div>
                            <?php else : ?>
                                <img src="<?php echo esc_url($image['url']); ?>"
                                    alt="<?php echo esc_attr(gg_img_alt($image, $title ?: 'Сертификат')); ?>">
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($name) : ?>
                            <div class="licenses__item-name"><?php echo esc_html($name); ?></div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>