<?php
/**
 * Theme Customizer - Complete Section Controls
 */

function developerportfolio_customize_register($wp_customize) {
    
    // Panel for Theme Sections
    $wp_customize->add_panel('developerportfolio_sections_panel', array(
        'title' => __('Portfolio Sections', 'developerportfolio'),
        'priority' => 30,
        'description' => __('Customize all sections of your portfolio website', 'developerportfolio'),
    ));

    // ========== HERO SECTION ==========
    $wp_customize->add_section('developerportfolio_hero_section', array(
        'title' => __('Hero Section', 'developerportfolio'),
        'panel' => 'developerportfolio_sections_panel',
        'priority' => 10,
    ));

    // Hero Title
    $wp_customize->add_setting('developerportfolio_hero_title', array(
        'default' => 'Hi, I\'m John Doe',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_hero_title', array(
        'label' => __('Hero Title', 'developerportfolio'),
        'section' => 'developerportfolio_hero_section',
        'type' => 'text',
    ));

    // Hero Subtitle
    $wp_customize->add_setting('developerportfolio_hero_subtitle', array(
        'default' => 'I\'m a',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_hero_subtitle', array(
        'label' => __('Hero Subtitle', 'developerportfolio'),
        'section' => 'developerportfolio_hero_section',
        'type' => 'text',
    ));

    // Hero Professions
    $wp_customize->add_setting('developerportfolio_hero_professions', array(
        'default' => '["Full Stack Developer", "UI/UX Designer", "Problem Solver"]',
        'sanitize_callback' => 'developerportfolio_sanitize_json',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_hero_professions', array(
        'label' => __('Professions (JSON array)', 'developerportfolio'),
        'section' => 'developerportfolio_hero_section',
        'type' => 'textarea',
        'description' => __('Enter professions as a JSON array, e.g., ["Developer", "Designer"]', 'developerportfolio'),
    ));

    // Hero Description
    $wp_customize->add_setting('developerportfolio_hero_description', array(
        'default' => 'I create amazing web experiences using modern technologies and best practices.',
        'sanitize_callback' => 'wp_kses_post',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_hero_description', array(
        'label' => __('Hero Description', 'developerportfolio'),
        'section' => 'developerportfolio_hero_section',
        'type' => 'textarea',
    ));

    // Hero Primary Button Text
    $wp_customize->add_setting('developerportfolio_hero_primary_btn', array(
        'default' => 'Hire Me',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_hero_primary_btn', array(
        'label' => __('Primary Button Text', 'developerportfolio'),
        'section' => 'developerportfolio_hero_section',
        'type' => 'text',
    ));

    // Hero Secondary Button Text
    $wp_customize->add_setting('developerportfolio_hero_secondary_btn', array(
        'default' => 'Download CV',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_hero_secondary_btn', array(
        'label' => __('Secondary Button Text', 'developerportfolio'),
        'section' => 'developerportfolio_hero_section',
        'type' => 'text',
    ));

    // Hero Image
    $wp_customize->add_setting('developerportfolio_hero_image', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'developerportfolio_hero_image', array(
        'label' => __('Hero Profile Image', 'developerportfolio'),
        'section' => 'developerportfolio_hero_section',
        'settings' => 'developerportfolio_hero_image',
    )));

    // Tech Logos
    $wp_customize->add_setting('developerportfolio_tech_logos', array(
        'default' => '[{"name":"HTML","icon":"🔶"},{"name":"CSS","icon":"🎨"},{"name":"JavaScript","icon":"⚡"},{"name":"React","icon":"⚛️"},{"name":"Node.js","icon":"📦"},{"name":"Python","icon":"🐍"}]',
        'sanitize_callback' => 'developerportfolio_sanitize_json',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_tech_logos', array(
        'label' => __('Tech Logos (JSON array)', 'developerportfolio'),
        'section' => 'developerportfolio_hero_section',
        'type' => 'textarea',
        'description' => __('Enter tech logos as JSON: [{"name":"HTML","icon":"🔶"},{"name":"CSS","icon":"🎨"}]', 'developerportfolio'),
    ));

    // ========== ABOUT SECTION ==========
    $wp_customize->add_section('developerportfolio_about_section', array(
        'title' => __('About Section', 'developerportfolio'),
        'panel' => 'developerportfolio_sections_panel',
        'priority' => 20,
    ));

    // About Section Title
    $wp_customize->add_setting('developerportfolio_about_title', array(
        'default' => 'About Me',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_about_title', array(
        'label' => __('About Section Title', 'developerportfolio'),
        'section' => 'developerportfolio_about_section',
        'type' => 'text',
    ));

    // About Content
    $wp_customize->add_setting('developerportfolio_about_content', array(
        'default' => 'I\'m a passionate full-stack developer with over 5 years of experience creating digital solutions. I specialize in modern web technologies and love turning complex problems into simple, beautiful designs.',
        'sanitize_callback' => 'wp_kses_post',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_about_content', array(
        'label' => __('About Content', 'developerportfolio'),
        'section' => 'developerportfolio_about_section',
        'type' => 'textarea',
    ));

    // About Image
    $wp_customize->add_setting('developerportfolio_about_image', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'developerportfolio_about_image', array(
        'label' => __('About Image', 'developerportfolio'),
        'section' => 'developerportfolio_about_section',
        'settings' => 'developerportfolio_about_image',
    )));

    // Personal Info - Age
    $wp_customize->add_setting('developerportfolio_about_age', array(
        'default' => '28',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_about_age', array(
        'label' => __('Age', 'developerportfolio'),
        'section' => 'developerportfolio_about_section',
        'type' => 'text',
    ));

    // Personal Info - Email
    $wp_customize->add_setting('developerportfolio_about_email', array(
        'default' => 'hello@example.com',
        'sanitize_callback' => 'sanitize_email',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_about_email', array(
        'label' => __('Email', 'developerportfolio'),
        'section' => 'developerportfolio_about_section',
        'type' => 'email',
    ));

    // Personal Info - Location
    $wp_customize->add_setting('developerportfolio_about_location', array(
        'default' => 'New York, USA',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_about_location', array(
        'label' => __('Location', 'developerportfolio'),
        'section' => 'developerportfolio_about_section',
        'type' => 'text',
    ));

    // Personal Info - Availability
    $wp_customize->add_setting('developerportfolio_about_availability', array(
        'default' => 'Open to work',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_about_availability', array(
        'label' => __('Availability', 'developerportfolio'),
        'section' => 'developerportfolio_about_section',
        'type' => 'text',
    ));

    // About Button Text
    $wp_customize->add_setting('developerportfolio_about_button_text', array(
        'default' => 'Learn More About Me',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_about_button_text', array(
        'label' => __('About Button Text', 'developerportfolio'),
        'section' => 'developerportfolio_about_section',
        'type' => 'text',
    ));

    // ========== SKILLS SECTION ==========
    $wp_customize->add_section('developerportfolio_skills_section', array(
        'title' => __('Skills Section', 'developerportfolio'),
        'panel' => 'developerportfolio_sections_panel',
        'priority' => 30,
    ));

    // Skills Section Title
    $wp_customize->add_setting('developerportfolio_skills_title', array(
        'default' => 'My Skills',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_skills_title', array(
        'label' => __('Skills Section Title', 'developerportfolio'),
        'section' => 'developerportfolio_skills_section',
        'type' => 'text',
    ));

    // Skills Description
    $wp_customize->add_setting('developerportfolio_skills_description', array(
        'default' => 'Here are my technical skills and expertise in various technologies and frameworks.',
        'sanitize_callback' => 'wp_kses_post',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_skills_description', array(
        'label' => __('Skills Description', 'developerportfolio'),
        'section' => 'developerportfolio_skills_section',
        'type' => 'textarea',
    ));

    // Front-end Skills
    $wp_customize->add_setting('developerportfolio_frontend_skills', array(
        'default' => '[{"name":"HTML/CSS","percentage":"95"},{"name":"JavaScript","percentage":"90"},{"name":"React","percentage":"85"},{"name":"Vue.js","percentage":"80"},{"name":"Responsive Design","percentage":"95"}]',
        'sanitize_callback' => 'developerportfolio_sanitize_json',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_frontend_skills', array(
        'label' => __('Front-end Skills (JSON)', 'developerportfolio'),
        'section' => 'developerportfolio_skills_section',
        'type' => 'textarea',
        'description' => __('Enter front-end skills as JSON: [{"name":"Skill Name","percentage":"85"}]', 'developerportfolio'),
    ));

    // Back-end Skills
    $wp_customize->add_setting('developerportfolio_backend_skills', array(
        'default' => '[{"name":"Node.js","percentage":"88"},{"name":"PHP","percentage":"85"},{"name":"Python","percentage":"82"},{"name":"RESTful APIs","percentage":"90"},{"name":"Server Management","percentage":"75"}]',
        'sanitize_callback' => 'developerportfolio_sanitize_json',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_backend_skills', array(
        'label' => __('Back-end Skills (JSON)', 'developerportfolio'),
        'section' => 'developerportfolio_skills_section',
        'type' => 'textarea',
        'description' => __('Enter back-end skills as JSON: [{"name":"Skill Name","percentage":"85"}]', 'developerportfolio'),
    ));

    // Database Skills
    $wp_customize->add_setting('developerportfolio_database_skills', array(
        'default' => '[{"name":"MySQL","percentage":"90"},{"name":"MongoDB","percentage":"85"},{"name":"PostgreSQL","percentage":"80"},{"name":"Redis","percentage":"75"},{"name":"Database Design","percentage":"88"}]',
        'sanitize_callback' => 'developerportfolio_sanitize_json',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_database_skills', array(
        'label' => __('Database Skills (JSON)', 'developerportfolio'),
        'section' => 'developerportfolio_skills_section',
        'type' => 'textarea',
        'description' => __('Enter database skills as JSON: [{"name":"Skill Name","percentage":"85"}]', 'developerportfolio'),
    ));

    // Tools Skills
    $wp_customize->add_setting('developerportfolio_tools_skills', array(
        'default' => '[{"name":"Git","percentage":"92"},{"name":"Webpack","percentage":"78"},{"name":"Docker","percentage":"75"},{"name":"VS Code","percentage":"95"},{"name":"Figma","percentage":"80"}]',
        'sanitize_callback' => 'developerportfolio_sanitize_json',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_tools_skills', array(
        'label' => __('Tools & Other Skills (JSON)', 'developerportfolio'),
        'section' => 'developerportfolio_skills_section',
        'type' => 'textarea',
        'description' => __('Enter tools and other skills as JSON: [{"name":"Skill Name","percentage":"85"}]', 'developerportfolio'),
    ));

    // ========== PROJECTS SECTION ==========
    $wp_customize->add_section('developerportfolio_projects_section', array(
        'title' => __('Projects Section', 'developerportfolio'),
        'panel' => 'developerportfolio_sections_panel',
        'priority' => 40,
    ));

    // Projects Section Title
    $wp_customize->add_setting('developerportfolio_projects_title', array(
        'default' => 'My Projects',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_projects_title', array(
        'label' => __('Projects Section Title', 'developerportfolio'),
        'section' => 'developerportfolio_projects_section',
        'type' => 'text',
    ));

    // Projects Description
    $wp_customize->add_setting('developerportfolio_projects_description', array(
        'default' => 'Here are some of my recent projects that showcase my skills and experience.',
        'sanitize_callback' => 'wp_kses_post',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_projects_description', array(
        'label' => __('Projects Description', 'developerportfolio'),
        'section' => 'developerportfolio_projects_section',
        'type' => 'textarea',
    ));

    // Number of Projects to Show
    $wp_customize->add_setting('developerportfolio_projects_count', array(
        'default' => '6',
        'sanitize_callback' => 'absint',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_projects_count', array(
        'label' => __('Number of Projects to Show', 'developerportfolio'),
        'section' => 'developerportfolio_projects_section',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 12,
            'step' => 1,
        ),
    ));

    // ========== BLOG SECTION ==========
    $wp_customize->add_section('developerportfolio_blog_section', array(
        'title' => __('Blog Section', 'developerportfolio'),
        'panel' => 'developerportfolio_sections_panel',
        'priority' => 50,
    ));

    // Blog Section Title
    $wp_customize->add_setting('developerportfolio_blog_title', array(
        'default' => 'Latest Articles',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_blog_title', array(
        'label' => __('Blog Section Title', 'developerportfolio'),
        'section' => 'developerportfolio_blog_section',
        'type' => 'text',
    ));

    // Blog Description
    $wp_customize->add_setting('developerportfolio_blog_description', array(
        'default' => 'Read my latest thoughts on web development, design, and technology.',
        'sanitize_callback' => 'wp_kses_post',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_blog_description', array(
        'label' => __('Blog Description', 'developerportfolio'),
        'section' => 'developerportfolio_blog_section',
        'type' => 'textarea',
    ));

    // Number of Blog Posts to Show
    $wp_customize->add_setting('developerportfolio_blog_count', array(
        'default' => '3',
        'sanitize_callback' => 'absint',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_blog_count', array(
        'label' => __('Number of Blog Posts to Show', 'developerportfolio'),
        'section' => 'developerportfolio_blog_section',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 12,
            'step' => 1,
        ),
    ));

    // Blog Button Text
    $wp_customize->add_setting('developerportfolio_blog_button_text', array(
        'default' => 'View All Articles',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_blog_button_text', array(
        'label' => __('Blog Button Text', 'developerportfolio'),
        'section' => 'developerportfolio_blog_section',
        'type' => 'text',
    ));

    // ========== CONTACT SECTION ==========
    $wp_customize->add_section('developerportfolio_contact_section', array(
        'title' => __('Contact Section', 'developerportfolio'),
        'panel' => 'developerportfolio_sections_panel',
        'priority' => 60,
    ));

    // Contact Section Title
    $wp_customize->add_setting('developerportfolio_contact_title', array(
        'default' => 'Get In Touch',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_contact_title', array(
        'label' => __('Contact Section Title', 'developerportfolio'),
        'section' => 'developerportfolio_contact_section',
        'type' => 'text',
    ));

    // Contact Description
    $wp_customize->add_setting('developerportfolio_contact_description', array(
        'default' => 'Feel free to reach out for collaborations or just a friendly hello.',
        'sanitize_callback' => 'wp_kses_post',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_contact_description', array(
        'label' => __('Contact Description', 'developerportfolio'),
        'section' => 'developerportfolio_contact_section',
        'type' => 'textarea',
    ));

    // Contact Email
    $wp_customize->add_setting('developerportfolio_contact_email', array(
        'default' => 'hello@example.com',
        'sanitize_callback' => 'sanitize_email',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_contact_email', array(
        'label' => __('Contact Email', 'developerportfolio'),
        'section' => 'developerportfolio_contact_section',
        'type' => 'email',
    ));

    // Contact Phone
    $wp_customize->add_setting('developerportfolio_contact_phone', array(
        'default' => '+1 (555) 123-4567',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_contact_phone', array(
        'label' => __('Contact Phone', 'developerportfolio'),
        'section' => 'developerportfolio_contact_section',
        'type' => 'text',
    ));

    // Contact Location
    $wp_customize->add_setting('developerportfolio_contact_location', array(
        'default' => 'New York, USA',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_contact_location', array(
        'label' => __('Contact Location', 'developerportfolio'),
        'section' => 'developerportfolio_contact_section',
        'type' => 'text',
    ));

    // Contact Availability
    $wp_customize->add_setting('developerportfolio_contact_availability', array(
        'default' => 'Monday - Friday, 9AM - 6PM EST',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_contact_availability', array(
        'label' => __('Contact Availability', 'developerportfolio'),
        'section' => 'developerportfolio_contact_section',
        'type' => 'text',
    ));

    // Contact Form Shortcode
    $wp_customize->add_setting('developerportfolio_contact_form_shortcode', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_contact_form_shortcode', array(
        'label' => __('Contact Form Shortcode', 'developerportfolio'),
        'section' => 'developerportfolio_contact_section',
        'type' => 'text',
        'description' => __('Enter a contact form shortcode (e.g., from Contact Form 7)', 'developerportfolio'),
    ));

    // Social Links
    $wp_customize->add_setting('developerportfolio_social_links', array(
        'default' => '[{"name":"GitHub","url":"https://github.com","icon":"github"},{"name":"LinkedIn","url":"https://linkedin.com","icon":"linkedin"},{"name":"Twitter","url":"https://twitter.com","icon":"twitter"}]',
        'sanitize_callback' => 'developerportfolio_sanitize_json',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_social_links', array(
        'label' => __('Social Links (JSON)', 'developerportfolio'),
        'section' => 'developerportfolio_contact_section',
        'type' => 'textarea',
        'description' => __('Enter social links as JSON: [{"name":"GitHub","url":"https://github.com","icon":"github"}]', 'developerportfolio'),
    ));

    // ========== FOOTER SECTION ==========
    $wp_customize->add_section('developerportfolio_footer_section', array(
        'title' => __('Footer Section', 'developerportfolio'),
        'panel' => 'developerportfolio_sections_panel',
        'priority' => 70,
    ));

    // Footer Copyright
    $wp_customize->add_setting('developerportfolio_footer_copyright', array(
        'default' => '© 2024 John Doe. All rights reserved.',
        'sanitize_callback' => 'wp_kses_post',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control('developerportfolio_footer_copyright', array(
        'label' => __('Footer Copyright Text', 'developerportfolio'),
        'section' => 'developerportfolio_footer_section',
        'type' => 'textarea',
    ));

    // ========== SECTION VISIBILITY ==========
    $wp_customize->add_section('developerportfolio_section_visibility', array(
        'title' => __('Section Visibility', 'developerportfolio'),
        'panel' => 'developerportfolio_sections_panel',
        'priority' => 5,
    ));

    // Show/Hide Sections
    $sections = array(
        'hero' => __('Hero Section', 'developerportfolio'),
        'about' => __('About Section', 'developerportfolio'),
        'skills' => __('Skills Section', 'developerportfolio'),
        'projects' => __('Projects Section', 'developerportfolio'),
        'blog' => __('Blog Section', 'developerportfolio'),
        'contact' => __('Contact Section', 'developerportfolio'),
    );

    foreach ($sections as $key => $label) {
        $wp_customize->add_setting("developerportfolio_show_{$key}_section", array(
            'default' => true,
            'sanitize_callback' => 'developerportfolio_sanitize_checkbox',
            'transport' => 'postMessage'
        ));
        $wp_customize->add_control("developerportfolio_show_{$key}_section", array(
            'label' => sprintf(__('Show %s', 'developerportfolio'), $label),
            'section' => 'developerportfolio_section_visibility',
            'type' => 'checkbox',
        ));
    }

    // Primary Color
    $wp_customize->add_setting('developerportfolio_primary_color', array(
        'default' => '#3b82f6',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage'
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'developerportfolio_primary_color', array(
        'label' => __('Primary Color', 'developerportfolio'),
        'section' => 'colors',
    )));
}
add_action('customize_register', 'developerportfolio_customize_register');

/**
 * Sanitize JSON input
 */
function developerportfolio_sanitize_json($input) {
    $decoded = json_decode($input, true);
    return (json_last_error() === JSON_ERROR_NONE) ? $input : '';
}

/**
 * Sanitize checkbox
 */
function developerportfolio_sanitize_checkbox($input) {
    return (isset($input) && true == $input) ? true : false;
}

/**
 * Output customizer CSS
 */
function developerportfolio_customizer_css() {
    $primary_color = get_theme_mod('developerportfolio_primary_color', '#3b82f6');
    ?>
    <style type="text/css">
        :root {
            --primary-color: <?php echo esc_attr($primary_color); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'developerportfolio_customizer_css');

/**
 * Live preview JS
 */
function developerportfolio_customizer_live_preview() {
    wp_enqueue_script(
        'developerportfolio-customizer',
        get_template_directory_uri() . '/assets/js/customizer.js',
        array('jquery', 'customize-preview'),
        '1.0.0',
        true
    );
}
add_action('customize_preview_init', 'developerportfolio_customizer_live_preview');