<?php
if (is_admin()) {
    if (function_exists('render_global_block_notice')) {
        render_global_block_notice('Благодарности');
    }
    return;
}

$show_gratitudes = get_field('show_gratitudes', 'option');

if (!$show_gratitudes) return;

$hint = get_field('gratitudes_hint', 'option') ?: 'Благодарности';
$title = get_field('gratitudes_title', 'option') ?: 'Благодарности клиентов';
$title_slider = get_field('gratitudes_title_slider', 'option') ?: 'Количество';
$gallery = get_field('gratitudes_gallery', 'option');

if (!$gallery) return;

$count = count($gallery);
?>

<section class="gratitudes" id="gratitudes">
    <div class="gratitudes__body">
        <div class="container">
            <div class="gratitudes__header">
                <div class="gratitudes__hint hint" data-animate="bottom"><?php echo esc_html($hint); ?></div>
                <h2 class="gratitudes__title title-lg" data-animate="bottom"><?php echo esc_html($title); ?></h2>
            </div>
            <div class="gratitudes__content">
                <div class="gratitudes__caption" data-animate="bottom">
                    <div class="gratitudes__details title-xs">
                        <?php echo $title_slider; ?>
                        <span class="quantity-count">
                            <?php echo $count; ?>
                        </span>
                    </div>
                    <div class="gratitudes__controls">
                        <div class="gratitudes__pagination swiper-pagination"></div>
                        <div class="gratitudes__btns">
                            <button class="gratitudes__prev swiper-button-prev"></button>
                            <button class="gratitudes__next swiper-button-next"></button>
                        </div>
                    </div>
                </div>
                <div class="gratitudes__slider swiper" data-animate="bottom">
                    <div class="swiper-wrapper">
                        <?php foreach ($gallery as $image):
                            $image_url = $image['url'];
                            $image_path = get_attached_file((int) ($image['ID'] ?? $image['id'] ?? 0));
                            if ($image_path && is_file($image_path)) {
                                $image_url = add_query_arg('v', (string) filemtime($image_path), $image_url);
                            }
                            ?>
                            <a href="<?php echo esc_url($image_url); ?>"
                                data-fancybox="gratitudes-gallery"
                                class="gratitudes__slide swiper-slide">
                                <img src="<?php echo esc_url($image_url); ?>"
                                    alt="<?php echo esc_attr(gg_img_alt($image, 'Благодарственное письмо')); ?>">
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
