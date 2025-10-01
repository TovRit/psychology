<?php
/**
 * Template Name: Psychology Main Page
 */

get_header();
?>

<div class="woll" itemscope itemtype="http://schema.org/ProfessionalService">
    <?php get_template_part('template-parts/header'); ?>
    
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <?php get_template_part('template-parts/sections/about'); ?>
            <?php get_template_part('template-parts/sections/work'); ?>
            <?php get_template_part('template-parts/sections/prices'); ?>
            <?php get_template_part('template-parts/sections/qualifications'); ?>
            <?php get_template_part('template-parts/sections/contacts'); ?>
        </article>
    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>