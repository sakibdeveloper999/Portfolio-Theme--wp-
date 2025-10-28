<?php
/**
 * The main template file
 */
get_header();
?>

<main id="main" class="site-main">
    <?php if (have_posts()) : ?>
        <div class="blog-posts-container">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
                    <header class="post-header">
                        <h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div class="post-meta">
                            <span class="post-date"><?php echo get_the_date(); ?></span>
                            <span class="post-category"><?php the_category(', '); ?></span>
                        </div>
                    </header>
                    
                    <div class="post-content">
                        <?php the_excerpt(); ?>
                    </div>
                    
                    <footer class="post-footer">
                        <a href="<?php the_permalink(); ?>" class="read-more">
                            <?php esc_html_e('Read More', 'developerportfolio'); ?>
                        </a>
                    </footer>
                </article>
            <?php endwhile; ?>
        </div>
        
        <div class="pagination">
            <?php echo paginate_links(); ?>
        </div>
    <?php else : ?>
        <div class="no-posts">
            <h2><?php esc_html_e('No posts found', 'developerportfolio'); ?></h2>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>