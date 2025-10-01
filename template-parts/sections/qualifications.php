<?php
/**
 * Секция "Квалификация"
 */

$qualifications_text = get_theme_mod('qualifications_text', 
    "ФГБОУ ВО БГУ: \"Бизнес-коучинг: технологии работы с отдельными сотрудниками, командами и организациями в интернет-пространстве\".\n
    АНО \"НИИДПО\": \"Эмоциональные нарушения в младшем школьном возрасте: технологии индивидуальной коррекционно-развивающей работы\".\n
    АНО НИИДПО: \"Когнитивно-поведенческая терапия как метод психокоррекционного воздействия при аддиктивном и суицидальном поведении, тревожно-депрессивных расстройствах\".\n
    АНО \"НИИДПО\": \"Эмоциональные нарушения подросткового возраста: технологии индивидуальной коррекционно-развивающей работы\".\n
    АНО ДПО \"МИПОПП\": \"Практические техники телесно-ориентированного подхода в психологии\".\n
    ФГОС ДО ГАУ ДПО ИРО РБ \"Основные направления профориентационной работы с обучающимися в образовательной организации\".\n
    ФГБОУ ВО МГППУ: \"Отклоняющееся поведение обучающихся и способы его комплексной коррекции\"."
);

$qualification_docs = get_posts([
    'post_type' => 'qualifications',
    'numberposts' => -1,
    'orderby' => 'date',
    'order' => 'ASC'
]);
?>

<section class="qualifications" id="qualifications">
    <h2><?php echo esc_html(get_theme_mod('qualifications_title', 'Квалификация')); ?></h2>
    <div class="qualifications-container">
        <div class="qualifications-text">
            <?php echo wpautop(esc_textarea($qualifications_text)); ?>
        </div>
        <div class="qualifications-image slider-container">
    <?php
    $docs = get_posts([
        'post_type' => 'qualifications',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC'
    ]);
    
    if ($docs) : ?>
        <div class="slides">
            <?php foreach ($docs as $doc) : 
                $image = get_the_post_thumbnail_url($doc->ID, 'qualification-slide');
                if ($image) : ?>
                    <img src="<?php echo esc_url($image); ?>" 
                         alt="<?php echo esc_attr(get_the_title($doc->ID)); ?>" 
                         class="slide"
                         loading="lazy">
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <p>Документы не найдены. Добавьте их в админ-панели.</p>
    <?php endif; ?>
    
    <button class="slider-button prev">Предыдущий</button>
    <button class="slider-button next">Следующий</button>
</div>
    </div>
</section>