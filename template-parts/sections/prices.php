<?php
/**
 * Секция "Стоимость"
 */

$prices = [
    'teen' => [
        'title' => get_theme_mod('price_teen_title', 'Диагностика/консультация для подростков'),
        'online' => get_theme_mod('price_teen_online', '2000 руб.'),
        'offline' => get_theme_mod('price_teen_offline', '2500 руб.'),
        'duration' => get_theme_mod('price_teen_duration', '60 минут'),
        'features' => get_theme_mod('price_teen_features', "постановка вопроса\ndиагностика\nконсультация по результатам диагностики")
    ],
    'adult' => [
        'title' => get_theme_mod('price_adult_title', 'Диагностика/консультация для взрослых'),
        'online' => get_theme_mod('price_adult_online', '2500 руб.'),
        'offline' => get_theme_mod('price_adult_offline', '3000 руб.'),
        'duration' => get_theme_mod('price_adult_duration', '60 минут'),
        'features' => get_theme_mod('price_adult_features', "постановка вопроса\ndиагностика\nконсультация по результатам диагностики")
    ]
];
?>

<section class="prices" id="prices">
    <h2><?php echo esc_html(get_theme_mod('prices_title', 'Стоимость')); ?></h2>
    <div class="prices-container">
        <?php foreach ($prices as $price) : ?>
        <div class="price-item" itemscope itemtype="http://schema.org/Offer">
            <h3 itemprop="name"><?php echo esc_html($price['title']); ?></h3>
            <p itemprop="price"><?php echo esc_html($price['online']); ?> <span>Онлайн</span></p>
            <p itemprop="price"><?php echo esc_html($price['offline']); ?> <span>Очно</span></p>
            <p>Длительность: <span itemprop="eligibleDuration"><?php echo esc_html($price['duration']); ?></span></p>
            <p>В первую встречу:
                <ul>
                    <?php foreach (explode("\n", $price['features']) as $feature) : ?>
                        <li itemprop="description"><?php echo esc_html($feature); ?></li>
                    <?php endforeach; ?>
                </ul>
            </p>
        </div>
        <?php endforeach; ?>
    </div>
</section>