<?php
/**
 * Template Name: Reservations Page
 *
 * Reservation booking form. Submissions are handled via AJAX
 * (see functions.php — tavola_handle_reservation) and forwarded to
 * the configured CRM webhook endpoint (e.g., Go High Level).
 *
 * Converted from the original static HTML contact/booking form — field
 * names and layout classes are preserved from the source markup.
 *
 * @package Tavola
 */

get_header(); ?>

<main class="site-main">

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="section__heading">
                <span><?php esc_html_e( 'Join Us', 'tavola' ); ?></span>
                <h1><?php esc_html_e( 'Reserve Your Table', 'tavola' ); ?></h1>
                <p class="text-muted"><?php esc_html_e( 'For parties larger than 8, please call us directly at (503) 555-1234.', 'tavola' ); ?></p>
            </div>
        </div>
    </section>

    <!-- Reservation Form -->
    <section class="section">
        <div class="container">
            <div class="reservation-layout">

                <!-- Form Column -->
                <div class="reservation-form-wrap">
                    <form class="reservation-form" id="reservation-form" novalidate>
                        <?php wp_nonce_field( 'tavola_reservation', 'tavola_reservation_nonce' ); ?>

                        <div class="grid grid--2">
                            <div class="form-group">
                                <label for="guest_name"><?php esc_html_e( 'Full Name', 'tavola' ); ?></label>
                                <input type="text" id="guest_name" name="guest_name" required autocomplete="name" placeholder="<?php esc_attr_e( 'Jane Doe', 'tavola' ); ?>">
                            </div>

                            <div class="form-group">
                                <label for="guest_email"><?php esc_html_e( 'Email', 'tavola' ); ?></label>
                                <input type="email" id="guest_email" name="guest_email" required autocomplete="email" placeholder="<?php esc_attr_e( 'jane@email.com', 'tavola' ); ?>">
                            </div>
                        </div>

                        <div class="grid grid--2">
                            <div class="form-group">
                                <label for="guest_phone"><?php esc_html_e( 'Phone', 'tavola' ); ?></label>
                                <input type="tel" id="guest_phone" name="guest_phone" autocomplete="tel" placeholder="<?php esc_attr_e( '(503) 555-0000', 'tavola' ); ?>">
                            </div>

                            <div class="form-group">
                                <label for="party_size"><?php esc_html_e( 'Party Size', 'tavola' ); ?></label>
                                <select id="party_size" name="party_size" required>
                                    <option value=""><?php esc_html_e( 'Select', 'tavola' ); ?></option>
                                    <?php for ( $i = 1; $i <= 8; $i++ ) : ?>
                                        <option value="<?php echo esc_attr( $i ); ?>">
                                            <?php echo esc_html( $i ); ?> <?php echo esc_html( _n( 'Guest', 'Guests', $i, 'tavola' ) ); ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid--2">
                            <div class="form-group">
                                <label for="reservation_date"><?php esc_html_e( 'Date', 'tavola' ); ?></label>
                                <input type="date" id="reservation_date" name="reservation_date" required min="<?php echo esc_attr( date( 'Y-m-d' ) ); ?>">
                            </div>

                            <div class="form-group">
                                <label for="reservation_time"><?php esc_html_e( 'Preferred Time', 'tavola' ); ?></label>
                                <select id="reservation_time" name="reservation_time" required>
                                    <option value=""><?php esc_html_e( 'Select', 'tavola' ); ?></option>
                                    <option value="17:00">5:00 PM</option>
                                    <option value="17:30">5:30 PM</option>
                                    <option value="18:00">6:00 PM</option>
                                    <option value="18:30">6:30 PM</option>
                                    <option value="19:00">7:00 PM</option>
                                    <option value="19:30">7:30 PM</option>
                                    <option value="20:00">8:00 PM</option>
                                    <option value="20:30">8:30 PM</option>
                                    <option value="21:00">9:00 PM</option>
                                    <option value="21:30">9:30 PM</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="reservation_notes"><?php esc_html_e( 'Special Requests', 'tavola' ); ?></label>
                            <textarea id="reservation_notes" name="reservation_notes" placeholder="<?php esc_attr_e( 'Dietary restrictions, celebrations, seating preferences...', 'tavola' ); ?>"></textarea>
                        </div>

                        <button type="submit" class="btn btn--primary btn--large" id="reservation-submit">
                            <?php esc_html_e( 'Request Reservation', 'tavola' ); ?>
                        </button>

                        <div class="form-status" id="reservation-status"></div>
                    </form>
                </div>

                <!-- Info Column -->
                <aside class="reservation-info">
                    <div class="reservation-info__card">
                        <h3><?php esc_html_e( 'Dining Hours', 'tavola' ); ?></h3>
                        <dl class="reservation-info__hours">
                            <dt><?php esc_html_e( 'Tuesday – Thursday', 'tavola' ); ?></dt>
                            <dd>5:00 PM – 10:00 PM</dd>
                            <dt><?php esc_html_e( 'Friday – Saturday', 'tavola' ); ?></dt>
                            <dd>5:00 PM – 11:00 PM</dd>
                            <dt><?php esc_html_e( 'Sunday', 'tavola' ); ?></dt>
                            <dd>4:00 PM – 9:00 PM</dd>
                            <dt><?php esc_html_e( 'Monday', 'tavola' ); ?></dt>
                            <dd><?php esc_html_e( 'Closed', 'tavola' ); ?></dd>
                        </dl>
                    </div>

                    <div class="reservation-info__card">
                        <h3><?php esc_html_e( 'Policies', 'tavola' ); ?></h3>
                        <ul class="reservation-info__list">
                            <li><?php esc_html_e( 'Reservations are held for 15 minutes past the booking time.', 'tavola' ); ?></li>
                            <li><?php esc_html_e( 'A credit card is required for parties of 6 or more.', 'tavola' ); ?></li>
                            <li><?php esc_html_e( 'Cancellations should be made at least 24 hours in advance.', 'tavola' ); ?></li>
                            <li><?php esc_html_e( 'We are happy to accommodate dietary restrictions — please note them in the form.', 'tavola' ); ?></li>
                        </ul>
                    </div>

                    <div class="reservation-info__card">
                        <h3><?php esc_html_e( 'Private Events', 'tavola' ); ?></h3>
                        <p><?php esc_html_e( 'Our private dining room seats up to 20 guests. Contact us for custom menus and pricing.', 'tavola' ); ?></p>
                        <a href="mailto:events@tavola.com" class="btn btn--outline mt-1"><?php esc_html_e( 'Inquire', 'tavola' ); ?></a>
                    </div>
                </aside>

            </div><!-- .reservation-layout -->
        </div>
    </section>

</main>

<?php get_footer(); ?>
