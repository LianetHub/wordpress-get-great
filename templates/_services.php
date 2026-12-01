<?php
$source = get_field('services_source') ?: 'global';
$prefix = ($source === 'global') ? 'option' : $block['id'];

$show_block = get_field('show_services', $prefix);

if (!$show_block) {
    if (is_admin()) render_global_block_notice('Наши услуги (Скрыто)');
    return;
}

if (is_admin() && $source === 'global' && get_current_screen()->base !== 'toplevel_page_theme-general-settings2') {
    render_global_block_notice('Наши услуги');
    return;
}

$hint = get_field('services_hint', $prefix) ?: "что мы делаем";
$title = get_field('services_title', $prefix) ?: "Наши услуги";
$subtitle = get_field('services_subtitle', $prefix);
$is_exhibition = gg_is_exhibition_service();
$instance_id = wp_unique_id('services-');

    $services_list = get_field('services_list', $prefix);
    $show_services_button = get_field('show_services_button', $prefix);
    $services_button = get_field('services_button', $prefix);
    // Unfilled ACF groups still contain defaults, so test the usable content.
    $has_button_content = static function ($button) {
        if (empty($button) || !is_array($button)) return false;
        $text = $button['btn_txt'] ?? '';
        if (!empty($button['is_link'])) {
            $link = $button['btn_link'] ?? '';
            $url = is_array($link) ? ($link['url'] ?? '') : $link;
            if (!$text && is_array($link)) $text = $link['title'] ?? '';
            return !empty($text) && !empty($url);
        }
        return !empty($text) && !empty($button['btn_popup']);
    };
    $has_section_cta = $show_services_button && $has_button_content($services_button['btn'] ?? []);

    if ($services_list) :
        $all_items = [];

    $manual_active_index = -1;
    foreach ($services_list as $index => $item) {
        if (!empty($item['is_active_service'])) {
            $manual_active_index = $index;
            break;
        }
    }

    foreach ($services_list as $index => $item) {
        $unique_id = $instance_id . '-service-' . $index;
        $img = $item['project_image'] ?? '';
        $img_url = is_array($img) ? $img['url'] : $img;

        $is_active = ($manual_active_index !== -1) ? ($index === $manual_active_index) : ($index === 0);

        $all_items[] = [
            'id'           => $unique_id,
            'name'         => $item['service_name'],
            'description'  => $item['service_description'],
            'active'       => $is_active ? 'active' : '',
            'extra'        => $is_exhibition && !empty($item['is_extra']),
            'project'      => [
                'title'    => $item['project_title'],
                'text'     => $item['project_text'],
                'btn_data' => $item['project_button'] ?? [],
                'img'      => $img_url,
                'image'    => is_array($img) ? $img : null,
            ]
        ];
    }

    $split_columns = function ($items) {
        $left = [];
        $right = [];
        $total = count($items);

        foreach ($items as $index => $item) {
            $number = $index + 1;
            if ($total % 2 !== 0 && $number === $total) {
                $right[] = $item;
            } elseif ($number % 2 !== 0) {
                $left[] = $item;
            } else {
                $right[] = $item;
            }
        }

        return [$left, $right];
    };

    if ($is_exhibition) {
        $main_items = array_values(array_filter($all_items, static function ($item) {
            return !$item['extra'];
        }));
        $extra_items = array_values(array_filter($all_items, static function ($item) {
            return $item['extra'];
        }));
        $left_count = min(count($main_items), (int) ceil(count($all_items) / 2));
        $left_column = array_slice($main_items, 0, $left_count);
        $right_column = array_merge(array_slice($main_items, $left_count), $extra_items);
    } else {
        [$left_column, $right_column] = $split_columns($all_items);
    }

    $render_service_button = function ($item, $side = 'right') use ($is_exhibition, $instance_id) {
        ?>
        <button type="button" data-da="#<?php echo esc_attr($instance_id); ?>-mobile, 1199.98" class="services__item swiper-slide <?php echo esc_attr($item['active']); ?>" data-project-id="<?php echo esc_attr($item['id']); ?>" aria-pressed="<?php echo $item['active'] ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr($item['id']); ?>">
            <span class="services__item-caption<?php echo !$is_exhibition ? ' icon-arrow-' . esc_attr($side) : ''; ?>">
                <?php echo esc_html($item['name']); ?>
            </span>
            <?php if ($item['extra']) : ?><span class="services__item-note">Дополнительная услуга</span><?php endif; ?>
            <span class="services__item-desc"><?php echo esc_html($item['description']); ?></span>
        </button>
        <?php
    };
?>

    <section id="services" class="services<?php echo $is_exhibition ? ' services--exhibition' : ''; ?>">
        <div class="services__wrapper">
            <div class="container">
                <div class="services__header">
                    <?php if ($hint): echo '<div  data-animate="bottom" class="services__hint hint">' . esc_html($hint) . '</div>';
                    endif; ?>
                    <?php if ($title): echo '<h2  data-animate="bottom" class="services__title title-lg">' . esc_html($title) . '</h2>';
                    endif; ?>
                    <?php if ($subtitle): echo '<p  data-animate="bottom" class="services__subtitle subtitle">' . esc_html($subtitle) . '</p>';
                    endif; ?>
                </div>

                <div class="services__content">
                    <?php if ($is_exhibition) : ?>
                    <div class="services__mobile services__slider swiper">
                        <div id="<?php echo esc_attr($instance_id); ?>-mobile" class="services__slider-wrapper swiper-wrapper"></div>
                    </div>
                    <?php endif; ?>
                    <div class="services__column" data-animate="bottom">
                        <div class="services__items">
                            <?php foreach ($left_column as $item) : ?>
                                <?php $render_service_button($item); ?>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($show_services_button && !$is_exhibition): ?>
                            <div class="services__column-bottom" data-da="#<?php echo esc_attr($instance_id); ?>-bottom, 1199.98">
                                <?php
                                $btn_field = get_field('services_button', $prefix);
                                if ($btn_field && !empty($btn_field['btn'])):
                                    get_template_part('templates/components/button', null, [
                                        'data'  => $btn_field['btn'],
                                        'class' => 'services__btn',
                                    ]);
                                endif;
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="services__projects" data-animate="bottom">
                        <?php foreach ($all_items as $item) :
                            $proj = $item['project'];
                            $project_button = $proj['btn_data']['btn'] ?? [];
                            if ($is_exhibition && !$has_button_content($project_button)) {
                                $project_button = ['btn_txt' => 'Обсудить состав работ', 'btn_popup' => '#discuss-project', 'btn_style' => 'primary'];
                            }
                            $show_project_button = !empty($project_button) && !($is_exhibition && $has_section_cta);
                        ?>
                            <div id="<?php echo esc_attr($item['id']); ?>" class="services__project <?php echo $item['active']; ?><?php echo empty($proj['img']) ? ' services__project--text' : ''; ?>" data-project-target="<?php echo $item['id']; ?>">
                                <?php if (!empty($proj['img'])): ?>
                                    <span class="services__project-image">
                                        <img src="<?php echo esc_url($proj['img']); ?>" alt="<?php echo esc_attr(gg_img_alt($proj['image'] ?? null, ($proj['title'] ?? '') ?: ($item['name'] ?? ''))); ?>">
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($proj['title']) || !empty($proj['text']) || $show_project_button): ?>
                                    <div class="services__project-info">
                                        <?php if (!empty($proj['title'])): ?>
                                            <div class="services__project-name"><?php echo esc_html($proj['title']); ?></div>
                                        <?php endif; ?>

                                        <?php if (!empty($proj['text'])): ?>
                                            <div class="services__project-desc"><?php echo esc_html($proj['text']); ?></div>
                                        <?php endif; ?>

                                        <?php if ($show_project_button):
                                            get_template_part('templates/components/button', null, [
                                                'data'  => $project_button,
                                                'class' => 'services__project-btn',
                                            ]);
                                        endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($right_column) : ?>
                    <div class="services__column" data-animate="bottom">
                        <div class="services__items">
                            <?php foreach ($right_column as $item) : ?>
                                <?php $render_service_button($item, 'left'); ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if ($is_exhibition && $has_section_cta) : ?>
                    <div class="services__cta" data-animate="bottom">
                        <?php
                        $btn_field = get_field('services_button', $prefix);
                        if (!empty($btn_field['btn'])) {
                            get_template_part('templates/components/button', null, ['data' => $btn_field['btn'], 'class' => 'services__btn']);
                        }
                        ?>
                    </div>
                <?php endif; ?>
                <?php if (!$is_exhibition) : ?>
                <div id="<?php echo esc_attr($instance_id); ?>-bottom" class="services__bottom" data-animate="bottom">
                    <div class="services__slider swiper">
                        <div id="<?php echo esc_attr($instance_id); ?>-mobile" class="services__slider-wrapper swiper-wrapper"></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
