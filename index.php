<?php
/**
 * Main template — fallback for any content type not matched by a
 * more-specific template file in the hierarchy.
 *
 * @package Tavola
 */

get_header(); ?>

<main class="site-main">
    <div class="container section">

        <?php if ( have_posts() ) : ?>

            <div class="grid grid--3">
                <?php while ( have_posts() ) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'tavola-card', array( 'class' => 'card__image' ) ); ?>
                            </a>
                        <?php endif; ?>

                        <div class="card__body">
                            <h3 class="card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <p class="card__description"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn--outline mt-1"><?php esc_html_e( 'Read More', 'tavola' ); ?></a>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <div class="pagination mt-3 text-center">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '&laquo; ' . __( 'Previous', 'tavola' ),
                    'next_text' => __( 'Next', 'tavola' ) . ' &raquo;',
                ) );
                ?>
            </div>

        <?php else : ?>

            <div class="text-center">
                <h2><?php esc_html_e( 'Nothing found', 'tavola' ); ?></h2>
                <p class="text-muted"><?php esc_html_e( 'It looks like nothing was found at this location.', 'tavola' ); ?></p>
            </div>

        <?php endif; ?>

    </div><!-- .container -->
</main>

<?php get_footer(); ?>
