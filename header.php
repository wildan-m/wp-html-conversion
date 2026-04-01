<?php
/**
 * Theme header.
 *
 * Converted from the original static HTML navigation bar. Preserves the
 * same class-name structure so that all original CSS rules continue to
 * apply without modification.
 *
 * @package Tavola
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ====================================================================
     Site Header — converted from static HTML nav component
     ==================================================================== -->
<header class="site-header" id="site-header">
    <div class="container site-header__inner">

        <!-- Brand / Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__brand" aria-label="<?php bloginfo( 'name' ); ?>">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="site-header__logo-text"><?php bloginfo( 'name' ); ?></span>
            <?php endif; ?>
        </a>

        <!-- Primary Navigation -->
        <nav class="site-nav" id="site-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'tavola' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'site-nav__list',
                'fallback_cb'    => 'tavola_fallback_menu',
                'depth'          => 2,
            ) );
            ?>
        </nav>

        <!-- WooCommerce Cart Icon (if WC is active) -->
        <?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="site-header__cart" aria-label="<?php esc_attr_e( 'View cart', 'tavola' ); ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <span class="site-header__cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
            </a>
        <?php endif; ?>

        <!-- Mobile Menu Toggle -->
        <button class="site-header__hamburger" id="menu-toggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'tavola' ); ?>" aria-expanded="false" aria-controls="site-nav">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>

    </div><!-- .site-header__inner -->
</header>

<?php
/**
 * Fallback menu when no menu has been assigned to the "primary" location.
 */
function tavola_fallback_menu() {
    echo '<ul class="site-nav__list">';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'tavola' ) . '</a></li>';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/menu/' ) ) . '">' . esc_html__( 'Menu', 'tavola' ) . '</a></li>';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/reservations/' ) ) . '">' . esc_html__( 'Reservations', 'tavola' ) . '</a></li>';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About', 'tavola' ) . '</a></li>';
    if ( function_exists( 'wc_get_page_permalink' ) ) {
        echo '<li class="menu-item"><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Order Online', 'tavola' ) . '</a></li>';
    }
    echo '</ul>';
}
?>
