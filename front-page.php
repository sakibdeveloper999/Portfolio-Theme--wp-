<?php
/**
 * The front page template file
 */
get_header();
?>

<div id="page" class="site">
    <?php 
    // Hero Section
    get_template_part('template-parts/hero-section');
    
    // About Section
    get_template_part('template-parts/about-section');
    
    // Skills Section
    get_template_part('template-parts/skills-section');
    
    // Projects Section
    get_template_part('template-parts/projects-section');
    
    // Blog Section (added via hook)
    do_action('developerportfolio_after_projects_section');
    
    // Contact Section
    get_template_part('template-parts/contact-section');
    ?>
</div>

<?php get_footer(); ?>