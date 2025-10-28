<?php
/**
 * The template for displaying the footer
 */
$footer_copyright = get_theme_mod('developerportfolio_footer_copyright', '© 2024 John Doe. All rights reserved.');
?>

</div><!-- #page -->

<footer id="colophon" class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <div class="site-info">
                    <p><?php echo wp_kses_post($footer_copyright); ?></p>
                </div>
            </div>
            
            <div class="footer-section">
                <?php
                $social_links = get_theme_mod('developerportfolio_social_links', '');
                if ($social_links) :
                    $social_links = json_decode($social_links, true);
                    if (is_array($social_links)) :
                ?>
                    <div class="footer-social">
                        <?php foreach ($social_links as $link) : ?>
                            <a href="<?php echo esc_url($link['url']); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr($link['name']); ?>">
                                <?php echo esc_html($link['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php
                    endif;
                endif;
                ?>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>