<?php
/**
 * Site Header Template Part
 * Displays the site title and navigation for interior pages
 */
?>

<div class="site-title">
    <a href="<?php echo esc_url(home_url('/')); ?>" style="color: inherit; text-decoration: none;">
        <?php bloginfo('name'); ?>
    </a>
</div>

<button class="hamburger" aria-label="Open menu">
    <span></span>
    <span></span>
    <span></span>
</button>

<div class="side-panel">
    <?php
    wp_nav_menu(array(
        'theme_location' => 'side-panel',
        'menu_class'     => 'side-menu',
        'fallback_cb'    => 'portfolio_starter_fallback_menu',
    ));
    ?>
</div>

<?php
// Fallback menu if no menu is assigned
function portfolio_starter_fallback_menu() {
    echo '<ul class="side-menu">';
    echo '<li><a href="' . home_url('/') . '">Home</a></li>';
    echo '<li><a href="' . home_url('/galleries') . '">Galleries</a></li>';
    echo '<li><a href="' . home_url('/contact') . '">Contact</a></li>';
    echo '</ul>';
}
?>