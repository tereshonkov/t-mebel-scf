<?php

/**
 * Секция "Від чого залежить ціна": нумерованный список факторов.
 * Номера 01, 02... ставит код по порядку пунктов.
 */
defined('ABSPATH') || exit;

$title = get_sub_field('title');
$items = get_sub_field('items') ?: array();

// Пункты без названия и без текста не выводим.
$items = array_values(array_filter($items, function ($item) {
    return '' !== trim((string) ($item['lead'] ?? '')) || '' !== trim((string) ($item['text'] ?? ''));
}));

if (! $items) {
    return;
}
?>
<section class="fct">
    <div class="fct__inner">
        <?php if ($title) : ?>
            <h2 class="fct__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <ul class="fct__list">
            <?php foreach ($items as $i => $item) : ?>
                <li>
                    <span class="fct__num" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
                    <span>
                        <?php if (! empty($item['lead'])) : ?>
                            <strong><?php echo esc_html($item['lead']); ?></strong>
                        <?php endif; ?>
                        <?php echo esc_html($item['text'] ?? ''); ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>