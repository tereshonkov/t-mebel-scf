<?php

/**
 * Секция "Що входить у ціну": заголовок и плашка слева,
 * справа белая карточка с двумя списками (входить / не входить).
 * Пункты списков: каждый с новой строки в обычном текстовом поле.
 */
defined('ABSPATH') || exit;

$title = get_sub_field('title');
$note  = get_sub_field('note');

// Текст из поля превращаем в массив пунктов: режем по строкам, пустые выкидываем.
$to_list = function ($text) {
    $lines = preg_split('/\r\n|\r|\n/u', (string) $text);
    return array_values(array_filter(array_map('trim', $lines), 'strlen'));
};

$included = $to_list(get_sub_field('included'));
$excluded = $to_list(get_sub_field('excluded'));

if (! $included && ! $excluded) {
    return;
}

$icon_ok = '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
$icon_no = '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" aria-hidden="true"><path d="M7 7l10 10M17 7L7 17"/></svg>';

$groups = array(
    array(tm_t('Входить', 'Входит'), $included, 'ok', $icon_ok),
    array(tm_t('Не входить', 'Не входит'), $excluded, 'no', $icon_no),
);
?>
<section class="incl">
    <div class="incl__inner">
        <div class="incl__head">
            <?php if ($title) : ?>
                <h2 class="incl__title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            <?php if ($note) : ?>
                <span class="incl__note"><?php echo esc_html($note); ?></span>
            <?php endif; ?>
        </div>

        <div class="incl__box">
            <?php foreach ($groups as list($label, $items, $type, $icon)) : ?>
                <?php if (! $items) {
                    continue;
                } ?>
                <div class="incl__col">
                    <div class="incl__label"><?php echo esc_html($label); ?></div>
                    <ul class="incl__list">
                        <?php foreach ($items as $item) : ?>
                            <li>
                                <span class="incl__ico incl__ico--<?php echo esc_attr($type); ?>"><?php echo $icon; // SVG из кода выше. 
                                                                                                    ?></span>
                                <span><?php echo esc_html($item); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>