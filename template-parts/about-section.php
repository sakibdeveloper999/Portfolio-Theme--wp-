<?php
/**
 * About Section Template - Fixed and Customizable
 */
$about_title = get_theme_mod('developerportfolio_about_title', 'About Me');
$about_content = get_theme_mod('developerportfolio_about_content', 
    'I\'m a passionate full-stack developer with over 5 years of experience creating digital solutions. I specialize in modern web technologies and love turning complex problems into simple, beautiful designs.'
);
$about_image = get_theme_mod('developerportfolio_about_image', '');
$about_age = get_theme_mod('developerportfolio_about_age', '28');
$about_email = get_theme_mod('developerportfolio_about_email', 'hello@example.com');
$about_location = get_theme_mod('developerportfolio_about_location', 'New York, USA');
$about_availability = get_theme_mod('developerportfolio_about_availability', 'Open to work');
$about_button_text = get_theme_mod('developerportfolio_about_button_text', 'Learn More About Me');

// Check if section is enabled
$show_about_section = get_theme_mod('developerportfolio_show_about_section', true);

if ($show_about_section) :

// Generate SVG placeholder for about image
function developerportfolio_generate_about_placeholder() {
    $svg = '<svg width="350" height="350" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="aboutGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#3b82f6" />
                <stop offset="100%" stop-color="#06b6d4" />
            </linearGradient>
        </defs>
        <rect width="350" height="350" rx="12" fill="url(#aboutGrad)"/>
        <rect x="35" y="35" width="280" height="280" rx="10" fill="#ffffff" opacity="0.9"/>
        <circle cx="175" cy="140" r="40" fill="#3b82f6" opacity="0.7"/>
        <rect x="105" cy="196" width="140" height="14" rx="7" fill="#3b82f6" opacity="0.7"/>
        <rect x="126" cy="224" width="98" height="10" rx="5" fill="#3b82f6" opacity="0.7"/>
        <rect x="140" cy="245" width="70" height="8" rx="4" fill="#3b82f6" opacity="0.7"/>
        <text x="175" y="315" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="12" font-weight="bold">About Me Image</text>
    </svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

$about_placeholder = developerportfolio_generate_about_placeholder();
?>
<section id="about" class="section about-section">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($about_title); ?></h2>
        
        <div class="about-content">
            <div class="about-image fade-in-up">
                <?php if ($about_image) : ?>
                    <img src="<?php echo esc_url($about_image); ?>" alt="About Me Image">
                <?php else : ?>
                    <?php
                    $default_about_image = get_template_directory_uri() . '/assets/images/about.jpg';
                    ?>
                    <img src="<?php echo esc_url($default_about_image); ?>" 
                         alt="About Me Image"
                         onerror="this.src='<?php echo $about_placeholder; ?>'; this.onerror=null;">
                <?php endif; ?>
            </div>
            
            <div class="about-text fade-in-up">
                <h3><?php esc_html_e('Hello! I\'m a dedicated developer', 'developerportfolio'); ?></h3>
                <p class="lead"><?php echo wp_kses_post($about_content); ?></p>
                
                <div class="about-info">
                    <div class="info-item">
                        <strong><?php esc_html_e('Age:', 'developerportfolio'); ?></strong>
                        <span><?php echo esc_html($about_age); ?></span>
                    </div>
                    <div class="info-item">
                        <strong><?php esc_html_e('Email:', 'developerportfolio'); ?></strong>
                        <span><?php echo esc_html($about_email); ?></span>
                    </div>
                    <div class="info-item">
                        <strong><?php esc_html_e('Location:', 'developerportfolio'); ?></strong>
                        <span><?php echo esc_html($about_location); ?></span>
                    </div>
                    <div class="info-item">
                        <strong><?php esc_html_e('Availability:', 'developerportfolio'); ?></strong>
                        <span><?php echo esc_html($about_availability); ?></span>
                    </div>
                </div>
                
                <a href="<?php echo esc_url(home_url('/about')); ?>" class="btn btn-primary">
                    <?php echo esc_html($about_button_text); ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>