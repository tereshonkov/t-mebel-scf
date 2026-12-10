<?php

/**
 * Секция "Стилі": фото на всю карточку, затемнение, плашка и заголовок сверху,
 * текст и круглая стрелка снизу. Ширина карточек чередуется сама:
 * 1-й ряд широкая + узкая (7/5), 2-й узкая + широкая (5/7) и так далее.
 * Если карточек нечётное число, последняя на всю ширину.
 */
defined('ABSPATH') || exit;

$eyebrow = get_sub_field('eyebrow');
$title   = get_sub_field('title');
$lead    = get_sub_field('lead');
$items   = get_sub_field('items') ?: array();
$note    = get_sub_field('note');

// Карточки без заголовка не выводим.
$items = array_values(array_filter($items, fn($item) => '' !== trim((string) ($item['title'] ?? ''))));
if (! $items) {
    return;
}

$count = count($items);

// Какую часть фото держать в кадре (поле focus)
$focus_map = array(
    'center' => '50% 50%',
    'left'   => '25% 50%',
    'right'  => '75% 50%',
    'top'    => '50% 25%',
    'bottom' => '50% 75%',
);

$arrow = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
?>
<section class="kstyle">
    <div class="kstyle__inner">

        <?php if ($eyebrow || $title || $lead) : ?>
            <div class="kn-head">
                <?php if ($eyebrow) : ?><div class="kn-eye"><?php echo esc_html($eyebrow); ?></div><?php endif; ?>
                <?php if ($title) : ?><h2 class="kn-h2"><?php echo esc_html($title); ?></h2><?php endif; ?>
                <?php if ($lead) : ?><p class="kn-lead"><?php echo esc_html($lead); ?></p><?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="kstyle__grid">
            <?php foreach ($items as $i => $item) :
                // Ширина: в чётных рядах широкая первая, в нечётных вторая; одиночная последняя на всю ширину
                if ($i === $count - 1 && 0 === $i % 2) {
                    $size = 'full';
                } else {
                    $row_even = (0 === intdiv($i, 2) % 2);
                    $first    = (0 === $i % 2);
                    $size     = ($row_even === $first) ? 'wide' : 'narrow';
                }

                $url    = $item['link']['url'] ?? '';
                $tag    = $url ? 'a' : 'div';
                $target = ! empty($item['link']['target']) ? ' target="_blank" rel="noopener"' : '';
                $img    = ! empty($item['image']) ? $item['image'] : 0;
                $pos    = $focus_map[$item['focus'] ?? 'center'] ?? $focus_map['center'];
            ?>
                <<?php echo $tag; ?> class="kstyle__card kstyle__card--<?php echo esc_attr($size); ?>" <?php echo $url ? ' href="' . esc_url($url) . '"' . $target : ''; ?>>

                    <?php if ($img) : ?>
                        <?php echo tm_image($img, 'large', array(
                            'class'   => 'kstyle__img',
                            'loading' => 'lazy',
                            'sizes'   => '(max-width: 640px) 100vw, (max-width: 900px) 50vw, 700px',
                            'style'   => 'object-position: ' . $pos,
                        )); ?>
                    <?php endif; ?>
                    <span class="kstyle__scrim" aria-hidden="true"></span>

                    <div class="kstyle__top">
                        <?php if (! empty($item['pill'])) : ?>
                            <span class="kn-pill"><?php echo esc_html($item['pill']); ?></span>
                        <?php endif; ?>
                        <h3 class="kn-h3">
                            <?php echo esc_html($item['title']); ?>
                            <?php if (! empty($item['accent'])) : ?><em><?php echo esc_html($item['accent']); ?></em><?php endif; ?>
                        </h3>
                    </div>

                    <div class="kstyle__bottom">
                        <?php if (! empty($item['text'])) : ?>
                            <p class="kstyle__text"><?php echo esc_html($item['text']); ?></p>
                        <?php endif; ?>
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

    </div>
</section>