<?php
/**
 * Template Name: About Page
 * Description: Custom about page template
 */
get_header();
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="page-subtitle">Learn more about my journey, skills, and experience</p>
    </div>
</div>

<div class="about-page-content">
    <div class="container">
        <div class="about-page-grid">
            <div class="about-image fade-in-left">
                <?php
                $about_image = get_theme_mod('developerportfolio_about_image', '');
                if ($about_image) :
                ?>
                    <img src="<?php echo esc_url($about_image); ?>" alt="About Me">
                <?php else : ?>
                    <?php
                    $default_about_image = get_template_directory_uri() . '/assets/images/about.jpg';
                    $about_placeholder = developerportfolio_generate_about_placeholder();
                    ?>
                    <img src="<?php echo esc_url($default_about_image); ?>" 
                         alt="About Me"
                         onerror="this.src='<?php echo $about_placeholder; ?>'; this.onerror=null;">
                <?php endif; ?>
            </div>
            
            <div class="about-text fade-in-right">
                <h2>My Story</h2>
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        the_content();
                    endwhile;
                else :
                ?>
                    <p class="lead">I'm a passionate developer with over 5 years of experience creating digital solutions that make a difference. My journey started with a curiosity about how websites work, and it has evolved into a career dedicated to building exceptional user experiences.</p>
                    
                    <p>I believe in the power of clean code, thoughtful design, and continuous learning. Every project is an opportunity to solve problems creatively and deliver value to users.</p>
                    
                    <div class="about-page-stats">
                        <div class="stat-item">
                            <span class="stat-number">50+</span>
                            <span class="stat-label">Projects Completed</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">5+</span>
                            <span class="stat-label">Years Experience</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">30+</span>
                            <span class="stat-label">Happy Clients</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">15+</span>
                            <span class="stat-label">Technologies</span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Skills Section on About Page -->
        <div class="section">
            <h2 class="section-title">My Skills & Expertise</h2>
            <?php get_template_part('template-parts/skills-section'); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>