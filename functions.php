<?php
/**
 * Tavola Theme — functions and definitions.
 *
 * Handles theme setup, asset enqueuing, navigation registration,
 * WooCommerce support, custom post types, CRM integration, and
 * the AJAX endpoint for reservation form submissions.
 *
 * @package Tavola
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ==========================================================================
   Constants
   ========================================================================== */

define( 'TAVOLA_VERSION', '1.0.0' );
define( 'TAVOLA_DIR', get_template_directory() );
define( 'TAVOLA_URI', get_template_directory_uri() );

/* ==========================================================================
   Includes
   ========================================================================== */

require_once TAVOLA_DIR . '/inc/custom-post-types.php';
require_once TAVOLA_DIR . '/inc/crm-integration.php';

/* ==========================================================================
   Theme Setup
   ========================================================================== */

/**
 * Core theme support declarations — runs on after_setup_theme.
 */
function tavola_setup() {
    /* Translation support */
    load_theme_textdomain( 'tavola', TAVOLA_DIR . '/languages' );

    /* HTML5 markup for core components */
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    /* Post thumbnails for menu items and pages */
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'tavola-card', 600, 400, true );
    add_image_size( 'tavola-hero', 1920, 900, true );

    /* Custom logo */
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    /* Title tag */
    add_theme_support( 'title-tag' );

    /* Automatic feed links */
    add_theme_support( 'automatic-feed-links' );

    /* Wide alignment for the block editor */
    add_theme_support( 'align-wide' );

    /* ---- WooCommerce support ---- */
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 1,
            'max_columns'     => 4,
        ),
    ) );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    /* Navigation menus */
    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'tavola' ),
        'footer'  => __( 'Footer Navigation', 'tavola' ),
    ) );
}
add_action( 'after_setup_theme', 'tavola_setup' );

/* ==========================================================================
   Enqueue Styles & Scripts
   ========================================================================== */

/**
 * Load front-end CSS and JavaScript.
 */
function tavola_enqueue_assets() {
    /* Google Fonts — Playfair Display + Inter */
    wp_enqueue_style(
        'tavola-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap',
        array(),
        null
    );

    /* Main stylesheet (style.css at theme root) */
    wp_enqueue_style(
        'tavola-style',
        get_stylesheet_uri(),
        array( 'tavola-google-fonts' ),
        TAVOLA_VERSION
    );

    /* Custom overrides — loaded after WooCommerce styles */
    wp_enqueue_style(
        'tavola-custom',
        TAVOLA_URI . '/css/custom.css',
        array( 'tavola-style' ),
        TAVOLA_VERSION
    );

    /* Main JS bundle */
    wp_enqueue_script(
        'tavola-main',
        TAVOLA_URI . '/js/main.js',
        array(),
        TAVOLA_VERSION,
        true
    );

    /* Pass data to JS for the AJAX reservation handler */
    wp_localize_script( 'tavola-main', 'tavolaData', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'tavola_reservation' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'tavola_enqueue_assets' );

/* ==========================================================================
   Widget Areas
   ========================================================================== */

/**
 * Register widget areas.
 */
function tavola_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Footer Column 1', 'tavola' ),
        'id'            => 'footer-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 2', 'tavola' ),
        'id'            => 'footer-2',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'tavola_widgets_init' );

/* ==========================================================================
   AJAX Reservation Handler
   ========================================================================== */

/**
 * Process reservation form submissions via AJAX.
 *
 * Creates a reservation CPT entry, then forwards the data to the configured
 * CRM webhook (e.g. Go High Level) via Tavola_CRM_Integration::send().
 */
function tavola_handle_reservation() {
    check_ajax_referer( 'tavola_reservation', 'nonce' );

    $required = array( 'guest_name', 'guest_email', 'party_size', 'reservation_date', 'reservation_time' );
    foreach ( $required as $field ) {
        if ( empty( $_POST[ $field ] ) ) {
            wp_send_json_error( array(
                'message' => sprintf(
                    /* translators: %s: missing field name */
                    __( 'Please fill in the %s field.', 'tavola' ),
                    str_replace( '_', ' ', $field )
                ),
            ) );
        }
    }

    $guest_name = sanitize_text_field( $_POST['guest_name'] );
    $guest_email = sanitize_email( $_POST['guest_email'] );
    $guest_phone = sanitize_text_field( $_POST['guest_phone'] ?? '' );
    $party_size  = absint( $_POST['party_size'] );
    $date        = sanitize_text_field( $_POST['reservation_date'] );
    $time        = sanitize_text_field( $_POST['reservation_time'] );
    $notes       = sanitize_textarea_field( $_POST['reservation_notes'] ?? '' );

    /* Validate email */
    if ( ! is_email( $guest_email ) ) {
        wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'tavola' ) ) );
    }

    /* Create the reservation post */
    $post_id = wp_insert_post( array(
        'post_type'   => 'reservation',
        'post_title'  => sprintf( '%s — %s %s', $guest_name, $date, $time ),
        'post_status' => 'publish',
    ) );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( array( 'message' => __( 'Could not save reservation. Please try again.', 'tavola' ) ) );
    }

    /* Store meta */
    update_post_meta( $post_id, '_tavola_guest_name', $guest_name );
    update_post_meta( $post_id, '_tavola_guest_email', $guest_email );
    update_post_meta( $post_id, '_tavola_guest_phone', $guest_phone );
    update_post_meta( $post_id, '_tavola_party_size', $party_size );
    update_post_meta( $post_id, '_tavola_reservation_date', $date );
    update_post_meta( $post_id, '_tavola_reservation_time', $time );
    update_post_meta( $post_id, '_tavola_reservation_notes', $notes );
    update_post_meta( $post_id, '_tavola_reservation_status', 'pending' );

    /* Forward to CRM webhook */
    Tavola_CRM_Integration::send( 'reservation', array(
        'name'       => $guest_name,
        'email'      => $guest_email,
        'phone'      => $guest_phone,
        'party_size' => $party_size,
        'date'       => $date,
        'time'       => $time,
        'notes'      => $notes,
    ) );

    /* Send confirmation email to the guest */
    $subject = sprintf(
        /* translators: %s: restaurant name */
        __( 'Reservation Confirmation — %s', 'tavola' ),
        get_bloginfo( 'name' )
    );
    $message = sprintf(
        __( "Thank you, %1\$s!\n\nYour reservation for %2\$d guests on %3\$s at %4\$s has been received.\n\nWe will confirm shortly.\n\n— %5\$s", 'tavola' ),
        $guest_name,
        $party_size,
        $date,
        $time,
        get_bloginfo( 'name' )
    );
    wp_mail( $guest_email, $subject, $message );

    wp_send_json_success( array(
        'message' => __( 'Your reservation has been received! Check your email for confirmation.', 'tavola' ),
    ) );
}
add_action( 'wp_ajax_tavola_reservation', 'tavola_handle_reservation' );
add_action( 'wp_ajax_nopriv_tavola_reservation', 'tavola_handle_reservation' );

/* ==========================================================================
   Stripe Webhook Handler (placeholder for payment verification)
   ========================================================================== */

/**
 * REST API endpoint for Stripe webhooks.
 *
 * Validates the Stripe signature, processes checkout.session.completed events,
 * and updates the corresponding WooCommerce order status.
 *
 * Note: This is a supplementary handler for custom payment flows outside the
 * standard WooCommerce Stripe gateway. For typical setups the gateway plugin
 * handles webhooks automatically.
 */
function tavola_register_stripe_webhook() {
    register_rest_route( 'tavola/v1', '/stripe-webhook', array(
        'methods'             => 'POST',
        'callback'            => 'tavola_process_stripe_webhook',
        'permission_callback' => '__return_true',
    ) );
}
add_action( 'rest_api_init', 'tavola_register_stripe_webhook' );

/**
 * Process incoming Stripe webhook events.
 *
 * @param WP_REST_Request $request The incoming request.
 * @return WP_REST_Response
 */
function tavola_process_stripe_webhook( WP_REST_Request $request ) {
    $payload   = $request->get_body();
    $sig       = $request->get_header( 'Stripe-Signature' );
    $secret    = defined( 'TAVOLA_STRIPE_WEBHOOK_SECRET' ) ? TAVOLA_STRIPE_WEBHOOK_SECRET : '';

    if ( empty( $secret ) ) {
        return new WP_REST_Response( array( 'error' => 'Webhook secret not configured' ), 500 );
    }

    /* Verify signature */
    $elements   = explode( ',', $sig );
    $timestamp  = '';
    $signatures = array();

    foreach ( $elements as $element ) {
        list( $key, $value ) = explode( '=', $element, 2 );
        if ( 't' === trim( $key ) ) {
            $timestamp = $value;
        }
        if ( 'v1' === trim( $key ) ) {
            $signatures[] = $value;
        }
    }

    $signed_payload  = $timestamp . '.' . $payload;
    $expected_sig    = hash_hmac( 'sha256', $signed_payload, $secret );

    if ( ! in_array( $expected_sig, $signatures, true ) ) {
        return new WP_REST_Response( array( 'error' => 'Invalid signature' ), 403 );
    }

    /* Parse the event */
    $event = json_decode( $payload, true );

    if ( ! $event || empty( $event['type'] ) ) {
        return new WP_REST_Response( array( 'error' => 'Invalid payload' ), 400 );
    }

    switch ( $event['type'] ) {
        case 'checkout.session.completed':
            $session  = $event['data']['object'];
            $order_id = $session['metadata']['order_id'] ?? null;

            if ( $order_id && function_exists( 'wc_get_order' ) ) {
                $order = wc_get_order( $order_id );
                if ( $order ) {
                    $order->payment_complete( $session['payment_intent'] );
                    $order->add_order_note( __( 'Payment confirmed via Tavola Stripe webhook.', 'tavola' ) );
                }
            }
            break;

        case 'payment_intent.payment_failed':
            $intent   = $event['data']['object'];
            $order_id = $intent['metadata']['order_id'] ?? null;

            if ( $order_id && function_exists( 'wc_get_order' ) ) {
                $order = wc_get_order( $order_id );
                if ( $order ) {
                    $order->update_status( 'failed', __( 'Payment failed (Stripe webhook).', 'tavola' ) );
                }
            }
            break;

        default:
            /* Unhandled event type — acknowledge receipt */
            break;
    }

    return new WP_REST_Response( array( 'received' => true ), 200 );
}

/* ==========================================================================
   WooCommerce Tweaks
   ========================================================================== */

/**
 * Override the default WooCommerce wrapper markup to match the theme layout.
 */
function tavola_wc_wrapper_start() {
    echo '<main class="site-main"><div class="container">';
}

function tavola_wc_wrapper_end() {
    echo '</div></main>';
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', 'tavola_wc_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content', 'tavola_wc_wrapper_end', 10 );

/**
 * Adjust the number of products per row on the shop page.
 *
 * @return int
 */
function tavola_wc_products_per_row() {
    return 3;
}
add_filter( 'loop_shop_columns', 'tavola_wc_products_per_row' );

/**
 * Custom "Add to Cart" button for menu items that link to a WC product.
 *
 * @param int $menu_item_id The menu_item post ID.
 */
function tavola_add_to_cart_button( $menu_item_id ) {
    $product_id = get_post_meta( $menu_item_id, '_tavola_wc_product_id', true );

    if ( ! $product_id || ! function_exists( 'wc_get_product' ) ) {
        return;
    }

    $product = wc_get_product( $product_id );

    if ( ! $product || ! $product->is_purchasable() ) {
        return;
    }

    printf(
        '<a href="%s" data-quantity="1" class="btn btn--primary add_to_cart_button ajax_add_to_cart" data-product_id="%d" aria-label="%s">%s — %s</a>',
        esc_url( $product->add_to_cart_url() ),
        esc_attr( $product_id ),
        esc_attr( sprintf( __( 'Add %s to cart', 'tavola' ), $product->get_name() ) ),
        esc_html__( 'Order Now', 'tavola' ),
        esc_html( $product->get_price_html() )
    );
}

/* ==========================================================================
   Template Helpers
   ========================================================================== */

/**
 * Return an array of featured menu_item posts.
 *
 * @param int $count Number of items to retrieve.
 * @return WP_Post[]
 */
function tavola_get_featured_dishes( $count = 6 ) {
    return get_posts( array(
        'post_type'      => 'menu_item',
        'posts_per_page' => $count,
        'meta_key'       => '_tavola_featured',
        'meta_value'     => '1',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ) );
}

/**
 * Retrieve all menu categories with their items, used on the menu page.
 *
 * @return array Associative array keyed by term slug.
 */
function tavola_get_menu_by_category() {
    $categories = get_terms( array(
        'taxonomy'   => 'menu_category',
        'hide_empty' => true,
    ) );

    $menu = array();

    if ( is_wp_error( $categories ) || empty( $categories ) ) {
        return $menu;
    }

    foreach ( $categories as $cat ) {
        $items = get_posts( array(
            'post_type'      => 'menu_item',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'menu_category',
                    'field'    => 'slug',
                    'terms'    => $cat->slug,
                ),
            ),
        ) );

        $menu[ $cat->slug ] = array(
            'term'  => $cat,
            'items' => $items,
        );
    }

    return $menu;
}
