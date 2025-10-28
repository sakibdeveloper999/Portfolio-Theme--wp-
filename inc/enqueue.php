<?php
/**
 * Enqueue scripts and styles
 */

function developerportfolio_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style('developerportfolio-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap', array(), null);
    
    // Enqueue main stylesheet
    wp_enqueue_style('developerportfolio-style', get_template_directory_uri() . '/assets/css/main.css', array(), DEVELOPERPORTFOLIO_VERSION);
    
    // Enqueue scripts
    wp_enqueue_script('developerportfolio-script', get_template_directory_uri() . '/assets/js/main.js', array(), DEVELOPERPORTFOLIO_VERSION, true);
    
    // Localize script for AJAX and translations
    wp_localize_script('developerportfolio-script', 'developerportfolio_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('developerportfolio_nonce'),
    ));
    
    // Add comment reply script for singular posts
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'developerportfolio_scripts');

/**
 * Preload critical fonts
 */
function developerportfolio_preload_fonts() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
}
add_action('wp_head', 'developerportfolio_preload_fonts', 1);