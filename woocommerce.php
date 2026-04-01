<?php
/**
 * WooCommerce template override.
 *
 * Wraps all WooCommerce output in the theme's layout structure so that
 * the shop, product, cart, and checkout pages inherit the site header,
 * footer, and visual styling without additional template overrides.
 *
 * @see https://woocommerce.com/document/third-party-custom-theme-compatibility/
 * @package Tavola
 */

get_header(); ?>

<main class="site-main woocommerce-page">

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="section__heading">
                <?php if ( is_shop() ) : ?>
                    <span><?php esc_html_e( 'Order Online', 'tavola' ); ?></span>
                    <h1><?php woocommerce_page_title(); ?></h1>
                    <p class="text-muted"><?php esc_html_e( 'Browse our menu and place your order for pickup or delivery.', 'tavola' ); ?></p>
                <?php elseif ( is_product_category() ) : ?>
                    <span><?php esc_html_e( 'Category', 'tavola' ); ?></span>
                    <h1><?php woocommerce_page_title(); ?></h1>
                <?php elseif ( is_cart() ) : ?>
                    <span><?php esc_html_e( 'Your Order', 'tavola' ); ?></span>
                    <h1><?php esc_html_e( 'Cart', 'tavola' ); ?></h1>
                <?php elseif ( is_checkout() ) : ?>
                    <span><?php esc_html_e( 'Secure Checkout', 'tavola' ); ?></span>
                    <h1><?php esc_html_e( 'Checkout', 'tavola' ); ?></h1>
                <?php elseif ( is_account_page() ) : ?>
                    <span><?php esc_html_e( 'Your Account', 'tavola' ); ?></span>
                    <h1><?php esc_html_e( 'My Account', 'tavola' ); ?></h1>
                <?php else : ?>
                    <h1><?php woocommerce_page_title(); ?></h1>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- WooCommerce Content -->
    <section class="section">
        <div class="container">
            <?php woocommerce_content(); ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
