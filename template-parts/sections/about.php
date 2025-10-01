<?php
/**
 * Секция "Обо мне"
 */
$about_data = get_theme_mod('about_section', [
    'title' => 'Обо мне',
    'subtitle' => '',
    'content' => '', // ваш текст
    'stats' => '',
    'quote' => '',
    'image' => get_template_directory_uri().'/img/Anastasia.jpg'
]);
?>

<section class="about-me" id="about-me">
    <h2><?php echo esc_html($about_data['title']); ?></h2>
    <div class="about-container">
        <div class="about-text">
    <h3><?php echo esc_html(get_theme_mod('about_subtitle', 'Добро пожаловать на мой сайт!')); ?></h3>
    <div itemprop="description">
        <?php echo wpautop(get_theme_mod('about_content', 'Текст по умолчанию...')); ?>
    </div>
    <p><big><?php echo esc_html(get_theme_mod('about_stats', 'Более 1200 часов индивидуальных консультаций')); ?></big></p>
</div>
        <div class="quote">
    <p><?php echo esc_html(get_theme_mod('about_quote', 'Моя цель – помочь вам...')); ?></p>
    <?php $about_image = get_theme_mod('about_image'); ?>
    <?php if ($about_image) : ?>
        <img src="<?php echo esc_url($about_image); ?>" 
             alt="<?php echo esc_attr(get_theme_mod('about_image_alt', 'Фотография Анастасии')); ?>"
             loading="lazy">
    <?php else : ?>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/Anastasia.jpg" 
             alt="Фотография Анастасии"
             loading="lazy">
    <?php endif; ?>
</div>
    </div>
</section>