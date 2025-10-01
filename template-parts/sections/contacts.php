<?php
/**
 * Секция "Контакты"
 */
?>

<section class="contacts" id="contacts" itemscope itemtype="http://schema.org/LocalBusiness">
    <h2><?php echo esc_html(get_theme_mod('contacts_title', 'Контакты')); ?></h2>
    <div class="contacts-image">
        <?php if(get_theme_mod('contacts_image')) : ?>
            <img src="<?php echo esc_url(get_theme_mod('contacts_image')); ?>" 
                 alt="<?php echo esc_attr(get_theme_mod('contacts_image_alt', 'Контактная информация')); ?>"
                 loading="lazy">
        <?php else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/Phone.jpg" 
                 alt="Контактная информация"
                 loading="lazy">
        <?php endif; ?>
    </div>
    <div class="contacts-container">
        <div class="contacts-info">
            <a href="<?php echo esc_url(get_theme_mod('contact_button_link', '#')); ?>" 
               class="contact-button" 
               itemprop="url">
               <?php echo esc_html(get_theme_mod('contact_button_text', 'Записаться на консультацию')); ?>
            </a>
            <p itemprop="description">
                <?php echo esc_html(get_theme_mod('contacts_text', 'Если вы готовы сделать первый шаг к изменениям и улучшению качества своей жизни, не стесняйтесь связаться со мной. Я здесь, чтобы поддержать вас на вашем пути.')); ?>
            </p>
        </div>
        <div class="social-icons">
            <span class="social-line"></span>
            <?php 
            $socials = [
                'whatsapp' => [
                    'icon' => 'icons8-whatsapp.svg',
                    'url' => get_theme_mod('whatsapp_url', '#')
                ],
                'telegram' => [
                    'icon' => 'icons8-телеграм.svg',
                    'url' => get_theme_mod('telegram_url', '#')
                ],
                'tiktok' => [
                    'icon' => 'icons8-тикток.svg',
                    'url' => get_theme_mod('tiktok_url', '#')
                ]
            ];
            
            foreach ($socials as $network => $data) : ?>
                <div class="icon-item">
                    <span class="social-line"></span>
                    <span>
                        <a href="<?php echo esc_url($data['url']); ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           aria-label="<?php echo esc_attr(ucfirst($network)); ?>">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/<?php echo esc_attr($data['icon']); ?>" 
                                 alt="<?php echo esc_attr(ucfirst($network)); ?>">
                        </a>
                    </span>
                    <span class="social-line"></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>