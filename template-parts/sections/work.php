<?php
/**
 * Секция "С чем я работаю"
 */

$work_items = get_posts([
    'post_type' => 'work_items',
    'numberposts' => -1,
    'orderby' => 'date',
    'order' => 'ASC'
]);
?>

<section class="work" id="work">
    <h2><?php echo esc_html(get_theme_mod('work_title', 'С чем я работаю')); ?></h2>
    
    <?php 
    $work_items = get_posts([
        'post_type' => 'work_items',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC'
    ]);
    
    if ($work_items) : ?>
        <div class="slider-container">
            <div class="slides">
                <?php foreach ($work_items as $item) : 
                    $image = get_the_post_thumbnail_url($item->ID, 'work-slide');
                    if ($image) : ?>
                        <div class="work-item slide">
                            <img src="<?php echo esc_url($image); ?>" 
                                 alt="<?php echo esc_attr(get_the_title($item->ID)); ?>"
                                 loading="lazy">
                            <h3><?php echo esc_html(get_the_title($item->ID)); ?></h3>
                            <div class="work-description">
                                <?php echo wpautop(get_post_field('post_content', $item->ID)); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <button class="slider-button prev">Предыдущий</button>
            <button class="slider-button next">Следующий</button>
        </div>
    <?php else : ?>
        <p class="no-items">Пока нет добавленных направлений работы.</p>
    <?php endif; ?>
</section>