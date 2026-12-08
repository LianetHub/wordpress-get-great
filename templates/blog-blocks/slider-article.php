<?php
$images = get_field('slider_images');
$gallery_id = wp_unique_id('article-gallery-');
?>

<?php if ($images): ?>
    <div class="article__slider swiper <?php echo esc_attr($block['className'] ?? ''); ?>">
        <div class="swiper-wrapper">
            <?php foreach ($images as $image):
                $image_id = (int) $image['ID'];
                $alt = gg_img_alt($image, get_the_title() ?: 'Изображение');
                $is_portrait = !empty($image['height']) && !empty($image['width']) && $image['height'] > $image['width'];
                ?>
                <div class="article__slide swiper-slide<?php echo $is_portrait ? ' article__slide--portrait' : ''; ?>">
                    <a class="article__image-link" href="<?php echo esc_url(wp_get_attachment_image_url($image_id, 'full')); ?>"
                        data-fancybox="<?php echo esc_attr($gallery_id); ?>"
                        aria-label="<?php echo esc_attr('Открыть фото: ' . $alt); ?>">
                        <?php echo wp_get_attachment_image($image_id, 'large', false, [
                            'alt' => $alt,
                            'loading' => 'lazy',
                            'decoding' => 'async',
                        ]); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="article__prev swiper-button-prev" aria-label="Предыдущее фото"></button>
        <button type="button" class="article__next swiper-button-next" aria-label="Следующее фото"></button>
        <div class="article__pagination swiper-pagination"></div>
    </div>
<?php endif; ?>
