<?php
/**
 * Custom Post Types: menu_item and reservation.
 *
 * Registers CPTs with full meta-field support so kitchen staff and
 * front-of-house can manage menu items and reservation entries directly
 * from the WordPress admin.
 *
 * @package Tavola
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the Menu Item and Reservation post types.
 */
function tavola_register_post_types() {

    /* ------------------------------------------------------------------
     * Menu Item CPT
     * ----------------------------------------------------------------*/
    $menu_labels = array(
        'name'                  => __( 'Menu Items', 'tavola' ),
        'singular_name'         => __( 'Menu Item', 'tavola' ),
        'add_new'               => __( 'Add New Item', 'tavola' ),
        'add_new_item'          => __( 'Add New Menu Item', 'tavola' ),
        'edit_item'             => __( 'Edit Menu Item', 'tavola' ),
        'new_item'              => __( 'New Menu Item', 'tavola' ),
        'view_item'             => __( 'View Menu Item', 'tavola' ),
        'search_items'          => __( 'Search Menu Items', 'tavola' ),
        'not_found'             => __( 'No menu items found', 'tavola' ),
        'not_found_in_trash'    => __( 'No menu items found in trash', 'tavola' ),
        'all_items'             => __( 'All Menu Items', 'tavola' ),
        'archives'              => __( 'Menu Archive', 'tavola' ),
        'featured_image'        => __( 'Dish Photo', 'tavola' ),
        'set_featured_image'    => __( 'Set dish photo', 'tavola' ),
        'remove_featured_image' => __( 'Remove dish photo', 'tavola' ),
    );

    register_post_type( 'menu_item', array(
        'labels'              => $menu_labels,
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array( 'slug' => 'menu-item', 'with_front' => false ),
        'menu_icon'           => 'dashicons-food',
        'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'show_in_rest'        => true,
        'taxonomies'          => array( 'menu_category' ),
        'capability_type'     => 'post',
        'show_in_nav_menus'   => true,
    ) );

    /* ------------------------------------------------------------------
     * Menu Category taxonomy
     * ----------------------------------------------------------------*/
    register_taxonomy( 'menu_category', 'menu_item', array(
        'labels'            => array(
            'name'          => __( 'Menu Categories', 'tavola' ),
            'singular_name' => __( 'Menu Category', 'tavola' ),
            'search_items'  => __( 'Search Categories', 'tavola' ),
            'all_items'     => __( 'All Categories', 'tavola' ),
            'edit_item'     => __( 'Edit Category', 'tavola' ),
            'add_new_item'  => __( 'Add New Category', 'tavola' ),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'menu-category' ),
    ) );

    /* ------------------------------------------------------------------
     * Reservation CPT (admin-only, not publicly queryable)
     * ----------------------------------------------------------------*/
    $reservation_labels = array(
        'name'               => __( 'Reservations', 'tavola' ),
        'singular_name'      => __( 'Reservation', 'tavola' ),
        'add_new'            => __( 'Add Reservation', 'tavola' ),
        'add_new_item'       => __( 'Add New Reservation', 'tavola' ),
        'edit_item'          => __( 'Edit Reservation', 'tavola' ),
        'view_item'          => __( 'View Reservation', 'tavola' ),
        'search_items'       => __( 'Search Reservations', 'tavola' ),
        'not_found'          => __( 'No reservations found', 'tavola' ),
        'not_found_in_trash' => __( 'No reservations found in trash', 'tavola' ),
        'all_items'          => __( 'All Reservations', 'tavola' ),
    );

    register_post_type( 'reservation', array(
        'labels'             => $reservation_labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => array( 'title', 'custom-fields' ),
        'show_in_rest'       => true,
        'capability_type'    => 'post',
    ) );
}
add_action( 'init', 'tavola_register_post_types' );

/**
 * Insert default menu categories on theme activation.
 */
function tavola_create_default_categories() {
    $defaults = array(
        'appetizers' => __( 'Appetizers', 'tavola' ),
        'mains'      => __( 'Mains', 'tavola' ),
        'desserts'   => __( 'Desserts', 'tavola' ),
        'drinks'     => __( 'Drinks', 'tavola' ),
    );

    foreach ( $defaults as $slug => $name ) {
        if ( ! term_exists( $slug, 'menu_category' ) ) {
            wp_insert_term( $name, 'menu_category', array( 'slug' => $slug ) );
        }
    }
}
add_action( 'after_switch_theme', 'tavola_create_default_categories' );

/* ==========================================================================
   Meta Boxes — Menu Item fields
   ========================================================================== */

/**
 * Register meta boxes for Menu Item and Reservation CPTs.
 */
function tavola_add_meta_boxes() {
    add_meta_box(
        'tavola_menu_item_details',
        __( 'Dish Details', 'tavola' ),
        'tavola_menu_item_meta_box_cb',
        'menu_item',
        'normal',
        'high'
    );

    add_meta_box(
        'tavola_reservation_details',
        __( 'Reservation Details', 'tavola' ),
        'tavola_reservation_meta_box_cb',
        'reservation',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'tavola_add_meta_boxes' );

/**
 * Render the Menu Item meta box fields.
 *
 * @param WP_Post $post Current post object.
 */
function tavola_menu_item_meta_box_cb( $post ) {
    wp_nonce_field( 'tavola_menu_item_nonce', 'tavola_menu_item_nonce_field' );

    $price        = get_post_meta( $post->ID, '_tavola_price', true );
    $calories     = get_post_meta( $post->ID, '_tavola_calories', true );
    $allergens    = get_post_meta( $post->ID, '_tavola_allergens', true );
    $prep_time    = get_post_meta( $post->ID, '_tavola_prep_time', true );
    $is_vegetarian = get_post_meta( $post->ID, '_tavola_vegetarian', true );
    $is_featured  = get_post_meta( $post->ID, '_tavola_featured', true );
    $wc_product   = get_post_meta( $post->ID, '_tavola_wc_product_id', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="tavola_price"><?php esc_html_e( 'Price ($)', 'tavola' ); ?></label></th>
            <td><input type="number" step="0.01" min="0" id="tavola_price" name="tavola_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="tavola_calories"><?php esc_html_e( 'Calories', 'tavola' ); ?></label></th>
            <td><input type="number" min="0" id="tavola_calories" name="tavola_calories" value="<?php echo esc_attr( $calories ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="tavola_allergens"><?php esc_html_e( 'Allergens', 'tavola' ); ?></label></th>
            <td><input type="text" id="tavola_allergens" name="tavola_allergens" value="<?php echo esc_attr( $allergens ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. Gluten, Dairy, Nuts', 'tavola' ); ?>" /></td>
        </tr>
        <tr>
            <th><label for="tavola_prep_time"><?php esc_html_e( 'Prep Time (min)', 'tavola' ); ?></label></th>
            <td><input type="number" min="0" id="tavola_prep_time" name="tavola_prep_time" value="<?php echo esc_attr( $prep_time ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="tavola_vegetarian"><?php esc_html_e( 'Vegetarian', 'tavola' ); ?></label></th>
            <td><input type="checkbox" id="tavola_vegetarian" name="tavola_vegetarian" value="1" <?php checked( $is_vegetarian, '1' ); ?> /></td>
        </tr>
        <tr>
            <th><label for="tavola_featured"><?php esc_html_e( 'Featured Dish', 'tavola' ); ?></label></th>
            <td><input type="checkbox" id="tavola_featured" name="tavola_featured" value="1" <?php checked( $is_featured, '1' ); ?> /></td>
        </tr>
        <tr>
            <th><label for="tavola_wc_product_id"><?php esc_html_e( 'WooCommerce Product ID', 'tavola' ); ?></label></th>
            <td>
                <input type="number" min="0" id="tavola_wc_product_id" name="tavola_wc_product_id" value="<?php echo esc_attr( $wc_product ); ?>" class="regular-text" />
                <p class="description"><?php esc_html_e( 'Link to a WooCommerce product for online ordering.', 'tavola' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Render the Reservation meta box fields.
 *
 * @param WP_Post $post Current post object.
 */
function tavola_reservation_meta_box_cb( $post ) {
    wp_nonce_field( 'tavola_reservation_nonce', 'tavola_reservation_nonce_field' );

    $guest_name  = get_post_meta( $post->ID, '_tavola_guest_name', true );
    $guest_email = get_post_meta( $post->ID, '_tavola_guest_email', true );
    $guest_phone = get_post_meta( $post->ID, '_tavola_guest_phone', true );
    $party_size  = get_post_meta( $post->ID, '_tavola_party_size', true );
    $date        = get_post_meta( $post->ID, '_tavola_reservation_date', true );
    $time        = get_post_meta( $post->ID, '_tavola_reservation_time', true );
    $notes       = get_post_meta( $post->ID, '_tavola_reservation_notes', true );
    $status      = get_post_meta( $post->ID, '_tavola_reservation_status', true ) ?: 'pending';
    ?>
    <table class="form-table">
        <tr>
            <th><label for="tavola_guest_name"><?php esc_html_e( 'Guest Name', 'tavola' ); ?></label></th>
            <td><input type="text" id="tavola_guest_name" name="tavola_guest_name" value="<?php echo esc_attr( $guest_name ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="tavola_guest_email"><?php esc_html_e( 'Email', 'tavola' ); ?></label></th>
            <td><input type="email" id="tavola_guest_email" name="tavola_guest_email" value="<?php echo esc_attr( $guest_email ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="tavola_guest_phone"><?php esc_html_e( 'Phone', 'tavola' ); ?></label></th>
            <td><input type="tel" id="tavola_guest_phone" name="tavola_guest_phone" value="<?php echo esc_attr( $guest_phone ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="tavola_party_size"><?php esc_html_e( 'Party Size', 'tavola' ); ?></label></th>
            <td><input type="number" min="1" max="20" id="tavola_party_size" name="tavola_party_size" value="<?php echo esc_attr( $party_size ); ?>" class="small-text" /></td>
        </tr>
        <tr>
            <th><label for="tavola_reservation_date"><?php esc_html_e( 'Date', 'tavola' ); ?></label></th>
            <td><input type="date" id="tavola_reservation_date" name="tavola_reservation_date" value="<?php echo esc_attr( $date ); ?>" /></td>
        </tr>
        <tr>
            <th><label for="tavola_reservation_time"><?php esc_html_e( 'Time', 'tavola' ); ?></label></th>
            <td><input type="time" id="tavola_reservation_time" name="tavola_reservation_time" value="<?php echo esc_attr( $time ); ?>" /></td>
        </tr>
        <tr>
            <th><label for="tavola_reservation_notes"><?php esc_html_e( 'Notes', 'tavola' ); ?></label></th>
            <td><textarea id="tavola_reservation_notes" name="tavola_reservation_notes" rows="3" class="large-text"><?php echo esc_textarea( $notes ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="tavola_reservation_status"><?php esc_html_e( 'Status', 'tavola' ); ?></label></th>
            <td>
                <select id="tavola_reservation_status" name="tavola_reservation_status">
                    <option value="pending" <?php selected( $status, 'pending' ); ?>><?php esc_html_e( 'Pending', 'tavola' ); ?></option>
                    <option value="confirmed" <?php selected( $status, 'confirmed' ); ?>><?php esc_html_e( 'Confirmed', 'tavola' ); ?></option>
                    <option value="cancelled" <?php selected( $status, 'cancelled' ); ?>><?php esc_html_e( 'Cancelled', 'tavola' ); ?></option>
                    <option value="completed" <?php selected( $status, 'completed' ); ?>><?php esc_html_e( 'Completed', 'tavola' ); ?></option>
                </select>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save Menu Item meta fields.
 *
 * @param int $post_id Current post ID.
 */
function tavola_save_menu_item_meta( $post_id ) {
    if ( ! isset( $_POST['tavola_menu_item_nonce_field'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( $_POST['tavola_menu_item_nonce_field'], 'tavola_menu_item_nonce' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array(
        'tavola_price'         => '_tavola_price',
        'tavola_calories'      => '_tavola_calories',
        'tavola_allergens'     => '_tavola_allergens',
        'tavola_prep_time'     => '_tavola_prep_time',
        'tavola_wc_product_id' => '_tavola_wc_product_id',
    );

    foreach ( $fields as $field => $meta_key ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_text_field( $_POST[ $field ] ) );
        }
    }

    /* Checkboxes */
    update_post_meta( $post_id, '_tavola_vegetarian', isset( $_POST['tavola_vegetarian'] ) ? '1' : '0' );
    update_post_meta( $post_id, '_tavola_featured', isset( $_POST['tavola_featured'] ) ? '1' : '0' );
}
add_action( 'save_post_menu_item', 'tavola_save_menu_item_meta' );

/**
 * Save Reservation meta fields.
 *
 * @param int $post_id Current post ID.
 */
function tavola_save_reservation_meta( $post_id ) {
    if ( ! isset( $_POST['tavola_reservation_nonce_field'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( $_POST['tavola_reservation_nonce_field'], 'tavola_reservation_nonce' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array(
        'tavola_guest_name'         => '_tavola_guest_name',
        'tavola_guest_email'        => '_tavola_guest_email',
        'tavola_guest_phone'        => '_tavola_guest_phone',
        'tavola_party_size'         => '_tavola_party_size',
        'tavola_reservation_date'   => '_tavola_reservation_date',
        'tavola_reservation_time'   => '_tavola_reservation_time',
        'tavola_reservation_notes'  => '_tavola_reservation_notes',
        'tavola_reservation_status' => '_tavola_reservation_status',
    );

    foreach ( $fields as $field => $meta_key ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_text_field( $_POST[ $field ] ) );
        }
    }
}
add_action( 'save_post_reservation', 'tavola_save_reservation_meta' );

/**
 * Add custom columns to the Menu Item admin list.
 *
 * @param array $columns Existing columns.
 * @return array Modified columns.
 */
function tavola_menu_item_admin_columns( $columns ) {
    $new = array();
    foreach ( $columns as $key => $label ) {
        $new[ $key ] = $label;
        if ( 'title' === $key ) {
            $new['price']    = __( 'Price', 'tavola' );
            $new['featured'] = __( 'Featured', 'tavola' );
        }
    }
    return $new;
}
add_filter( 'manage_menu_item_posts_columns', 'tavola_menu_item_admin_columns' );

/**
 * Populate custom columns in the Menu Item admin list.
 *
 * @param string $column  Column slug.
 * @param int    $post_id Current post ID.
 */
function tavola_menu_item_admin_column_data( $column, $post_id ) {
    switch ( $column ) {
        case 'price':
            $price = get_post_meta( $post_id, '_tavola_price', true );
            echo $price ? '$' . esc_html( number_format( (float) $price, 2 ) ) : '&mdash;';
            break;
        case 'featured':
            $featured = get_post_meta( $post_id, '_tavola_featured', true );
            echo '1' === $featured ? '&#9733;' : '&mdash;';
            break;
    }
}
add_action( 'manage_menu_item_posts_custom_column', 'tavola_menu_item_admin_column_data', 10, 2 );
