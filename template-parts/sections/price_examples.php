<?php

/**
 * Секция "Приклади цін": карточки с ценой из калькулятора.
 * В карточке выбираются только форма и длина. Сумму код берёт
 * из tm_calc_compute() по самой нижней комплектации, поэтому
 * она всегда совпадает с калькулятором. Наружу идёт только "від ...".
 */
defined('ABSPATH') || exit;

if (! function_exists('tm_calc_compute')) {
    return;
}

$title = get_sub_field('title');
$note  = get_sub_field('note');
$items = get_sub_field('items') ?: array();

$names = array(
    'straight' => tm_t('Пряма кухня', 'Прямая кухня'),
    'corner'   => tm_t('Кутова кухня', 'Угловая кухня'),
    'u'        => tm_t('П-подібна кухня', 'П-образная кухня'),
    'island'   => tm_t('Кухня з островом', 'Кухня с островом'),
);

$cards = array();
foreach ($items as $item) {
    $shape  = $item['shape'] ?? '';
    $length = (float) ($item['length'] ?? 0);
    if (! isset($names[$shape]) || $length <= 0) {
        continue;
    }

    // Самая нижняя комплектация, как на старте калькулятора.
    $r = tm_calc_compute(array(
        'shape'    => $shape,
        'length'   => $length,
        'facade'   => 'basic',
        'top'      => 'dsp',
        'hardware' => 'standard',
    ));

    // 3.5 -> "3,5", 3 -> "3".
    $len_text = rtrim(rtrim(number_format($length, 1, ',', ''), '0'), ',');

    $cards[] = array(
        'name' => $names[$shape] . ' ' . $len_text . ' ' . tm_t('м', 'м'),
        'sum'  => tm_t('від', 'от') . ' ' . number_format($r['min'], 0, '', "\u{00A0}") . ' ' . tm_t('грн', 'грн'),
    );
}

if (! $cards) {
    return;
}
?>
<section class="pex">
    <div class="pex__inner">
        <?php if ($title) : ?>
            <h2 class="pex__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <div class="pex__grid">
            <?php foreach ($cards as $card) : ?>
                <div class="pex__card">
                    <div class="pex__name"><?php echo esc_html($card['name']); ?></div>
                    <div class="pex__sum"><?php echo esc_html($card['sum']); ?></div>
                    <div class="pex__sub"><?php echo esc_html(tm_t('з доставкою і монтажем', 'с доставкой и монтажом')); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($note) : ?>
            <p class="pex__note"><?php echo esc_html($note); ?></p>
        <?php endif; ?>
    </div>
</section>