<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<div class="woll">
    <header>
        <div class="container">
            <h1><?php echo esc_html(get_theme_mod('header_title', 'ВАША ЖИЗНЬ, ВАШ ВЫБОР: ПСИХОЛОГИЯ ДЛЯ КАЖДОГО')); ?></h1>
            <div class="line"></div>
            <p><?php echo esc_html(get_theme_mod('header_subtitle', 'Афонина (Скрябина) Анастасия - психолог, бизнес-коуч, педагог-психолог ГБОУ РИЛИ')); ?></p>
            
            <!-- Мобильная навигация -->
            <nav class="mobile-nav">
                <ul>
                    <li><a href="#about-me">Обо мне</a></li>
                    <li><a href="#work">С чем я работаю</a></li>
                    <li><a href="#prices">Стоимость</a></li>
                    <li><a href="#qualifications">Квалификация</a></li>
                    <li><a href="#contacts">Контакты</a></li>
                </ul>
            </nav>
            
            <!-- Кнопка мобильного меню -->
            <div class="mobile-menu">
                <div class="burger-btn">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            
            <!-- Основная навигация -->
            <nav class="nav">
                <ul>
                    <li><a href="#about-me">Обо мне</a></li>
                    <li><a href="#work">С чем я работаю</a></li>
                    <li><a href="#prices">Стоимость</a></li>
                    <li><a href="#qualifications">Квалификация</a></li>
                    <li><a href="#contacts">Контакты</a></li>
                </ul>
            </nav>
            
            <!-- Главное изображение -->
            <div class="hero-image">
                <?php if(get_theme_mod('hero_image')) : ?>
                    <img src="<?php echo esc_url(get_theme_mod('hero_image')); ?>" 
                         alt="<?php echo esc_attr(get_theme_mod('hero_image_alt', 'Книги по психологии')); ?>"
                         loading="lazy">
                <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/book.jpg" 
                         alt="Книги по психологии" 
                         loading="lazy">
                <?php endif; ?>
            </div>
        </div>
    </header>