<?php
/**
 * CRM Webhook Integration.
 *
 * Sends reservation and contact form data to a configurable external endpoint
 * (e.g., Go High Level, HubSpot, Zapier) via wp_remote_post. Includes retry
 * logic with exponential back-off and admin notification on permanent failure.
 *
 * Configuration:
 *   - Set the webhook URL in Settings > Tavola CRM, or define the
 *     TAVOLA_CRM_WEBHOOK_URL constant in wp-config.php.
 *
 * @package Tavola
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Tavola_CRM_Integration {

    /** @var string Option key that stores the webhook URL. */
    const OPTION_WEBHOOK_URL = 'tavola_crm_webhook_url';

    /** @var string Option key for the API key header. */
    const OPTION_API_KEY = 'tavola_crm_api_key';

    /** @var int Maximum number of delivery attempts per payload. */
    const MAX_RETRIES = 3;

    /** @var int Base delay in seconds for exponential back-off. */
    const RETRY_BASE_DELAY = 5;

    /**
     * Boot the integration: register hooks only once.
     */
    public static function init() {
        /* Admin settings page */
        add_action( 'admin_menu', array( __CLASS__, 'register_settings_page' ) );
        add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );

        /* Async delivery via Action Scheduler (preferred) or wp-cron fallback */
        add_action( 'tavola_crm_deliver_webhook', array( __CLASS__, 'deliver_webhook' ), 10, 3 );
    }

    /* ======================================================================
       Settings Page
       ====================================================================== */

    /**
     * Add a sub-page under Settings.
     */
    public static function register_settings_page() {
        add_options_page(
            __( 'Tavola CRM', 'tavola' ),
            __( 'Tavola CRM', 'tavola' ),
            'manage_options',
            'tavola-crm',
            array( __CLASS__, 'render_settings_page' )
        );
    }

    /**
     * Register settings fields.
     */
    public static function register_settings() {
        register_setting( 'tavola_crm_group', self::OPTION_WEBHOOK_URL, array(
            'type'              => 'string',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        register_setting( 'tavola_crm_group', self::OPTION_API_KEY, array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
    }

    /**
     * Render the settings page markup.
     */
    public static function render_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Tavola CRM Integration', 'tavola' ); ?></h1>
            <p><?php esc_html_e( 'Enter the webhook endpoint where reservation and contact data will be sent. Compatible with Go High Level, HubSpot, Zapier, and any service that accepts JSON POST requests.', 'tavola' ); ?></p>
            <form method="post" action="options.php">
                <?php settings_fields( 'tavola_crm_group' ); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="<?php echo esc_attr( self::OPTION_WEBHOOK_URL ); ?>"><?php esc_html_e( 'Webhook URL', 'tavola' ); ?></label></th>
                        <td>
                            <input type="url" id="<?php echo esc_attr( self::OPTION_WEBHOOK_URL ); ?>" name="<?php echo esc_attr( self::OPTION_WEBHOOK_URL ); ?>" value="<?php echo esc_url( self::get_webhook_url() ); ?>" class="regular-text" placeholder="https://services.leadconnectorhq.com/hooks/..." />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="<?php echo esc_attr( self::OPTION_API_KEY ); ?>"><?php esc_html_e( 'API Key (optional)', 'tavola' ); ?></label></th>
                        <td>
                            <input type="text" id="<?php echo esc_attr( self::OPTION_API_KEY ); ?>" name="<?php echo esc_attr( self::OPTION_API_KEY ); ?>" value="<?php echo esc_attr( get_option( self::OPTION_API_KEY, '' ) ); ?>" class="regular-text" />
                            <p class="description"><?php esc_html_e( 'Sent as an Authorization: Bearer header if provided.', 'tavola' ); ?></p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    /* ======================================================================
       Public API — schedule a webhook delivery
       ====================================================================== */

    /**
     * Queue a payload for async delivery.
     *
     * @param string $event   Event label, e.g. "reservation" or "contact_form".
     * @param array  $payload Associative array of data to send.
     * @return bool Whether the event was scheduled.
     */
    public static function send( $event, array $payload ) {
        $url = self::get_webhook_url();

        if ( empty( $url ) ) {
            error_log( '[Tavola CRM] Webhook URL not configured — payload dropped.' );
            return false;
        }

        $payload['event']     = $event;
        $payload['source']    = home_url();
        $payload['timestamp'] = current_time( 'c' );

        /*
         * Prefer Action Scheduler if available (ships with WooCommerce).
         * Fall back to wp_schedule_single_event for standard installs.
         */
        if ( function_exists( 'as_schedule_single_action' ) ) {
            as_schedule_single_action( time(), 'tavola_crm_deliver_webhook', array( $url, $payload, 0 ) );
        } else {
            wp_schedule_single_event( time(), 'tavola_crm_deliver_webhook', array( $url, $payload, 0 ) );
        }

        return true;
    }

    /* ======================================================================
       Delivery Engine
       ====================================================================== */

    /**
     * Perform the HTTP POST with retry logic.
     *
     * @param string $url     Endpoint URL.
     * @param array  $payload Data to POST as JSON.
     * @param int    $attempt Current attempt number (0-indexed).
     */
    public static function deliver_webhook( $url, $payload, $attempt = 0 ) {
        $headers = array(
            'Content-Type' => 'application/json',
            'X-Source'     => 'tavola-theme',
        );

        /* Attach API key header if configured */
        $api_key = get_option( self::OPTION_API_KEY, '' );
        if ( ! empty( $api_key ) ) {
            $headers['Authorization'] = 'Bearer ' . $api_key;
        }

        $response = wp_remote_post( $url, array(
            'headers'   => $headers,
            'body'      => wp_json_encode( $payload ),
            'timeout'   => 15,
            'sslverify' => true,
        ) );

        /* Handle failures */
        if ( is_wp_error( $response ) ) {
            self::handle_failure( $url, $payload, $attempt, $response->get_error_message() );
            return;
        }

        $code = wp_remote_retrieve_response_code( $response );

        /* 2xx = success */
        if ( $code >= 200 && $code < 300 ) {
            do_action( 'tavola_crm_webhook_success', $payload, $code );
            return;
        }

        /* 4xx = client error, do not retry (except 429 rate-limit) */
        if ( $code >= 400 && $code < 500 && 429 !== $code ) {
            error_log( sprintf(
                '[Tavola CRM] Permanent failure (%d) for event "%s" — not retrying.',
                $code,
                $payload['event'] ?? 'unknown'
            ) );
            self::notify_admin_failure( $payload, $code );
            return;
        }

        /* 5xx or 429 = transient, schedule retry */
        self::handle_failure( $url, $payload, $attempt, "HTTP $code" );
    }

    /**
     * Handle transient delivery failure with exponential back-off.
     *
     * @param string $url       Endpoint URL.
     * @param array  $payload   Data payload.
     * @param int    $attempt   Current attempt number (0-indexed).
     * @param string $reason    Human-readable failure reason.
     */
    private static function handle_failure( $url, $payload, $attempt, $reason ) {
        $next_attempt = $attempt + 1;

        if ( $next_attempt >= self::MAX_RETRIES ) {
            error_log( sprintf(
                '[Tavola CRM] Exhausted %d retries for event "%s": %s',
                self::MAX_RETRIES,
                $payload['event'] ?? 'unknown',
                $reason
            ) );
            self::notify_admin_failure( $payload, $reason );
            return;
        }

        /* Exponential back-off: 5s, 25s, 125s ... */
        $delay = pow( self::RETRY_BASE_DELAY, $next_attempt );

        error_log( sprintf(
            '[Tavola CRM] Attempt %d failed (%s). Retrying in %ds.',
            $next_attempt,
            $reason,
            $delay
        ) );

        if ( function_exists( 'as_schedule_single_action' ) ) {
            as_schedule_single_action( time() + $delay, 'tavola_crm_deliver_webhook', array( $url, $payload, $next_attempt ) );
        } else {
            wp_schedule_single_event( time() + $delay, 'tavola_crm_deliver_webhook', array( $url, $payload, $next_attempt ) );
        }
    }

    /**
     * Send an admin email when a webhook permanently fails.
     *
     * @param array        $payload Original payload.
     * @param string|int   $reason  HTTP status code or error string.
     */
    private static function notify_admin_failure( $payload, $reason ) {
        $admin_email = get_option( 'admin_email' );
        $subject     = sprintf( '[%s] CRM Webhook Delivery Failed', get_bloginfo( 'name' ) );
        $message     = sprintf(
            "A webhook delivery to the configured CRM endpoint has permanently failed.\n\nEvent: %s\nReason: %s\nTimestamp: %s\n\nPayload:\n%s",
            $payload['event'] ?? 'unknown',
            $reason,
            current_time( 'c' ),
            print_r( $payload, true )
        );

        wp_mail( $admin_email, $subject, $message );
    }

    /* ======================================================================
       Helpers
       ====================================================================== */

    /**
     * Get the active webhook URL, preferring the constant over the DB option.
     *
     * @return string
     */
    public static function get_webhook_url() {
        if ( defined( 'TAVOLA_CRM_WEBHOOK_URL' ) && TAVOLA_CRM_WEBHOOK_URL ) {
            return TAVOLA_CRM_WEBHOOK_URL;
        }
        return get_option( self::OPTION_WEBHOOK_URL, '' );
    }
}

/* Boot the integration */
Tavola_CRM_Integration::init();
