<?php
/**
 * Single Menu Item template.
 *
 * Displays the full detail view for a single dish, including nutritional
 * info, allergens, and a WooCommerce add-to-cart button when the item is
 * linked to a product.
 *
 * @package Tavola
 */

get_header(); ?>

<main class="site-main">
    <section class="section">
        <div class="container">

            <?php while ( have_posts() ) : the_post();
                $price      = get_post_meta( get_the_ID(), '_tavola_price', true );
                $calories   = get_post_meta( get_the_ID(), '_tavola_calories', true );
                $allergens  = get_post_meta( get_the_ID(), '_tavola_allergens', true );
                $prep_time  = get_post_meta( get_the_ID(), '_tavola_prep_time', true );
                $vegetarian = get_post_meta( get_the_ID(), '_tavola_vegetarian', true );
                $categories = get_the_terms( get_the_ID(), 'menu_category' );
            ?>

            <!-- Breadcrumb -->
            <nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'tavola' ); ?>">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'tavola' ); ?></a>
                <span class="breadcrumb__separator">/</span>
                <a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>"><?php esc_html_e( 'Menu', 'tavola' ); ?></a>
                <span class="breadcrumb__separator">/</span>
                <span class="breadcrumb__current"><?php the_title(); ?></span>
            </nav>

            <div class="dish-detail">
                <!-- Dish Image -->
                <div class="dish-detail__image-wrap">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'large', array( 'class' => 'dish-detail__image' ) ); ?>
                    <?php else : ?>
                        <div class="dish-detail__image dish-detail__image--placeholder"></div>
                    <?php endif; ?>
                </div>

                <!-- Dish Info -->
                <div class="dish-detail__info">
                    <?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
                        <div class="dish-detail__categories">
                            <?php foreach ( $categories as $cat ) : ?>
                                <span class="dish-detail__category"><?php echo esc_html( $cat->name ); ?></span>
                            <?php endforeach; ?>
                            <?php if ( '1' === $vegetarian ) : ?>
                                <span class="dish-detail__badge"><?php esc_html_e( 'Vegetarian', 'tavola' ); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <h1 class="dish-detail__title"><?php the_title(); ?></h1>

                    <?php if ( $price ) : ?>
                        <p class="dish-detail__price">$<?php echo esc_html( number_format( (float) $price, 2 ) ); ?></p>
                    <?php endif; ?>

                    <div class="dish-detail__description">
                        <?php the_content(); ?>
                    </div>

                    <!-- Meta details grid -->
                    <div class="dish-detail__meta">
                        <?php if ( $calories ) : ?>
                            <div class="dish-detail__meta-item">
                                <span class="dish-detail__meta-label"><?php esc_html_e( 'Calories', 'tavola' ); ?></span>
                                <span class="dish-detail__meta-value"><?php echo esc_html( $calories ); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ( $prep_time ) : ?>
                            <div class="dish-detail__meta-item">
                                <span class="dish-detail__meta-label"><?php esc_html_e( 'Prep Time', 'tavola' ); ?></span>
                                <span class="dish-detail__meta-value"><?php echo esc_html( $prep_time ); ?> <?php esc_html_e( 'min', 'tavola' ); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ( $allergens ) : ?>
                            <div class="dish-detail__meta-item dish-detail__meta-item--wide">
                                <span class="dish-detail__meta-label"><?php esc_html_e( 'Allergens', 'tavola' ); ?></span>
                                <span class="dish-detail__meta-value"><?php echo esc_html( $allergens ); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- WooCommerce Add to Cart -->
                    <div class="dish-detail__actions">
                        <?php tavola_add_to_cart_button( get_the_ID() ); ?>
                        <a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'Back to Menu', 'tavola' ); ?></a>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>

            <!-- Related Dishes -->
            <?php
            $related_args = array(
                'post_type'      => 'menu_item',
                'posts_per_page' => 3,
                'post__not_in'   => array( get_the_ID() ),
                'orderby'        => 'rand',
            );

            if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) {
                $related_args['tax_query'] = array(
                    array(
                        'taxonomy' => 'menu_category',
                        'field'    => 'term_id',
                        'terms'    => wp_list_pluck( $categories, 'term_id' ),
                    ),
                );
            }

            $related = new WP_Query( $related_args );

            if ( $related->have_posts() ) : ?>
                <div class="related-dishes mt-3">
                    <h2 class="text-center mb-2"><?php esc_html_e( 'You Might Also Enjoy', 'tavola' ); ?></h2>
                    <div class="grid grid--3">
                        <?php while ( $related->have_posts() ) : $related->the_post();
                            $rel_price = get_post_meta( get_the_ID(), '_tavola_price', true );
                        ?>
                            <article class="card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'tavola-card', array( 'class' => 'card__image' ) ); ?>
                                    </a>
                                <?php endif; ?>
                                <div class="card__body">
                                    <h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <?php if ( $rel_price ) : ?>
                                        <p class="card__price">$<?php echo esc_html( number_format( (float) $rel_price, 2 ) ); ?></p>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php wp_reset_postdata(); ?>
            <?php endif; ?>

        </div>
    </section>
</main>

<?php get_footer(); ?>
