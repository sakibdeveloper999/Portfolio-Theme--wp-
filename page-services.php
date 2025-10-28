<?php
/**
 * Template Name: Services Page
 * Description: Custom services page template
 */
get_header();
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="page-subtitle">Comprehensive web development services tailored to your needs</p>
    </div>
</div>

<div class="services-content">
    <div class="container">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                the_content();
            endwhile;
        endif;
        ?>
        
        <div class="services-grid">
            <div class="service-card fade-in-up">
                <div class="service-icon">💻</div>
                <h3>Web Development</h3>
                <p>Custom website development using modern technologies like React, Vue.js, and WordPress. Responsive designs that work perfectly on all devices.</p>
                <ul>
                    <li>Custom Website Development</li>
                    <li>E-commerce Solutions</li>
                    <li>WordPress Development</li>
                    <li>Web Application Development</li>
                </ul>
            </div>
            
            <div class="service-card fade-in-up">
                <div class="service-icon">🎨</div>
                <h3>UI/UX Design</h3>
                <p>User-centered design approach creating intuitive and engaging interfaces that enhance user experience and drive conversions.</p>
                <ul>
                    <li>User Interface Design</li>
                    <li>User Experience Design</li>
                    <li>Wireframing & Prototyping</li>
                    <li>Design Systems</li>
                </ul>
            </div>
            
            <div class="service-card fade-in-up">
                <div class="service-icon">📱</div>
                <h3>Mobile Development</h3>
                <p>Cross-platform mobile app development using React Native and Flutter, delivering native-like performance across iOS and Android.</p>
                <ul>
                    <li>React Native Development</li>
                    <li>Flutter Development</li>
                    <li>Mobile UI/UX Design</li>
                    <li>App Store Deployment</li>
                </ul>
            </div>
            
            <div class="service-card fade-in-up">
                <div class="service-icon">⚡</div>
                <h3>Performance Optimization</h3>
                <p>Website speed optimization and performance tuning to ensure fast loading times and smooth user experiences.</p>
                <ul>
                    <li>Page Speed Optimization</li>
                    <li>Performance Audits</li>
                    <li>Code Optimization</li>
                    <li>SEO Best Practices</li>
                </ul>
            </div>
            
            <div class="service-card fade-in-up">
                <div class="service-icon">🔧</div>
                <h3>Maintenance & Support</h3>
                <p>Ongoing website maintenance, security updates, and technical support to keep your digital presence running smoothly.</p>
                <ul>
                    <li>Website Maintenance</li>
                    <li>Security Updates</li>
                    <li>Technical Support</li>
                    <li>Content Updates</li>
                </ul>
            </div>
            
            <div class="service-card fade-in-up">
                <div class="service-icon">🚀</div>
                <h3>Consulting</h3>
                <p>Technical consulting and strategy development to help you make informed decisions about your digital projects.</p>
                <ul>
                    <li>Technical Consulting</li>
                    <li>Project Planning</li>
                    <li>Technology Stack Advice</li>
                    <li>Code Reviews</li>
                </ul>
            </div>
        </div>
        
        <div class="text-center" style="margin-top: 3rem;">
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary btn-lg">
                Start Your Project Today
            </a>
        </div>
    </div>
</div>

<?php get_footer(); ?>