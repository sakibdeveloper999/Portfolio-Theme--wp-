<?php
/**
 * Hero Section Template - Two Column Layout with Fixed Profile Image
 */
$hero_title = get_theme_mod('developerportfolio_hero_title', 'Hi, I\'m John Doe');
$hero_subtitle = get_theme_mod('developerportfolio_hero_subtitle', 'I\'m a');
$hero_description = get_theme_mod('developerportfolio_hero_description', 'I create amazing web experiences using modern technologies and best practices.');
$professions = get_theme_mod('developerportfolio_hero_professions', ['Full Stack Developer', 'UI/UX Designer', 'Problem Solver']);
$primary_btn = get_theme_mod('developerportfolio_hero_primary_btn', 'Hire Me');
$secondary_btn = get_theme_mod('developerportfolio_hero_secondary_btn', 'Download CV');
$hero_image = get_theme_mod('developerportfolio_hero_image', '');
$tech_logos = get_theme_mod('developerportfolio_tech_logos', [
    ['name' => 'HTML', 'icon' => '🔶'],
    ['name' => 'CSS', 'icon' => '🎨'],
    ['name' => 'JavaScript', 'icon' => '⚡'],
    ['name' => 'React', 'icon' => '⚛️'],
    ['name' => 'Node.js', 'icon' => '📦'],
    ['name' => 'Python', 'icon' => '🐍']
]);

// Generate SVG placeholder for profile image
function developerportfolio_generate_profile_placeholder() {
    $svg = '<svg width="280" height="280" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#3b82f6" />
                <stop offset="100%" stop-color="#8b5cf6" />
            </linearGradient>
        </defs>
        <circle cx="140" cy="140" r="138" fill="url(#grad)" stroke="#ffffff" stroke-width="3"/>
        <circle cx="140" cy="110" r="40" fill="#ffffff"/>
        <ellipse cx="140" cy="190" rx="55" ry="40" fill="#ffffff"/>
        <text x="140" y="260" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="14" font-weight="bold">Profile Image</text>
    </svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

$profile_placeholder = developerportfolio_generate_profile_placeholder();

// Check if section is enabled
$show_hero_section = get_theme_mod('developerportfolio_show_hero_section', true);

if ($show_hero_section) :
?>
<section id="home" class="hero-section">
    <div class="container">
        <div class="hero-content">
            <!-- Left Column: Text Content -->
            <div class="hero-text fade-in-left">
                <h1 class="hero-title"><?php echo esc_html($hero_title); ?></h1>
                <p class="hero-subtitle">
                    <?php echo esc_html($hero_subtitle); ?>
                    <span class="typed-text" data-professions='<?php echo json_encode($professions); ?>'>
                        <?php echo esc_html($professions[0] ?? 'Developer'); ?>
                    </span>
                </p>
                
                <?php if ($hero_description) : ?>
                    <p class="hero-description"><?php echo esc_html($hero_description); ?></p>
                <?php endif; ?>
                
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">
                        <?php echo esc_html($primary_btn); ?>
                    </a>
                    <a href="#" class="btn btn-secondary" id="download-cv">
                        <span><?php echo esc_html($secondary_btn); ?></span>
                    </a>
                </div>
            </div>
            
            <!-- Right Column: Fixed Profile Image with Rotating Tech Logos -->
            <div class="hero-visual fade-in-right">
                <div class="profile-image-container">
                    <?php if ($hero_image) : ?>
                        <img src="<?php echo esc_url($hero_image); ?>" alt="Profile Image" class="profile-image">
                    <?php else : ?>
                        <?php
                        $default_hero_image = get_template_directory_uri() . '/assets/images/profile.jpg';
                        ?>
                        <img src="<?php echo esc_url($default_hero_image); ?>" 
                             alt="Profile Image" class="profile-image"
                             onerror="this.src='<?php echo $profile_placeholder; ?>'; this.onerror=null;">
                    <?php endif; ?>
                </div>
                
                <div class="tech-logos-orbit">
                    <?php 
                    $tech_logos_array = json_decode($tech_logos, true) ?: [
                        ['name' => 'HTML', 'icon' => '🔶'],
                        ['name' => 'CSS', 'icon' => '🎨'],
                        ['name' => 'JavaScript', 'icon' => '⚡'],
                        ['name' => 'React', 'icon' => '⚛️'],
                        ['name' => 'Node.js', 'icon' => '📦'],
                        ['name' => 'Python', 'icon' => '🐍']
                    ];
                    
                    foreach ($tech_logos_array as $index => $logo): 
                    ?>
                        <div class="tech-logo" title="<?php echo esc_attr($logo['name']); ?>">
                            <?php echo esc_html($logo['icon']); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>