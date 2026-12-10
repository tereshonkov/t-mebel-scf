<?php

/**
 * Секция "Форми": карточки с текстом, схемой вида сверху, фото и плашкой.
 * Схему рисует код по полю plan (line / corner / u / island / none).
 * Карточка со ссылкой кликабельна целиком, без ссылки это обычный блок.
 * Под сеткой необязательный текст и до двух кнопок (калькулятор, #popup).
 */
defined('ABSPATH') || exit;

$eyebrow = get_sub_field('eyebrow');
$title   = get_sub_field('title');
$lead    = get_sub_field('lead');
$items   = get_sub_field('items') ?: array();
$note    = get_sub_field('note');
$btn_1   = get_sub_field('button_1');
$btn_2   = get_sub_field('button_2');

// Карточки без заголовка не выводим.
$items = array_values(array_filter($items, fn($item) => '' !== trim((string) ($item['title'] ?? ''))));
if (! $items) {
    return;
}

// Схемы вида сверху: комната и шкафы. Координаты как в макете (поле 96x96): x, y, ширина, высота.
$plans = array(
    'line'   => array(
        'rects' => array(array(21, 21, 54, 14)),
        'label' => tm_t('План: шафи вздовж однієї стіни', 'План: шкафы вдоль одной стены'),
    ),
    'corner' => array(
        'rects' => array(array(21, 21, 54, 14), array(21, 21, 14, 54)),
        'label' => tm_t('План: шафи вздовж двох стін', 'План: шкафы вдоль двух стен'),
    ),
    'u'      => array(
        'rects' => array(array(21, 21, 54, 14), array(21, 21, 14, 54), array(61, 21, 14, 54)),
        'label' => tm_t('План: шафи вздовж трьох стін', 'План: шкафы вдоль трёх стен'),
    ),
    'island' => array(
        'rects' => array(array(21, 21, 54, 14), array(34, 50, 32, 14)),
        'label' => tm_t('План: шафи вздовж стіни та острів посередині', 'План: шкафы вдоль стены и остров посередине'),
    ),
);

$arrow = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
?>
<section class="kshape">
    <div class="kshape__inner">

        <?php if ($eyebrow || $title || $lead) : ?>
            <div class="kn-head">
                <?php if ($eyebrow) : ?><div class="kn-eye"><?php echo esc_html($eyebrow); ?></div><?php endif; ?>
                <?php if ($title) : ?><h2 class="kn-h2"><?php echo esc_html($title); ?></h2><?php endif; ?>
                <?php if ($lead) : ?><p class="kn-lead"><?php echo esc_html($lead); ?></p><?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="kshape__grid">
            <?php foreach ($items as $item) :
                $url    = $item['link']['url'] ?? '';
                $tag    = $url ? 'a' : 'div';
                $target = ! empty($item['link']['target']) ? ' target="_blank" rel="noopener"' : '';
                $plan   = $plans[$item['plan'] ?? ''] ?? null;
                $img    = ! empty($item['image']) ? $item['image'] : 0;
                $class  = 'kshape__card' . ($img ? '' : ' kshape__card--nophoto');
            ?>
                <<?php echo $tag; ?> class="<?php echo esc_attr($class); ?>" <?php echo $url ? ' href="' . esc_url($url) . '"' . $target : ''; ?>>

                    <div class="kshape__top">
                        <div class="kshape__side">
                            <?php if (! empty($item['text'])) : ?>
                                <p class="kshape__text"><?php echo esc_html($item['text']); ?></p>
                            <?php endif; ?>

                            <?php if ($plan) : ?>
                                <svg class="kshape__plan" viewBox="0 0 96 96" role="img" aria-label="<?php echo esc_attr($plan['label']); ?>">
                                    <rect x="18" y="18" width="60" height="60" rx="3" fill="#FFFDF9" stroke="#8A5A2E" stroke-width="1.5" />
                                    <g fill="#4A2E1E">
                                        <?php foreach ($plan['rects'] as $r) : ?>
                                            <rect x="<?php echo (int) $r[0]; ?>" y="<?php echo (int) $r[1]; ?>" width="<?php echo (int) $r[2]; ?>" height="<?php echo (int) $r[3]; ?>" rx="2" />
                                        <?php endforeach; ?>
                                    </g>
                                </svg>
                            <?php endif; ?>
                        </div>

                        <?php if ($img) : ?>
                            <span class="kshape__photo">
                                <?php echo tm_image($img, 'large', array('loading' => 'lazy', 'sizes' => '(max-width: 640px) 100vw, (max-width: 900px) 50vw, 300px')); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="kshape__bottom">
                        <div class="kshape__name">
                            <?php if (! empty($item['pill'])) : ?>
                                <span class="kn-pill"><?php echo esc_html($item['pill']); ?></span>
                            <?php endif; ?>
                            <h3 class="kn-h3">
                                <?php echo esc_html($item['title']); ?>
                                <?php if (! empty($item['accent'])) : ?><em><?php echo esc_html($item['accent']); ?></em><?php endif; ?>
                            </h3>
                        </div>
                        <?php if ($url) : ?>
                            <span class="kn-go"><?php echo $arrow; // phpcs:ignore — статичный SVG 
                                                ?></span>
                        <?php endif; ?>
                    </div>

                </<?php echo $tag; ?>>
            <?php endforeach; ?>
        </div>

        <?php if ($note) : ?>
            <p class="kn-note"><?php echo esc_html($note); ?></p>
        <?php endif; ?>

        <?php if (! empty($btn_1['url']) || ! empty($btn_2['url'])) : ?>
            <div class="kn-btns">
                <?php echo tm_link($btn_1, 'kn-cta'); ?>
                <?php echo tm_link($btn_2, 'kn-cta kn-cta--ghost'); ?>
            </div>
        <?php endif; ?>

    </div>
</section>