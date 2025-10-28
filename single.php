<?php
/**
 * The template for displaying single posts
 */
get_header();
?>

<main id="main" class="site-main">
    <?php while (have_posts()) : the_post(); ?>
        
        <?php if (get_post_type() === 'portfolio') : ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('portfolio-single'); ?>>
                <header class="project-header">
                    <h1 class="project-title"><?php the_title(); ?></h1>
                    <div class="project-meta">
                        <?php
                        $terms = get_the_terms(get_the_ID(), 'project_type');
                        if ($terms && !is_wp_error($terms)) :
                        ?>
                            <div class="project-types">
                                <?php foreach ($terms as $term) : ?>
                                    <span class="project-type"><?php echo esc_html($term->name); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="project-featured-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="project-content">
                    <?php the_content(); ?>
                </div>

                <footer class="project-footer">
                    <?php
                    $project_url = get_post_meta(get_the_ID(), '_project_url', true);
                    $github_url = get_post_meta(get_the_ID(), '_github_url', true);
                    
                    if ($project_url || $github_url) :
                    ?>
                        <div class="project-links">
                            <?php if ($project_url) : ?>
                                <a href="<?php echo esc_url($project_url); ?>" class="project-link live-demo" target="_blank" rel="noopener">
                                    <?php esc_html_e('Live Demo', 'developerportfolio'); ?>
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($github_url) : ?>
                                <a href="<?php echo esc_url($github_url); ?>" class="project-link github" target="_blank" rel="noopener">
                                    <?php esc_html_e('GitHub', 'developerportfolio'); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </footer>
            </article>
        <?php else : ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('blog-single'); ?>>
                <header class="post-header">
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    <div class="post-meta">
                        <span class="post-date"><?php echo get_the_date(); ?></span>
                        <span class="post-author"><?php the_author(); ?></span>
                        <span class="post-category"><?php the_category(', '); ?></span>
                    </div>
                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-featured-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="post-content">
                    <?php the_content(); ?>
                </div>

                <footer class="post-footer">
                    <?php the_tags('<div class="post-tags">', '', '</div>'); ?>
                </footer>
            </article>
        <?php endif; ?>

        <?php
        if (comments_open() || get_comments_number()) :
            comments_template();
        endif;
        ?>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>