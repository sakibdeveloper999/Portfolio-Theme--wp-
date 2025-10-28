<?php
/**
 * DeveloperPortfolio functions and definitions
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DEVELOPERPORTFOLIO_VERSION', '1.0.0');

// Theme setup
require get_template_directory() . '/inc/theme-setup.php';

// Enqueue scripts and styles
require get_template_directory() . '/inc/enqueue.php';

// Customizer settings
require get_template_directory() . '/inc/customizer.php';

/**
 * Register custom post type for portfolio projects
 */
function developerportfolio_register_portfolio_post_type() {
    $labels = array(
        'name' => _x('Projects', 'Post Type General Name', 'developerportfolio'),
        'singular_name' => _x('Project', 'Post Type Singular Name', 'developerportfolio'),
        'menu_name' => __('Portfolio', 'developerportfolio'),
        'all_items' => __('All Projects', 'developerportfolio'),
        'view_item' => __('View Project', 'developerportfolio'),
        'add_new_item' => __('Add New Project', 'developerportfolio'),
        'add_new' => __('Add New', 'developerportfolio'),
        'edit_item' => __('Edit Project', 'developerportfolio'),
        'update_item' => __('Update Project', 'developerportfolio'),
        'search_items' => __('Search Projects', 'developerportfolio'),
    );

    $args = array(
        'label' => __('portfolio', 'developerportfolio'),
        'labels' => $labels,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-portfolio',
    );

    register_post_type('portfolio', $args);
}
add_action('init', 'developerportfolio_register_portfolio_post_type');

/**
 * Register custom taxonomy for project types
 */
function developerportfolio_register_project_type_taxonomy() {
    $labels = array(
        'name' => _x('Project Types', 'Taxonomy General Name', 'developerportfolio'),
        'singular_name' => _x('Project Type', 'Taxonomy Singular Name', 'developerportfolio'),
        'menu_name' => __('Project Types', 'developerportfolio'),
    );

    $args = array(
        'labels' => $labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud' => true,
        'show_in_rest' => true,
    );

    register_taxonomy('project_type', array('portfolio'), $args);
}
add_action('init', 'developerportfolio_register_project_type_taxonomy');

/**
 * Get portfolio projects
 */
function developerportfolio_get_projects($limit = 6) {
    $args = array(
        'post_type' => 'portfolio',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
    );
    
    return new WP_Query($args);
}

/**
 * Add theme support for post thumbnails
 */
function developerportfolio_theme_support() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'developerportfolio_theme_support');
/**
 * Generate blog placeholder image
 */
function developerportfolio_generate_blog_placeholder($post_number = 1) {
    $colors = ['#3b82f6', '#8b5cf6', '#06b6d4', '#10b981', '#f59e0b', '#ef4444'];
    $color = $colors[($post_number - 1) % count($colors)];
    
    $svg = '<svg width="400" height="200" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="blogGrad'.$post_number.'" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="'.$color.'" />
                <stop offset="100%" stop-color="'.developerportfolio_darken_color($color, 20).'" />
            </linearGradient>
        </defs>
        <rect width="400" height="200" fill="url(#blogGrad'.$post_number.')"/>
        <rect x="30" y="30" width="340" height="15" rx="7" fill="#ffffff" opacity="0.8"/>
        <rect x="30" y="60" width="280" height="12" rx="6" fill="#ffffff" opacity="0.6"/>
        <rect x="30" y="85" width="220" height="10" rx="5" fill="#ffffff" opacity="0.4"/>
        <circle cx="350" cy="150" r="30" fill="#ffffff" opacity="0.3"/>
        <text x="200" y="180" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="12" font-weight="bold">Blog Post '.$post_number.'</text>
    </svg>';
    
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}
/**
 * Get blog posts for front page
 */
function developerportfolio_get_blog_posts($count = 3) {
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => $count,
        'post_status' => 'publish',
        'ignore_sticky_posts' => true,
    );
    
    return new WP_Query($args);
}

/**
 * Add blog section to front page
 */
function developerportfolio_add_blog_section() {
    $show_blog_section = get_theme_mod('developerportfolio_show_blog_section', true);
    
    if ($show_blog_section) {
        get_template_part('template-parts/blog-section');
    }
}
add_action('developerportfolio_after_projects_section', 'developerportfolio_add_blog_section');
