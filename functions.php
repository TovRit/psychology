<?php
// Регистрация темы
function psychology_theme_setup() {
    // Поддержка различных функций WordPress
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['gallery', 'caption']);
    
    // Регистрация меню
    register_nav_menus([
        'primary' => __('Основное меню'),
        'mobile' => __('Мобильное меню')
    ]);
    
    // Размеры изображений
    add_image_size('work-slide', 400, 300, true);
    add_image_size('qualification-slide', 800, 600, true);
}
add_action('after_setup_theme', 'psychology_theme_setup');

// Регистрация меню (дополнительная функция)
function register_psychology_menus() {
    register_nav_menus([
        'primary' => __('Основное меню'),
        'mobile' => __('Мобильное меню')
    ]);
}
add_action('init', 'register_psychology_menus');

// Замена стандартного вывода меню
class Psychology_Walker_Nav_Menu extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = [], $id = 0) {
        $output .= '<li><a href="' . $item->url . '">' . $item->title . '</a></li>';
    }
}

// Подключение стилей и скриптов
function psychology_theme_scripts() {
    // Основной стиль
    wp_enqueue_style('psychology-style', get_stylesheet_uri());
    wp_enqueue_style('psychology-custom', get_template_directory_uri() . '/assets/css/style.css');
    
    // Скрипты
    wp_enqueue_script('psychology-menu', get_template_directory_uri() . '/assets/js/menu.js', [], '1.0', true);
    wp_enqueue_script('psychology-burger', get_template_directory_uri() . '/assets/js/burgerMenu.js', [], '1.0', true);
    wp_enqueue_script('psychology-line', get_template_directory_uri() . '/assets/js/line.js', [], '1.0', true);
}
add_action('wp_enqueue_scripts', 'psychology_theme_scripts');

// Кастомные типы записей
function create_custom_post_types() {
    register_post_type('work_items', [
        'labels' => [
            'name' => __('Направления работы'),
            'singular_name' => __('Направление')
        ],
        'public' => true,
        'has_archive' => false,
        'supports' => ['title', 'thumbnail', 'editor'], // Добавлен editor для текста
        'menu_icon' => 'dashicons-portfolio',
        'show_in_rest' => true, // Для работы с Gutenberg
        'publicly_queryable' => true
    ]);
    
    // Документы квалификации
    register_post_type('qualifications', [
        'labels' => [
            'name' => __('Документы квалификации'),
            'singular_name' => __('Документ')
        ],
        'public' => true,
        'has_archive' => false,
        'supports' => ['title', 'thumbnail'],
        'menu_icon' => 'dashicons-awards',
        'show_in_rest' => true
    ]);

}
add_action('init', 'create_custom_post_types');
add_action('init', 'create_custom_post_types');

// Настройки темы через Customizer
function psychology_customize_register($wp_customize) {
    // Общие настройки
    $wp_customize->add_section('general_settings', [
        'title' => __('Основные настройки'),
        'priority' => 20,
    ]);
    
    $wp_customize->add_setting('header_title', [
        'default' => 'ВАША ЖИЗНЬ, ВАШ ВЫБОР: ПСИХОЛОГИЯ ДЛЯ КАЖДОГО',
        'transport' => 'refresh'
    ]);
    $wp_customize->add_control('header_title_control', [
        'label' => __('Заголовок в шапке'),
        'section' => 'general_settings',
        'settings' => 'header_title',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('header_subtitle', [
        'default' => 'Афонина (Скрябина) Анастасия - психолог, бизнес-коуч, педагог-психолог ГБОУ РИЛИ',
        'transport' => 'refresh'
    ]);
    $wp_customize->add_control('header_subtitle_control', [
        'label' => __('Подзаголовок в шапке'),
        'section' => 'general_settings',
        'settings' => 'header_subtitle',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('hero_image');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_image_control', [
        'label' => __('Главное изображение'),
        'section' => 'general_settings',
        'settings' => 'hero_image'
    ]));

    // Секция "Обо мне"
    $wp_customize->add_section('about_section', [
        'title' => __('Секция "Обо мне"'),
        'priority' => 30,
    ]);
    
    $wp_customize->add_setting('about_title', ['default' => 'Обо мне']);
    $wp_customize->add_control('about_title_control', [
        'label' => __('Заголовок секции'),
        'section' => 'about_section',
        'settings' => 'about_title',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('about_subtitle', ['default' => 'Добро пожаловать на мой сайт!']);
    $wp_customize->add_control('about_subtitle_control', [
        'label' => __('Подзаголовок'),
        'section' => 'about_section',
        'settings' => 'about_subtitle',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('about_content', [
        'default' => 'Меня зовут Анастасия, и я являюсь психологом, бизнес-коучем и педагогом-психологом ГБОУ РИЛИ...',
        'transport' => 'refresh'
    ]);
    $wp_customize->add_control('about_content_control', [
        'label' => __('Основной текст'),
        'section' => 'about_section',
        'settings' => 'about_content',
        'type' => 'textarea'
    ]);
    
    $wp_customize->add_setting('about_stats', ['default' => 'Более 1200 часов индивидуальных консультаций']);
    $wp_customize->add_control('about_stats_control', [
        'label' => __('Статистика'),
        'section' => 'about_section',
        'settings' => 'about_stats',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('about_quote', [
        'default' => 'Моя цель – помочь вам разобраться в ваших чувствах и мыслях...',
        'transport' => 'refresh'
    ]);
    $wp_customize->add_control('about_quote_control', [
        'label' => __('Цитата'),
        'section' => 'about_section',
        'settings' => 'about_quote',
        'type' => 'textarea'
    ]);
    
    $wp_customize->add_setting('about_image');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_image_control', [
        'label' => __('Фотография'),
        'section' => 'about_section',
        'settings' => 'about_image'
    ]));

    // Секция "С чем я работаю"
    $wp_customize->add_section('work_section', [
        'title' => __('Секция "С чем я работаю"'),
        'priority' => 40,
    ]);
    
    $wp_customize->add_setting('work_title', ['default' => 'С чем я работаю']);
    $wp_customize->add_control('work_title_control', [
        'label' => __('Заголовок секции'),
        'section' => 'work_section',
        'settings' => 'work_title',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('work_description', ['default' => 'Картинки с текстом листаются']);
    $wp_customize->add_control('work_description_control', [
        'label' => __('Описание под заголовком'),
        'section' => 'work_section',
        'settings' => 'work_description',
        'type' => 'text'
    ]);

    // Секция "Цены"
    $wp_customize->add_section('prices_section', [
        'title' => __('Секция "Цены"'),
        'priority' => 50,
    ]);
    
    $wp_customize->add_setting('prices_title', ['default' => 'Стоимость']);
    $wp_customize->add_control('prices_title_control', [
        'label' => __('Заголовок секции'),
        'section' => 'prices_section',
        'settings' => 'prices_title',
        'type' => 'text'
    ]);
    
    // Настройки для цен подростков
    $wp_customize->add_setting('price_teen_title', ['default' => 'Диагностика/консультация для подростков']);
    $wp_customize->add_control('price_teen_title_control', [
        'label' => __('Заголовок (подростки)'),
        'section' => 'prices_section',
        'settings' => 'price_teen_title',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('price_teen_online', ['default' => '2000 руб.']);
    $wp_customize->add_control('price_teen_online_control', [
        'label' => __('Цена онлайн (подростки)'),
        'section' => 'prices_section',
        'settings' => 'price_teen_online',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('price_teen_offline', ['default' => '2500 руб.']);
    $wp_customize->add_control('price_teen_offline_control', [
        'label' => __('Цена очно (подростки)'),
        'section' => 'prices_section',
        'settings' => 'price_teen_offline',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('price_teen_duration', ['default' => '60 минут']);
    $wp_customize->add_control('price_teen_duration_control', [
        'label' => __('Длительность (подростки)'),
        'section' => 'prices_section',
        'settings' => 'price_teen_duration',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('price_teen_features', [
        'default' => "постановка вопроса\ndиагностика\nконсультация по результатам диагностики",
        'transport' => 'refresh'
    ]);
    $wp_customize->add_control('price_teen_features_control', [
        'label' => __('Что входит (подростки)'),
        'section' => 'prices_section',
        'settings' => 'price_teen_features',
        'type' => 'textarea'
    ]);
    
    // Настройки для цен взрослых
    $wp_customize->add_setting('price_adult_title', ['default' => 'Диагностика/консультация для взрослых']);
    $wp_customize->add_control('price_adult_title_control', [
        'label' => __('Заголовок (взрослые)'),
        'section' => 'prices_section',
        'settings' => 'price_adult_title',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('price_adult_online', ['default' => '2500 руб.']);
    $wp_customize->add_control('price_adult_online_control', [
        'label' => __('Цена онлайн (взрослые)'),
        'section' => 'prices_section',
        'settings' => 'price_adult_online',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('price_adult_offline', ['default' => '3000 руб.']);
    $wp_customize->add_control('price_adult_offline_control', [
        'label' => __('Цена очно (взрослые)'),
        'section' => 'prices_section',
        'settings' => 'price_adult_offline',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('price_adult_duration', ['default' => '60 минут']);
    $wp_customize->add_control('price_adult_duration_control', [
        'label' => __('Длительность (взрослые)'),
        'section' => 'prices_section',
        'settings' => 'price_adult_duration',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('price_adult_features', [
        'default' => "постановка вопроса\ndиагностика\nконсультация по результатам диагностики",
        'transport' => 'refresh'
    ]);
    $wp_customize->add_control('price_adult_features_control', [
        'label' => __('Что входит (взрослые)'),
        'section' => 'prices_section',
        'settings' => 'price_adult_features',
        'type' => 'textarea'
    ]);

    // Секция "Квалификация"
    $wp_customize->add_section('qualifications_section', [
        'title' => __('Секция "Квалификация"'),
        'priority' => 60,
    ]);
    
    $wp_customize->add_setting('qualifications_title', ['default' => 'Квалификация']);
    $wp_customize->add_control('qualifications_title_control', [
        'label' => __('Заголовок секции'),
        'section' => 'qualifications_section',
        'settings' => 'qualifications_title',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('qualifications_text', [
        'default' => "ФГБОУ ВО БГУ: \"Бизнес-коучинг...\"\nАНО \"НИИДПО\": \"Эмоциональные нарушения...\"",
        'transport' => 'refresh'
    ]);
    $wp_customize->add_control('qualifications_text_control', [
        'label' => __('Текст квалификации'),
        'section' => 'qualifications_section',
        'settings' => 'qualifications_text',
        'type' => 'textarea'
    ]);
    
    $wp_customize->add_setting('qualifications_slider_text', ['default' => 'Листаются мои документы']);
    $wp_customize->add_control('qualifications_slider_text_control', [
        'label' => __('Текст над слайдером'),
        'section' => 'qualifications_section',
        'settings' => 'qualifications_slider_text',
        'type' => 'text'
    ]);

    // Секция "Контакты"
    $wp_customize->add_section('contacts_section', [
        'title' => __('Секция "Контакты"'),
        'priority' => 70,
    ]);
    
    $wp_customize->add_setting('contacts_title', ['default' => 'Контакты']);
    $wp_customize->add_control('contacts_title_control', [
        'label' => __('Заголовок секции'),
        'section' => 'contacts_section',
        'settings' => 'contacts_title',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('contacts_image');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'contacts_image_control', [
        'label' => __('Изображение в контактах'),
        'section' => 'contacts_section',
        'settings' => 'contacts_image'
    ]));
    
    $wp_customize->add_setting('contact_button_text', ['default' => 'Записаться на консультацию']);
    $wp_customize->add_control('contact_button_text_control', [
        'label' => __('Текст кнопки'),
        'section' => 'contacts_section',
        'settings' => 'contact_button_text',
        'type' => 'text'
    ]);
    
    $wp_customize->add_setting('contact_button_link', ['default' => '#']);
    $wp_customize->add_control('contact_button_link_control', [
        'label' => __('Ссылка кнопки'),
        'section' => 'contacts_section',
        'settings' => 'contact_button_link',
        'type' => 'url'
    ]);
    
    $wp_customize->add_setting('contacts_text', [
        'default' => 'Если вы готовы сделать первый шаг к изменениям и улучшению качества своей жизни...',
        'transport' => 'refresh'
    ]);
    $wp_customize->add_control('contacts_text_control', [
        'label' => __('Текст контактов'),
        'section' => 'contacts_section',
        'settings' => 'contacts_text',
        'type' => 'textarea'
    ]);
    
    // Социальные сети
    $wp_customize->add_setting('whatsapp_url', ['default' => '#']);
    $wp_customize->add_control('whatsapp_url_control', [
        'label' => __('WhatsApp URL'),
        'section' => 'contacts_section',
        'settings' => 'whatsapp_url',
        'type' => 'url'
    ]);
    
    $wp_customize->add_setting('telegram_url', ['default' => '#']);
    $wp_customize->add_control('telegram_url_control', [
        'label' => __('Telegram URL'),
        'section' => 'contacts_section',
        'settings' => 'telegram_url',
        'type' => 'url'
    ]);
    
    $wp_customize->add_setting('tiktok_url', ['default' => '#']);
    $wp_customize->add_control('tiktok_url_control', [
        'label' => __('TikTok URL'),
        'section' => 'contacts_section',
        'settings' => 'tiktok_url',
        'type' => 'url'
    ]);
}
add_action('customize_register', 'psychology_customize_register');

// SEO оптимизация
function psychology_seo_meta() {
    echo '<meta name="description" content="' . esc_attr(get_bloginfo('description')) . '">';
    echo '<meta name="author" content="Афонина (Скрябина) Анастасия">';
    echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '">';
    
    // Open Graph
    echo '<meta property="og:title" content="' . esc_attr(get_bloginfo('name')) . '">';
    echo '<meta property="og:description" content="' . esc_attr(get_bloginfo('description')) . '">';
    echo '<meta property="og:url" content="' . esc_url(home_url('/')) . '">';
    echo '<meta property="og:type" content="website">';
    
    // Twitter Card
    echo '<meta name="twitter:card" content="summary_large_image">';
}
add_action('wp_head', 'psychology_seo_meta');