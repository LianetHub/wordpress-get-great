<?php
$promo_slides = get_field('promo_slides');
$is_exhibition = gg_is_exhibition_service();
$offer_slide = null;

if (!empty($promo_slides) && is_array($promo_slides)) {
    foreach ($promo_slides as $slide) {
        if (!empty($slide['title']) || !empty($slide['subtitle']) || !empty($slide['btns'])) {
            $offer_slide = $slide;
            break;
        }
    }
}

$offer_title = !empty($offer_slide['title']) ? $offer_slide['title'] : get_the_title();
$offer_subtitle = $offer_slide['subtitle'] ?? '';
$offer_btns = $offer_slide['btns'] ?? [];
?>

<section class="promo promo--services<?php echo $is_exhibition ? ' promo--exhibition' : ''; ?>" id="promo">
    <div class="promo__top">
        <div class="container">
            <?php require(TEMPLATE_PATH . '/components/breadcrumbs.php'); ?>
        </div>
    </div>
    <div class="promo__slider swiper">
        <div class="swiper-wrapper">
            <?php if ($promo_slides) : ?>
                <?php foreach ($promo_slides as $slide) : ?>
                    <?php
                    $slide_img = $slide['slide_image'];
                    $slide_video = $slide['slide_video'];
                    $poster_url = $slide_img ? $slide_img['url'] : '';

                    $bg_style = '';
                    if ($slide_img && empty($slide_video)) {
                        $bg_style = ' style="background-image: url(' . esc_url($poster_url) . '); background-size: cover; background-position: center;"';
                    }
                    ?>
                    <div class="promo__slide swiper-slide" <?php echo $bg_style; ?>>
                        <?php if (!empty($slide_video)) : ?>
                            <video class="promo__video" playsinline autoplay muted loop poster="<?php echo esc_url($poster_url); ?>">
                                <source src="<?php echo esc_url($slide_video['url']); ?>" type="video/mp4">
                            </video>
                        <?php endif; ?>
                        <?php if (!$is_exhibition) : ?>
                            <div class="container"><div class="promo__content">
                                <?php get_template_part('templates/components/service-promo-offer', null, ['offer' => $slide]); ?>
                            </div></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="promo__slide swiper-slide promo__slide--default">
                    <?php if (!$is_exhibition) : ?>
                        <div class="container"><?php get_template_part('templates/components/service-promo-offer', null, ['offer' => ['title' => get_the_title()]]); ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($is_exhibition) : ?>
    <div class="promo__static">
        <div class="container">
            <?php get_template_part('templates/components/service-promo-offer', null, ['offer' => ['title' => $offer_title, 'subtitle' => $offer_subtitle, 'btns' => $offer_btns]]); ?>
        </div>
    </div>
    <?php endif; ?>
    <?php if ($promo_slides && count($promo_slides) > 1) : ?>
        <div class="promo__actions">
            <div class="container">
                <div class="promo__side">
                    <div class="promo__controls">
                        <div class="promo__pagination swiper-pagination"></div>
                        <div class="promo__controls-btns">
                            <div class="promo__prev swiper-button-prev"></div>
                            <div class="promo__next swiper-button-next"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
