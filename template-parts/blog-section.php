<?php
/**
 * Blog Section Template for Front Page
 */
$blog_title = get_theme_mod('developerportfolio_blog_title', 'Latest Articles');
$blog_description = get_theme_mod('developerportfolio_blog_description', 'Read my latest thoughts on web development, design, and technology.');
$blog_count = get_theme_mod('developerportfolio_blog_count', 3);
$blog_button_text = get_theme_mod('developerportfolio_blog_button_text', 'View All Articles');

$blog_query = developerportfolio_get_blog_posts($blog_count);
?>
<section id="blog" class="section blog-section">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($blog_title); ?></h2>
        
        <?php if ($blog_description) : ?>
            <p class="section-subtitle"><?php echo esc_html($blog_description); ?></p>
        <?php endif; ?>
        
        <div class="blog-grid">
            <?php if ($blog_query->have_posts()) : ?>
                <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
                    <article class="blog-card fade-in-up">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="blog-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php else : ?>
                            <?php
                            $blog_placeholder = developerportfolio_generate_blog_placeholder(get_the_ID());
                            ?>
                            <div class="blog-image">
                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo $blog_placeholder; ?>" alt="<?php the_title_attribute(); ?>">
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span class="blog-date"><?php echo get_the_date(); ?></span>
                                <span class="blog-category"><?php the_category(', '); ?></span>
                            </div>
                            
                            <h3 class="blog-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <p class="blog-excerpt">
                                <?php echo get_the_excerpt(); ?>
                            </p>
                            
                            <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm">
                                <?php esc_html_e('Read More', 'developerportfolio'); ?>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <!-- Demo blog posts -->
                <?php for ($i = 1; $i <= $blog_count; $i++) : ?>
                    <article class="blog-card fade-in-up">
                        <div class="blog-image">
                            <?php
                            $blog_placeholder = developerportfolio_generate_blog_placeholder($i);
                            ?>
                            <img src="<?php echo $blog_placeholder; ?>" alt="Blog Post <?php echo $i; ?>">
                        </div>
                        
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span class="blog-date"><?php echo date('F j, Y', strtotime("-$i months")); ?></span>
                                <span class="blog-category">Web Development</span>
                            </div>
                            
                            <h3 class="blog-title">
                                <a href="#">Understanding Modern JavaScript Frameworks</a>
                            </h3>
                            
                            <p class="blog-excerpt">
                                A comprehensive guide to modern JavaScript frameworks and when to use each one in your projects.
                            </p>
                            
                            <a href="#" class="btn btn-outline btn-sm">
                                <?php esc_html_e('Read More', 'developerportfolio'); ?>
                            </a>
                        </div>
                    </article>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
        
        <?php if (get_option('page_for_posts')) : ?>
            <div class="text-center" style="margin-top: 3rem;">
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="btn btn-primary">
                    <?php echo esc_html($blog_button_text); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>