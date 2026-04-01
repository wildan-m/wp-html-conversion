<?php
/**
 * Template Name: Menu Page
 *
 * Filterable restaurant menu page. Converted from the original static HTML
 * menu grid — the category filter buttons and card layout are preserved
 * from the source markup so the original CSS applies without changes.
 *
 * Category filtering is handled client-side via js/main.js, keeping the
 * page fast (no AJAX round-trips for simple filtering).
 *
 * @package Tavola
 */

get_header(); ?>

<main class="site-main">

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="section__heading">
                <span><?php esc_html_e( 'Our Kitchen', 'tavola' ); ?></span>
                <h1><?php esc_html_e( 'The Menu', 'tavola' ); ?></h1>
                <p class="text-muted"><?php esc_html_e( 'Seasonally inspired, locally sourced. Our menu evolves with the harvest.', 'tavola' ); ?></p>
            </div>
        </div>
    </section>

    <!-- Category Filters -->
    <section class="menu-filters">
        <div class="container text-center">
            <?php
            $categories = get_terms( array(
                'taxonomy'   => 'menu_category',
                'hide_empty' => true,
            ) );
            ?>
            <div class="menu-filters__buttons" id="menu-filters">
                <button class="menu-filters__btn active" data-filter="all"><?php esc_html_e( 'All', 'tavola' ); ?></button>
                <?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
                    <?php foreach ( $categories as $cat ) : ?>
                        <button class="menu-filters__btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>"><?php echo esc_html( $cat->name ); ?></button>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Menu Grid -->
    <section class="section">
        <div class="container">
            <?php
            $menu_data = tavola_get_menu_by_category();

            if ( ! empty( $menu_data ) ) : ?>
                <div class="grid grid--3" id="menu-grid">
                    <?php foreach ( $menu_data as $slug => $group ) :
                        foreach ( $group['items'] as $item ) :
                            $price      = get_post_meta( $item->ID, '_tavola_price', true );
                            $calories   = get_post_meta( $item->ID, '_tavola_calories', true );
                            $vegetarian = get_post_meta( $item->ID, '_tavola_vegetarian', true );
                            $allergens  = get_post_meta( $item->ID, '_tavola_allergens', true );
                    ?>
                        <article class="card menu-item-card" data-category="<?php echo esc_attr( $slug ); ?>">
                            <?php if ( has_post_thumbnail( $item->ID ) ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>">
                                    <?php echo get_the_post_thumbnail( $item->ID, 'tavola-card', array( 'class' => 'card__image' ) ); ?>
                                </a>
                            <?php else : ?>
                                <div class="card__image card__image--placeholder"></div>
                            <?php endif; ?>

                            <div class="card__body">
                                <div class="card__meta">
                                    <span class="card__category"><?php echo esc_html( $group['term']->name ); ?></span>
                                    <?php if ( '1' === $vegetarian ) : ?>
                                        <span class="card__badge"><?php esc_html_e( 'V', 'tavola' ); ?></span>
                                    <?php endif; ?>
                                </div>

                                <h3 class="card__title">
                                    <a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( $item->post_title ); ?></a>
                                </h3>

                                <?php if ( $price ) : ?>
                                    <p class="card__price">$<?php echo esc_html( number_format( (float) $price, 2 ) ); ?></p>
                                <?php endif; ?>

                                <p class="card__description"><?php echo esc_html( wp_trim_words( $item->post_excerpt ?: $item->post_content, 18 ) ); ?></p>

                                <div class="card__details">
                                    <?php if ( $calories ) : ?>
                                        <span class="card__detail"><?php echo esc_html( $calories ); ?> <?php esc_html_e( 'cal', 'tavola' ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( $allergens ) : ?>
                                        <span class="card__detail"><?php echo esc_html( $allergens ); ?></span>
                                    <?php endif; ?>
                                </div>

                                <a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="btn btn--outline mt-1"><?php esc_html_e( 'View Details', 'tavola' ); ?></a>
                            </div>
                        </article>
                    <?php
                        endforeach;
                    endforeach; ?>
                </div>
            <?php else : ?>
                <p class="text-center text-muted"><?php esc_html_e( 'Menu items will appear here once they are added in the admin.', 'tavola' ); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Online Ordering CTA -->
    <?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
        <section class="section section--alt text-center">
            <div class="container">
                <h2><?php esc_html_e( 'Order for Pickup or Delivery', 'tavola' ); ?></h2>
                <p class="text-muted"><?php esc_html_e( 'Browse our full online menu, customize your order, and pay securely with Stripe.', 'tavola' ); ?></p>
                <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--primary btn--large mt-2"><?php esc_html_e( 'Order Online', 'tavola' ); ?></a>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
