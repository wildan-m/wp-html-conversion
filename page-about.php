<?php
/**
 * Template Name: About Page
 *
 * About page with restaurant story and team section.
 * Converted from the original static HTML about page — preserves the
 * two-column story layout and team member grid from the source markup.
 *
 * @package Tavola
 */

get_header(); ?>

<main class="site-main">

    <!-- Page Header -->
    <section class="page-header page-header--about">
        <div class="container">
            <div class="section__heading">
                <span><?php esc_html_e( 'Our Story', 'tavola' ); ?></span>
                <h1><?php esc_html_e( 'About Tavola', 'tavola' ); ?></h1>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="section">
        <div class="container">
            <div class="about-story">
                <div class="about-story__content">
                    <h2><?php esc_html_e( 'From Our Family to Yours', 'tavola' ); ?></h2>
                    <p><?php esc_html_e( 'Tavola was born in 2016 from a simple conviction: that great food begins with honest ingredients and ends at a table surrounded by people you love. Our founders, Marco and Elena Rossi, left their careers in Milan to bring the warmth of Italian family dining to Portland\'s vibrant food scene.', 'tavola' ); ?></p>
                    <p><?php esc_html_e( 'Every morning, our team visits local farms and the Portland Saturday Market to source the day\'s produce. Our pasta is made in-house daily, our bread is baked in a wood-fired oven built by a third-generation mason from Naples, and our wine list is curated by a certified sommelier who makes annual trips to small Italian vineyards.', 'tavola' ); ?></p>
                    <p><?php esc_html_e( 'The name "Tavola" means "table" in Italian — and that is what we are at our core. Not just a restaurant, but a gathering place where conversation flows as freely as the Chianti.', 'tavola' ); ?></p>
                </div>
                <div class="about-story__image">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'large', array( 'class' => 'about-story__photo' ) ); ?>
                    <?php else : ?>
                        <div class="about-story__photo about-story__photo--placeholder"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="section section--alt">
        <div class="container">
            <div class="section__heading">
                <span><?php esc_html_e( 'What Drives Us', 'tavola' ); ?></span>
                <h2><?php esc_html_e( 'Our Values', 'tavola' ); ?></h2>
            </div>

            <div class="grid grid--3">
                <div class="value-card text-center">
                    <div class="value-card__icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3><?php esc_html_e( 'Integrity', 'tavola' ); ?></h3>
                    <p class="text-muted"><?php esc_html_e( 'We source responsibly, pay fairly, and run a kitchen where every member of the team takes pride in what lands on the plate.', 'tavola' ); ?></p>
                </div>

                <div class="value-card text-center">
                    <div class="value-card__icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3><?php esc_html_e( 'Community', 'tavola' ); ?></h3>
                    <p class="text-muted"><?php esc_html_e( 'We partner with local farms, host charity dinners quarterly, and mentor culinary students from Portland Community College.', 'tavola' ); ?></p>
                </div>

                <div class="value-card text-center">
                    <div class="value-card__icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <h3><?php esc_html_e( 'Excellence', 'tavola' ); ?></h3>
                    <p class="text-muted"><?php esc_html_e( 'From the hand-rolled pasta to the custom ceramic plates, every detail is considered. Good enough never is.', 'tavola' ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="section" id="team">
        <div class="container">
            <div class="section__heading">
                <span><?php esc_html_e( 'The People', 'tavola' ); ?></span>
                <h2><?php esc_html_e( 'Meet Our Team', 'tavola' ); ?></h2>
            </div>

            <?php
            /**
             * Team members — filterable via hook. In a full build these would
             * be managed via ACF fields or a custom options page.
             */
            $team = apply_filters( 'tavola_team_members', array(
                array(
                    'name'  => 'Marco Rossi',
                    'role'  => 'Executive Chef & Co-Owner',
                    'bio'   => 'Trained at ALMA in Parma, Marco spent a decade in Michelin-starred kitchens across Italy before bringing his passion for regional cuisine to Portland.',
                ),
                array(
                    'name'  => 'Elena Rossi',
                    'role'  => 'General Manager & Co-Owner',
                    'bio'   => 'Elena oversees front-of-house operations, private events, and the restaurant\'s community partnerships. Her warmth sets the tone for every guest\'s experience.',
                ),
                array(
                    'name'  => 'Tomás Herrera',
                    'role'  => 'Sous Chef',
                    'bio'   => 'A Portland native with a background in French and Mexican cuisine, Tomás brings creative energy and discipline to the kitchen line.',
                ),
                array(
                    'name'  => 'Mei-Ling Chen',
                    'role'  => 'Pastry Chef',
                    'bio'   => 'Mei-Ling trained at Le Cordon Bleu and specializes in desserts that balance Italian tradition with Pacific Northwest ingredients.',
                ),
                array(
                    'name'  => 'Adriano Bianchi',
                    'role'  => 'Sommelier',
                    'bio'   => 'Certified through the Court of Master Sommeliers, Adriano curates our wine program with a focus on small-production Italian and Oregon wines.',
                ),
                array(
                    'name'  => 'Priya Nair',
                    'role'  => 'Events Coordinator',
                    'bio'   => 'Priya manages private dining, corporate events, and seasonal pop-ups, ensuring every gathering at Tavola is flawlessly executed.',
                ),
            ) );
            ?>

            <div class="grid grid--3">
                <?php foreach ( $team as $member ) : ?>
                    <div class="team-card">
                        <div class="team-card__avatar">
                            <span class="team-card__initial"><?php echo esc_html( mb_substr( $member['name'], 0, 1 ) ); ?></span>
                        </div>
                        <h3 class="team-card__name"><?php echo esc_html( $member['name'] ); ?></h3>
                        <p class="team-card__role"><?php echo esc_html( $member['role'] ); ?></p>
                        <p class="team-card__bio"><?php echo esc_html( $member['bio'] ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container text-center">
            <h2><?php esc_html_e( 'Come Dine With Us', 'tavola' ); ?></h2>
            <p class="text-muted"><?php esc_html_e( 'Experience the flavors, warmth, and hospitality that make Tavola a Portland favorite.', 'tavola' ); ?></p>
            <a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn--primary btn--large mt-2"><?php esc_html_e( 'Reserve a Table', 'tavola' ); ?></a>
        </div>
    </section>

</main>

<?php get_footer(); ?>
