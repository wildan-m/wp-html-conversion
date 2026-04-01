<?php
/**
 * Theme footer.
 *
 * Converted from the original static HTML footer section. Includes
 * contact details, social media links, and a newsletter sign-up form.
 *
 * @package Tavola
 */
?>

<!-- ====================================================================
     Site Footer — converted from static HTML footer component
     ==================================================================== -->
<footer class="site-footer">
    <div class="container">
        <div class="site-footer__grid">

            <!-- Column 1: About -->
            <div class="site-footer__col">
                <h4 class="site-footer__heading"><?php bloginfo( 'name' ); ?></h4>
                <p class="site-footer__text">
                    <?php echo esc_html( get_bloginfo( 'description' ) ?: __( 'An intimate dining experience crafted with passion, fresh ingredients, and a commitment to culinary excellence.', 'tavola' ) ); ?>
                </p>
                <div class="site-footer__social">
                    <a href="#" aria-label="Facebook" class="site-footer__social-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" aria-label="Instagram" class="site-footer__social-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="#" aria-label="Twitter / X" class="site-footer__social-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" aria-label="TripAdvisor" class="site-footer__social-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8z"/><circle cx="8.5" cy="12" r="2.5"/><circle cx="15.5" cy="12" r="2.5"/></svg>
                    </a>
                </div>
            </div>

            <!-- Column 2: Contact -->
            <div class="site-footer__col">
                <h4 class="site-footer__heading"><?php esc_html_e( 'Contact', 'tavola' ); ?></h4>
                <address class="site-footer__contact">
                    <p>742 Evergreen Terrace<br>Portland, OR 97201</p>
                    <p><a href="tel:+15035551234">(503) 555-1234</a></p>
                    <p><a href="mailto:hello@tavola.com">hello@tavola.com</a></p>
                </address>
                <div class="site-footer__hours">
                    <p><strong><?php esc_html_e( 'Hours', 'tavola' ); ?></strong></p>
                    <p><?php esc_html_e( 'Tue–Thu: 5:00 PM – 10:00 PM', 'tavola' ); ?></p>
                    <p><?php esc_html_e( 'Fri–Sat: 5:00 PM – 11:00 PM', 'tavola' ); ?></p>
                    <p><?php esc_html_e( 'Sun: 4:00 PM – 9:00 PM', 'tavola' ); ?></p>
                    <p><?php esc_html_e( 'Mon: Closed', 'tavola' ); ?></p>
                </div>
            </div>

            <!-- Column 3: Quick Links -->
            <div class="site-footer__col">
                <h4 class="site-footer__heading"><?php esc_html_e( 'Quick Links', 'tavola' ); ?></h4>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'site-footer__links',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ) );
                ?>
            </div>

            <!-- Column 4: Newsletter -->
            <div class="site-footer__col">
                <h4 class="site-footer__heading"><?php esc_html_e( 'Stay in Touch', 'tavola' ); ?></h4>
                <p class="site-footer__text"><?php esc_html_e( 'Join our list for seasonal menus, events, and private dining offers.', 'tavola' ); ?></p>
                <form class="site-footer__newsletter" id="newsletter-form" method="post" action="#">
                    <div class="site-footer__newsletter-field">
                        <label for="newsletter-email" class="sr-only"><?php esc_html_e( 'Email address', 'tavola' ); ?></label>
                        <input type="email" id="newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Your email', 'tavola' ); ?>" required>
                        <button type="submit" class="btn btn--primary"><?php esc_html_e( 'Subscribe', 'tavola' ); ?></button>
                    </div>
                    <div class="form-status" id="newsletter-status"></div>
                </form>
            </div>

        </div><!-- .site-footer__grid -->

        <!-- Copyright -->
        <div class="site-footer__bottom">
            <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'tavola' ); ?></p>
            <?php if ( function_exists( 'the_privacy_policy_link' ) ) : ?>
                <p><?php the_privacy_policy_link(); ?></p>
            <?php endif; ?>
        </div>

    </div><!-- .container -->
</footer>

<?php wp_footer(); ?>
</body>
</html>
