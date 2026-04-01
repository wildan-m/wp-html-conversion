<?php
/**
 * Front page template.
 *
 * Converted from the original static HTML homepage. Each section maps 1:1
 * to the original HTML component: hero, featured dishes, testimonials,
 * and reservation CTA.
 *
 * @package Tavola
 */

get_header(); ?>

<main class="site-main">

    <!-- ================================================================
         Hero Section — originally a static full-viewport div with
         background-image; now pulls the featured image from the front
         page or falls back to a default.
         ================================================================ -->
    <section class="hero" id="hero">
        <div class="hero__overlay"></div>
        <div class="hero__content container">
            <span class="hero__tagline"><?php esc_html_e( 'Seasonal Italian Kitchen', 'tavola' ); ?></span>
            <h1 class="hero__title"><?php esc_html_e( 'An Evening Worth Savoring', 'tavola' ); ?></h1>
            <p class="hero__subtitle"><?php esc_html_e( 'Wood-fired dishes crafted from locally sourced ingredients, served in an intimate candlelit setting in the heart of Portland.', 'tavola' ); ?></p>
            <div class="hero__actions">
                <a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn--primary btn--large"><?php esc_html_e( 'Reserve a Table', 'tavola' ); ?></a>
                <a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="btn btn--outline btn--large"><?php esc_html_e( 'View Menu', 'tavola' ); ?></a>
            </div>
        </div>
    </section>

    <!-- ================================================================
         Featured Dishes — grid of menu_item CPT entries marked as
         "featured" in the admin. Replaces the original hard-coded HTML
         cards with a dynamic WP_Query loop.
         ================================================================ -->
    <section class="section" id="featured-dishes">
        <div class="container">
            <div class="section__heading">
                <span><?php esc_html_e( 'From Our Kitchen', 'tavola' ); ?></span>
                <h2><?php esc_html_e( 'Signature Dishes', 'tavola' ); ?></h2>
            </div>

            <?php
            $featured = tavola_get_featured_dishes( 6 );

            if ( ! empty( $featured ) ) : ?>
                <div class="grid grid--3">
                    <?php foreach ( $featured as $dish ) :
                        $price      = get_post_meta( $dish->ID, '_tavola_price', true );
                        $vegetarian = get_post_meta( $dish->ID, '_tavola_vegetarian', true );
                    ?>
                        <article class="card">
                            <?php if ( has_post_thumbnail( $dish->ID ) ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $dish->ID ) ); ?>">
                                    <?php echo get_the_post_thumbnail( $dish->ID, 'tavola-card', array( 'class' => 'card__image' ) ); ?>
                                </a>
                            <?php else : ?>
                                <div class="card__image card__image--placeholder"></div>
                            <?php endif; ?>

                            <div class="card__body">
                                <?php if ( '1' === $vegetarian ) : ?>
                                    <span class="card__badge"><?php esc_html_e( 'Vegetarian', 'tavola' ); ?></span>
                                <?php endif; ?>
                                <h3 class="card__title">
                                    <a href="<?php echo esc_url( get_permalink( $dish->ID ) ); ?>"><?php echo esc_html( $dish->post_title ); ?></a>
                                </h3>
                                <?php if ( $price ) : ?>
                                    <p class="card__price">$<?php echo esc_html( number_format( (float) $price, 2 ) ); ?></p>
                                <?php endif; ?>
                                <p class="card__description"><?php echo esc_html( wp_trim_words( $dish->post_excerpt ?: $dish->post_content, 15 ) ); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-3">
                    <a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'Full Menu', 'tavola' ); ?></a>
                </div>
            <?php else : ?>
                <p class="text-center text-muted"><?php esc_html_e( 'Featured dishes will appear here once menu items are added.', 'tavola' ); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- ================================================================
         Parallax Divider — atmospheric image break between content
         sections. Originally an inline <div> with CSS background-attachment.
         ================================================================ -->
    <section class="parallax-divider" data-parallax aria-hidden="true">
        <div class="parallax-divider__overlay"></div>
    </section>

    <!-- ================================================================
         Testimonials Carousel — converted from a Swiper.js slider in
         the original HTML to a lightweight CSS/JS carousel.
         ================================================================ -->
    <section class="section section--alt" id="testimonials">
        <div class="container">
            <div class="section__heading">
                <span><?php esc_html_e( 'What Our Guests Say', 'tavola' ); ?></span>
                <h2><?php esc_html_e( 'Kind Words', 'tavola' ); ?></h2>
            </div>

            <div class="testimonials-carousel" id="testimonials-carousel">
                <div class="testimonials-carousel__track">
                    <?php
                    /**
                     * Testimonials — in a full build these would come from a CPT
                     * or an ACF repeater. For now they are filterable via a hook
                     * so the client can manage them from a plugin or child theme.
                     */
                    $testimonials = apply_filters( 'tavola_testimonials', array(
                        array(
                            'quote'  => 'The handmade pappardelle with wild boar ragu was transcendent. Every dish tells a story of care and craft.',
                            'author' => 'Sarah M.',
                            'role'   => 'Portland Monthly',
                        ),
                        array(
                            'quote'  => 'Tavola has become our anniversary tradition. The wine pairings are impeccable and the staff treats you like family.',
                            'author' => 'James & Lena R.',
                            'role'   => 'Regular Guests',
                        ),
                        array(
                            'quote'  => 'I flew in from New York specifically for the tasting menu. Worth every mile. Book the chef\'s table if you can.',
                            'author' => 'David K.',
                            'role'   => 'Food & Wine Contributor',
                        ),
                    ) );

                    foreach ( $testimonials as $testimonial ) : ?>
                        <blockquote class="testimonial-card">
                            <p class="testimonial-card__quote">&ldquo;<?php echo esc_html( $testimonial['quote'] ); ?>&rdquo;</p>
                            <footer class="testimonial-card__footer">
                                <cite class="testimonial-card__author"><?php echo esc_html( $testimonial['author'] ); ?></cite>
                                <?php if ( ! empty( $testimonial['role'] ) ) : ?>
                                    <span class="testimonial-card__role"><?php echo esc_html( $testimonial['role'] ); ?></span>
                                <?php endif; ?>
                            </footer>
                        </blockquote>
                    <?php endforeach; ?>
                </div>

                <!-- Carousel controls -->
                <div class="testimonials-carousel__controls">
                    <button class="testimonials-carousel__btn" data-carousel="prev" aria-label="<?php esc_attr_e( 'Previous testimonial', 'tavola' ); ?>">&larr;</button>
                    <div class="testimonials-carousel__dots" id="carousel-dots"></div>
                    <button class="testimonials-carousel__btn" data-carousel="next" aria-label="<?php esc_attr_e( 'Next testimonial', 'tavola' ); ?>">&rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         Reservation CTA — drives visitors to the booking page.
         ================================================================ -->
    <section class="cta-section" id="reserve-cta">
        <div class="container text-center">
            <div class="section__heading">
                <span><?php esc_html_e( 'Your Table Awaits', 'tavola' ); ?></span>
                <h2><?php esc_html_e( 'Make a Reservation', 'tavola' ); ?></h2>
            </div>
            <p class="cta-section__text"><?php esc_html_e( 'Join us for an unforgettable evening. We accommodate parties of up to 20 guests, including private dining arrangements for special occasions.', 'tavola' ); ?></p>
            <a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn--primary btn--large"><?php esc_html_e( 'Book Now', 'tavola' ); ?></a>
        </div>
    </section>

</main>

<?php get_footer(); ?>
