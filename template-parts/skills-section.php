<?php
/**
 * Skills Section Template - Enhanced with Categories
 */
$skills_title = get_theme_mod('developerportfolio_skills_title', 'My Skills');
$skills_description = get_theme_mod('developerportfolio_skills_description', 'Here are my technical skills and expertise in various technologies and frameworks.');
$frontend_skills = get_theme_mod('developerportfolio_frontend_skills', [
    ['name' => 'HTML/CSS', 'percentage' => '95'],
    ['name' => 'JavaScript', 'percentage' => '90'],
    ['name' => 'React', 'percentage' => '85'],
    ['name' => 'Vue.js', 'percentage' => '80'],
    ['name' => 'Responsive Design', 'percentage' => '95']
]);
$backend_skills = get_theme_mod('developerportfolio_backend_skills', [
    ['name' => 'Node.js', 'percentage' => '88'],
    ['name' => 'PHP', 'percentage' => '85'],
    ['name' => 'Python', 'percentage' => '82'],
    ['name' => 'RESTful APIs', 'percentage' => '90'],
    ['name' => 'Server Management', 'percentage' => '75']
]);
$database_skills = get_theme_mod('developerportfolio_database_skills', [
    ['name' => 'MySQL', 'percentage' => '90'],
    ['name' => 'MongoDB', 'percentage' => '85'],
    ['name' => 'PostgreSQL', 'percentage' => '80'],
    ['name' => 'Redis', 'percentage' => '75'],
    ['name' => 'Database Design', 'percentage' => '88']
]);
$tools_skills = get_theme_mod('developerportfolio_tools_skills', [
    ['name' => 'Git', 'percentage' => '92'],
    ['name' => 'Webpack', 'percentage' => '78'],
    ['name' => 'Docker', 'percentage' => '75'],
    ['name' => 'VS Code', 'percentage' => '95'],
    ['name' => 'Figma', 'percentage' => '80']
]);

// Check if section is enabled
$show_skills_section = get_theme_mod('developerportfolio_show_skills_section', true);

if ($show_skills_section) :
?>
<section id="skills" class="section skills-section">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($skills_title); ?></h2>
        
        <?php if ($skills_description) : ?>
            <p class="section-subtitle"><?php echo esc_html($skills_description); ?></p>
        <?php endif; ?>
        
        <div class="skills-categories">
            <!-- Front-end Development -->
            <div class="skill-category fade-in-up">
                <h4><?php esc_html_e('Front-end Development', 'developerportfolio'); ?></h4>
                
                <?php 
                $frontend_skills_array = json_decode($frontend_skills, true) ?: [
                    ['name' => 'HTML/CSS', 'percentage' => '95'],
                    ['name' => 'JavaScript', 'percentage' => '90'],
                    ['name' => 'React', 'percentage' => '85'],
                    ['name' => 'Vue.js', 'percentage' => '80'],
                    ['name' => 'Responsive Design', 'percentage' => '95']
                ];
                
                foreach ($frontend_skills_array as $skill): 
                ?>
                    <div class="skill-item">
                        <div class="skill-header">
                            <span class="skill-name"><?php echo esc_html($skill['name']); ?></span>
                            <span class="skill-percentage"><?php echo esc_html($skill['percentage']); ?>%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" data-percentage="<?php echo esc_attr($skill['percentage']); ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Back-end Development -->
            <div class="skill-category fade-in-up">
                <h4><?php esc_html_e('Back-end Development', 'developerportfolio'); ?></h4>
                
                <?php 
                $backend_skills_array = json_decode($backend_skills, true) ?: [
                    ['name' => 'Node.js', 'percentage' => '88'],
                    ['name' => 'PHP', 'percentage' => '85'],
                    ['name' => 'Python', 'percentage' => '82'],
                    ['name' => 'RESTful APIs', 'percentage' => '90'],
                    ['name' => 'Server Management', 'percentage' => '75']
                ];
                
                foreach ($backend_skills_array as $skill): 
                ?>
                    <div class="skill-item">
                        <div class="skill-header">
                            <span class="skill-name"><?php echo esc_html($skill['name']); ?></span>
                            <span class="skill-percentage"><?php echo esc_html($skill['percentage']); ?>%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" data-percentage="<?php echo esc_attr($skill['percentage']); ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Database & Tools -->
            <div class="skill-category fade-in-up">
                <h4><?php esc_html_e('Database & Tools', 'developerportfolio'); ?></h4>
                
                <?php 
                $database_skills_array = json_decode($database_skills, true) ?: [
                    ['name' => 'MySQL', 'percentage' => '90'],
                    ['name' => 'MongoDB', 'percentage' => '85'],
                    ['name' => 'PostgreSQL', 'percentage' => '80'],
                    ['name' => 'Redis', 'percentage' => '75'],
                    ['name' => 'Database Design', 'percentage' => '88']
                ];
                
                foreach ($database_skills_array as $skill): 
                ?>
                    <div class="skill-item">
                        <div class="skill-header">
                            <span class="skill-name"><?php echo esc_html($skill['name']); ?></span>
                            <span class="skill-percentage"><?php echo esc_html($skill['percentage']); ?>%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" data-percentage="<?php echo esc_attr($skill['percentage']); ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php 
                $tools_skills_array = json_decode($tools_skills, true) ?: [
                    ['name' => 'Git', 'percentage' => '92'],
                    ['name' => 'Webpack', 'percentage' => '78'],
                    ['name' => 'Docker', 'percentage' => '75'],
                    ['name' => 'VS Code', 'percentage' => '95'],
                    ['name' => 'Figma', 'percentage' => '80']
                ];
                
                foreach ($tools_skills_array as $skill): 
                ?>
                    <div class="skill-item">
                        <div class="skill-header">
                            <span class="skill-name"><?php echo esc_html($skill['name']); ?></span>
                            <span class="skill-percentage"><?php echo esc_html($skill['percentage']); ?>%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" data-percentage="<?php echo esc_attr($skill['percentage']); ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>