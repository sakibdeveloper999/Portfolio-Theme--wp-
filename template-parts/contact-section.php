<?php
/**
 * Contact Section Template
 */
$contact_title = get_theme_mod('developerportfolio_contact_title', 'Get In Touch');
$contact_description = get_theme_mod('developerportfolio_contact_description', 'Feel free to reach out for collaborations or just a friendly hello.');
$contact_email = get_theme_mod('developerportfolio_contact_email', 'hello@example.com');
$contact_phone = get_theme_mod('developerportfolio_contact_phone', '+1 (555) 123-4567');
$contact_location = get_theme_mod('developerportfolio_contact_location', 'New York, USA');
$contact_availability = get_theme_mod('developerportfolio_contact_availability', 'Monday - Friday, 9AM - 6PM EST');
$contact_form_shortcode = get_theme_mod('developerportfolio_contact_form_shortcode', '');
$social_links = get_theme_mod('developerportfolio_social_links', '');

// Check if section is enabled
$show_contact_section = get_theme_mod('developerportfolio_show_contact_section', true);

if ($show_contact_section) :
?>
<section id="contact" class="section contact-section">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($contact_title); ?></h2>
        
        <?php if ($contact_description) : ?>
            <p class="section-subtitle"><?php echo esc_html($contact_description); ?></p>
        <?php endif; ?>
        
        <div class="contact-content">
            <div class="contact-info fade-in-up">
                <div class="contact-item">
                    <div class="contact-icon">
                        <span>📧</span>
                    </div>
                    <div class="contact-details">
                        <h4><?php esc_html_e('Email', 'developerportfolio'); ?></h4>
                        <p><?php echo esc_html($contact_email); ?></p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <span>📱</span>
                    </div>
                    <div class="contact-details">
                        <h4><?php esc_html_e('Phone', 'developerportfolio'); ?></h4>
                        <p><?php echo esc_html($contact_phone); ?></p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <span>📍</span>
                    </div>
                    <div class="contact-details">
                        <h4><?php esc_html_e('Location', 'developerportfolio'); ?></h4>
                        <p><?php echo esc_html($contact_location); ?></p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <span>🕒</span>
                    </div>
                    <div class="contact-details">
                        <h4><?php esc_html_e('Availability', 'developerportfolio'); ?></h4>
                        <p><?php echo esc_html($contact_availability); ?></p>
                    </div>
                </div>
                
                <?php
                if ($social_links) :
                    $social_links = json_decode($social_links, true);
                    if (is_array($social_links)) :
                ?>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <span>🔗</span>
                        </div>
                        <div class="contact-details">
                            <h4><?php esc_html_e('Follow Me', 'developerportfolio'); ?></h4>
                            <div class="social-links">
                                <?php foreach ($social_links as $link) : ?>
                                    <a href="<?php echo esc_url($link['url']); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr($link['name']); ?>">
                                        <?php echo esc_html($link['name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php
                    endif;
                endif;
                ?>
            </div>
            
            <div class="contact-form fade-in-up">
                <?php if ($contact_form_shortcode) : ?>
                    <?php echo do_shortcode($contact_form_shortcode); ?>
                <?php else : ?>
                    <form id="contact-form">
                        <div class="form-group">
                            <label for="name" class="form-label"><?php esc_html_e('Your Name', 'developerportfolio'); ?></label>
                            <input type="text" id="name" name="name" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label"><?php esc_html_e('Your Email', 'developerportfolio'); ?></label>
                            <input type="email" id="email" name="email" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject" class="form-label"><?php esc_html_e('Subject', 'developerportfolio'); ?></label>
                            <input type="text" id="subject" name="subject" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message" class="form-label"><?php esc_html_e('Your Message', 'developerportfolio'); ?></label>
                            <textarea id="message" name="message" class="form-textarea" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <?php esc_html_e('Send Message', 'developerportfolio'); ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>