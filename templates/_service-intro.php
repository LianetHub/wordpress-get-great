<?php
$hint = get_field('intro_hint');
$title = get_field('intro_title');
$text = get_field('intro_text');
$anchors = get_field('intro_anchors') ?: [];
$cards = get_field('intro_cards') ?: [];

if (is_array($cards)) {
    $cards = array_slice($cards, 0, 6);
}

$has_content = $hint || $title || $text || $anchors || $cards;

if (!$has_content) {
    if (is_admin()) {
        echo '<div class="global-block-notice"><div class="global-block-notice__title">Об услуге</div><div class="global-block-notice__text">Заполните заголовок, текст, якоря и карточки.</div></div>';
    }
    return;
}

if (!function_exists('gg_service_intro_svg')) {
    function gg_service_intro_svg($name)
    {
        $paths = [
            'design' => '<rect x="3.5" y="3.5" width="11" height="11" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M13.2 13.2 19.4 7a1.5 1.5 0 0 0 0-2.1l-.3-.3a1.5 1.5 0 0 0-2.1 0l-6.2 6.2v2.4h2.4Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
            'factory' => '<path d="M3.5 20.5V11l4.5 2.6V11l4.5 2.6V9.5H20v11" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/><path d="M3.5 20.5h16.5M15 13.5h2M15 16.5h2M7.5 16.5h2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>',
            'wrench' => '<path d="M14.7 6.1a3.3 3.3 0 0 0-4.4 4.3L4.6 16a1.8 1.8 0 0 0 2.6 2.6l5.7-5.7a3.3 3.3 0 0 0 4.3-4.4L14.8 11l-2.1-2.1 2-1.8Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
            'truck' => '<path d="M3.5 7.5h10v9h-10v-9Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M13.5 11h4l3 3v2.5h-7V11Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="7.5" cy="18.2" r="1.5" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="18.2" r="1.5" stroke="currentColor" stroke-width="1.6"/>',
            'user' => '<circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.6"/><path d="M5.5 19.5c1.2-3 3.5-4.5 6.5-4.5s5.3 1.5 6.5 4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>',
            'shield' => '<path d="M12 3.5 19 6.2v5.3c0 3.6-2.6 6.4-7 8-4.4-1.6-7-4.4-7-8V6.2L12 3.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m8.8 12 2.1 2.1 4.3-4.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>',
            'grid' => '<rect x="4" y="4" width="6.5" height="6.5" rx="1.2" stroke="currentColor" stroke-width="1.6"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.2" stroke="currentColor" stroke-width="1.6"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.2" stroke="currentColor" stroke-width="1.6"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.2" stroke="currentColor" stroke-width="1.6"/>',
            'list' => '<path d="M8.5 7h11M8.5 12h11M8.5 17h11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M4.5 7h.01M4.5 12h.01M4.5 17h.01" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>',
            'steps' => '<path d="M4.5 5h4.2v14H4.5V5ZM9.9 9h4.2v10H9.9V9ZM15.3 13H19.5v6h-4.2v-6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
            'pin' => '<path d="M12 21s6-5.1 6-10a6 6 0 1 0-12 0c0 4.9 6 10 6 10Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="12" cy="11" r="2" stroke="currentColor" stroke-width="1.6"/>',
            'faq' => '<circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.6"/><path d="M9.6 9.6a2.4 2.4 0 1 1 3.3 2.2c-.7.4-1.1.9-1.1 1.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M12 16.8h.01" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>',
        ];

        if (!isset($paths[$name])) {
            return '';
        }

        $offsets = ['design' => '0 3', 'factory' => '0 -3', 'wrench' => '1 -0.5', 'truck' => '0 -1.5', 'user' => '0 0', 'shield' => '0 0.5'];
        $path = isset($offsets[$name]) ? '<g transform="translate(' . $offsets[$name] . ')">' . str_replace('stroke-width="1.6"', 'stroke-width="1.25"', $paths[$name]) . '</g>' : $paths[$name];
        return '<svg class="service-intro__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">' . $path . '</svg>';
    }
}

$card_icons = ['design', 'factory', 'wrench', 'truck', 'user', 'shield'];
$anchor_icons = [
    'portfolio' => 'grid',
    'services' => 'list',
    'how-we-work' => 'steps',
    'key-advantages' => 'shield',
    'licenses' => 'pin',
    'faq' => 'faq',
];
?>

<section class="service-intro" id="about-service">
    <div class="container">
        <div class="service-intro__layout">
            <div class="service-intro__main">
                <?php if ($hint) : ?>
                    <div class="service-intro__hint hint" data-animate="bottom"><?php echo esc_html($hint); ?></div>
                <?php endif; ?>

                <?php if ($title) : ?>
                    <h2 class="service-intro__title" data-animate="bottom"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>

                <?php if ($text) : ?>
                    <p class="service-intro__text" data-animate="bottom"><?php echo esc_html($text); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($cards) : ?>
                <ul class="service-intro__cards" data-animate="bottom">
                    <?php foreach ($cards as $index => $card) :
                        $card_title = $card['title'] ?? '';
                        $card_text = $card['text'] ?? '';
                        if ($card_title === '' && $card_text === '') {
                            continue;
                        }
                        $icon = $card_icons[$index] ?? '';
                    ?>
                        <li class="service-intro__card">
                            <?php if ($icon) : ?>
                                <span class="service-intro__card-icon"><?php echo gg_service_intro_svg($icon); ?></span>
                            <?php endif; ?>
                            <?php if ($card_title) : ?>
                                <span class="service-intro__card-title"><?php echo esc_html($card_title); ?></span>
                            <?php endif; ?>
                            <?php if ($card_text) : ?>
                                <span class="service-intro__card-text"><?php echo esc_html($card_text); ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($anchors) : ?>
                <nav class="service-intro__nav" aria-label="Разделы страницы" data-animate="bottom">
                    <?php foreach ($anchors as $anchor) :
                        $label = $anchor['label'] ?? '';
                        $url = trim($anchor['url'] ?? '');
                        if ($label === '' || $url === '') {
                            continue;
                        }
                        if ($url[0] !== '#') {
                            $url = '#' . ltrim($url, '#');
                        }
                        $anchor_id = strtolower(ltrim($url, '#'));
                        $icon = $anchor_icons[$anchor_id] ?? '';
                        $link_class = 'service-intro__link btn btn-secondary';
                    ?>
                        <a class="<?php echo esc_attr($link_class); ?>" href="<?php echo esc_url($url); ?>">
                            <?php if ($icon) : ?>
                                <?php echo gg_service_intro_svg($icon); ?>
                            <?php endif; ?>
                            <span><?php echo esc_html($label); ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</section>