<?php
/**
 * Theme setup functionality
 */

function developerportfolio_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain('developerportfolio', get_template_directory() . '/languages');
    
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    
    // Register navigation menus
    register_nav_menus(array(
        'menu-1' => esc_html__('Primary Menu', 'developerportfolio'),
    ));
    
    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    
    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');
    
    // Add support for core custom logo
    add_theme_support('custom-logo', array(
        'height' => 50,
        'width' => 200,
        'flex-width' => true,
        'flex-height' => true,
    ));
    
    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');
}
add_action('after_setup_theme', 'developerportfolio_theme_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet
 */
function developerportfolio_content_width() {
    $GLOBALS['content_width'] = apply_filters('developerportfolio_content_width', 1200);
}
add_action('after_setup_theme', 'developerportfolio_content_width', 0);