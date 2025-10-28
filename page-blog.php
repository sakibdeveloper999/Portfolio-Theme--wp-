<?php
/**
 * Template Name: Blog Page
 * Description: Custom blog page template
 */
get_header();
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="page-subtitle">Latest articles, tutorials, and thoughts on web development</p>
    </div>
</div>

<div class="blog-page-content">
    <div class="container">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                the_content();
            endwhile;
        endif;
        ?>
        
        <div class="blog-grid">
            <?php
            $blog_posts = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'post_status' => 'publish'
            ));
            
            if ($blog_posts->have_posts()) :
                while ($blog_posts->have_posts()) : $blog_posts->the_post();
            ?>
                <article class="blog-card fade-in-up">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="blog-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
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
                            Read More
                        </a>
                    </div>
                </article>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <!-- Demo blog posts -->
                <?php for ($i = 1; $i <= 6; $i++) : ?>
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
                                Read More
                            </a>
                        </div>
                    </article>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center" style="margin-top: 3rem;">
            <a href="<?php echo esc_url(home_url('/blog')); ?>" class="btn btn-primary">
                View All Articles
            </a>
        </div>
    </div>
</div>

<?php get_footer(); ?>