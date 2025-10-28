/**
 * Theme Customizer Live Preview
 */
(function($) {
    // Primary Color
    wp.customize('developerportfolio_primary_color', function(value) {
        value.bind(function(newval) {
            document.documentElement.style.setProperty('--primary-color', newval);
        });
    });

    // Hero Section
    wp.customize('developerportfolio_hero_title', function(value) {
        value.bind(function(newval) {
            $('.hero-title').text(newval);
        });
    });

    wp.customize('developerportfolio_hero_subtitle', function(value) {
        value.bind(function(newval) {
            $('.hero-subtitle').text(newval);
        });
    });

    wp.customize('developerportfolio_hero_description', function(value) {
        value.bind(function(newval) {
            $('.hero-description').text(newval);
        });
    });

    wp.customize('developerportfolio_hero_primary_btn', function(value) {
        value.bind(function(newval) {
            $('.hero-buttons .btn-primary').text(newval);
        });
    });

    wp.customize('developerportfolio_hero_secondary_btn', function(value) {
        value.bind(function(newval) {
            $('.hero-buttons .btn-secondary').text(newval);
        });
    });

    wp.customize('developerportfolio_hero_image', function(value) {
        value.bind(function(newval) {
            $('.profile-image').attr('src', newval);
        });
    });

    // About Section
    wp.customize('developerportfolio_about_title', function(value) {
        value.bind(function(newval) {
            $('#about .section-title').text(newval);
        });
    });

    wp.customize('developerportfolio_about_content', function(value) {
        value.bind(function(newval) {
            $('.about-text .lead').html(newval);
        });
    });

    wp.customize('developerportfolio_about_image', function(value) {
        value.bind(function(newval) {
            $('.about-image img').attr('src', newval);
        });
    });

    // Skills Section
    wp.customize('developerportfolio_skills_title', function(value) {
        value.bind(function(newval) {
            $('#skills .section-title').text(newval);
        });
    });

    // Projects Section
    wp.customize('developerportfolio_projects_title', function(value) {
        value.bind(function(newval) {
            $('#projects .section-title').text(newval);
        });
    });

    // Blog Section
    wp.customize('developerportfolio_blog_title', function(value) {
        value.bind(function(newval) {
            $('.blog-section .section-title').text(newval);
        });
    });

    // Contact Section
    wp.customize('developerportfolio_contact_title', function(value) {
        value.bind(function(newval) {
            $('#contact .section-title').text(newval);
        });
    });

    // Footer
    wp.customize('developerportfolio_footer_copyright', function(value) {
        value.bind(function(newval) {
            $('.site-info p').html(newval);
        });
    });

    // Section Visibility
    const sections = ['hero', 'about', 'skills', 'projects', 'blog', 'contact'];
    
    sections.forEach(function(section) {
        wp.customize('developerportfolio_show_' + section + '_section', function(value) {
            value.bind(function(newval) {
                if (newval) {
                    $('#' + section).show();
                } else {
                    $('#' + section).hide();
                }
            });
        });
    });

})(jQuery);