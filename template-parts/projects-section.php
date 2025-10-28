<?php
/**
 * Projects Section Template
 */
$projects_title = get_theme_mod('developerportfolio_projects_title', 'My Projects');
$projects_query = developerportfolio_get_projects(6);
?>
<section id="projects" class="section projects-section">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($projects_title); ?></h2>
        
        <div class="projects-filter">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="web">Web</button>
            <button class="filter-btn" data-filter="design">Design</button>
            <button class="filter-btn" data-filter="apps">Apps</button>
        </div>
        
        <div class="projects-grid">
            <?php if ($projects_query->have_posts()) : ?>
                <?php while ($projects_query->have_posts()) : $projects_query->the_post(); ?>
                    <?php
                    $project_types = get_the_terms(get_the_ID(), 'project_type');
                    $project_type = !empty($project_types) ? $project_types[0]->slug : 'web';
                    $project_url = get_post_meta(get_the_ID(), '_project_url', true);
                    $github_url = get_post_meta(get_the_ID(), '_github_url', true);
                    ?>
                    
                    <div class="project-card fade-in-up" data-type="<?php echo esc_attr($project_type); ?>">
                        <div class="project-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large'); ?>
                            <?php else : ?>
                                <img src="https://via.placeholder.com/400x250/1e293b/38bdf8?text=Project+Image" 
                                     alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                            
                            <div class="project-overlay">
                                <?php if ($project_url) : ?>
                                    <a href="<?php echo esc_url($project_url); ?>" class="btn btn-primary" target="_blank" rel="noopener">
                                        <?php esc_html_e('Live Demo', 'developerportfolio'); ?>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ($github_url) : ?>
                                    <a href="<?php echo esc_url($github_url); ?>" class="btn btn-secondary" target="_blank" rel="noopener">
                                        <?php esc_html_e('GitHub', 'developerportfolio'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="project-content">
                            <h3 class="project-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <p class="project-description">
                                <?php echo get_the_excerpt(); ?>
                            </p>
                            
                            <?php if ($project_types && !is_wp_error($project_types)) : ?>
                                <div class="project-tech">
                                    <?php foreach ($project_types as $type) : ?>
                                        <span class="tech-tag"><?php echo esc_html($type->name); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <!-- Demo projects when no real projects exist -->
                <?php for ($i = 1; $i <= 6; $i++) : ?>
                    <div class="project-card fade-in-up" data-type="<?php echo $i % 3 === 0 ? 'design' : ($i % 3 === 1 ? 'web' : 'apps'); ?>">
                        <div class="project-image">
                            <img src="https://via.placeholder.com/400x250/1e293b/38bdf8?text=Project+<?php echo $i; ?>" 
                                 alt="Project <?php echo $i; ?>">
                            <div class="project-overlay">
                                <a href="#" class="btn btn-primary">Live Demo</a>
                                <a href="#" class="btn btn-secondary">GitHub</a>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3 class="project-title">Project <?php echo $i; ?></h3>
                            <p class="project-description">A modern web application built with cutting-edge technologies.</p>
                            <div class="project-tech">
                                <span class="tech-tag">React</span>
                                <span class="tech-tag">Node.js</span>
                                <span class="tech-tag">MongoDB</span>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </div>
</section>