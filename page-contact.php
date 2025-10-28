<?php
/**
 * Template Name: Contact Page
 * Description: Custom contact page template
 */
get_header();
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="page-subtitle">Get in touch with me for collaborations or just a friendly hello</p>
    </div>
</div>

<div class="contact-page-content">
    <div class="container">
        <div class="contact-page-grid">
            <div class="contact-page-info">
                <h2>Let's Start a Conversation</h2>
                <p>I'm always interested in hearing about new opportunities and projects. Whether you have a question or just want to say hi, feel free to reach out!</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <span>📧</span>
                        </div>
                        <div class="contact-details">
                            <h4>Email</h4>
                            <p>hello@example.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <span>📱</span>
                        </div>
                        <div class="contact-details">
                            <h4>Phone</h4>
                            <p>+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <span>📍</span>
                        </div>
                        <div class="contact-details">
                            <h4>Location</h4>
                            <p>New York, USA</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <span>🕒</span>
                        </div>
                        <div class="contact-details">
                            <h4>Availability</h4>
                            <p>Monday - Friday, 9AM - 6PM EST</p>
                        </div>
                    </div>
                </div>
                
                <?php
                $social_links = get_theme_mod('developerportfolio_social_links', '');
                if ($social_links) :
                    $social_links = json_decode($social_links, true);
                    if (is_array($social_links)) :
                ?>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <span>🔗</span>
                        </div>
                        <div class="contact-details">
                            <h4>Follow Me</h4>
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
            
            <div class="contact-page-form">
                <h3>Send Me a Message</h3>
                <form id="contact-page-form">
                    <div class="form-group">
                        <label for="contact-name" class="form-label">Your Name</label>
                        <input type="text" id="contact-name" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-email" class="form-label">Your Email</label>
                        <input type="email" id="contact-email" name="email" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-subject" class="form-label">Subject</label>
                        <input type="text" id="contact-subject" name="subject" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-message" class="form-label">Your Message</label>
                        <textarea id="contact-message" name="message" class="form-textarea" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>