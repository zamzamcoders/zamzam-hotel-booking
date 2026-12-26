<?php
/**
 * Native Checkout helpers.
 *
 * Reservation handoff between the booking form and the checkout page is
 * stored in wp_options keyed by a per-visitor token cookie.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\ProcessingEngine
 */

namespace Zamhb\Admin\InternalCheckout\ProcessingEngine;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Helpers
 *
 * Provides token-based cart/reservation storage for the native checkout flow.
 */
class Helpers {

    /**
     * Cookie name for the per-visitor reservation token.
     */
    const TOKEN_COOKIE = 'zamhb_native_checkout_token';

    /**
     * Request parameter name used to carry the reservation token.
     */
    const REQUEST_PARAM = 'zamhb_chk';

    /**
     * wp_options key prefix for per-token reservation payloads.
     */
    const STORAGE_KEY_PREFIX = '_zamhb_native_chk_';

    /**
     * Token length for wp_generate_password().
     */
    const TOKEN_LENGTH = 40;

    /**
     * Cart expiry in seconds (1 hour).
     */
    const CART_EXPIRY = HOUR_IN_SECONDS;

    /**
     * Maximum number of rows to sweep per cleanup run.
     */
    const CLEANUP_LIMIT = 500;

    /**
     * Token cookie name accessor.
     *
     * @return string
     */
    public static function token_cookie_name() {
        return self::TOKEN_COOKIE;
    }

    /**
     * Request parameter name accessor.
     *
     * @return string
     */
    public static function request_param() {
        return esc_attr( self::REQUEST_PARAM );
    }

    /**
     * Validate a reservation token format.
     *
     * @param  string $token
     * @return bool
     */
    public static function valid_token( $token ) {
        $token = esc_attr( $token );
        return is_string( $token ) && preg_match( '/^[a-f0-9]{32,64}$/', $token ) === 1;
    }

    /**
     * Resolve the visitor's reservation token from request or cookie.
     *
     * @return string Token string, or empty string when none found.
     */
    public static function token_from_request() {
        $param = self::request_param();

        // Bearer token looked up by format. This is not a privileged form action.
        // phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
        if ( ! empty( $_POST[ $param ] ) ) {
            $token = sanitize_text_field( wp_unslash( $_POST[ $param ] ) );
            if ( self::valid_token( $token ) ) {
                return $token;
            }
        }

        if ( ! empty( $_GET[ $param ] ) ) {
            $token = sanitize_text_field( wp_unslash( $_GET[ $param ] ) );
            if ( self::valid_token( $token ) ) {
                return $token;
            }
        }
        // phpcs:enable WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended

        // Cookie fallback.
        $cookie = self::token_cookie_name();
        if ( ! empty( $_COOKIE[ $cookie ] ) ) {
            $token = sanitize_text_field( wp_unslash( $_COOKIE[ $cookie ] ) );
            if ( self::valid_token( $token ) ) {
                return $token;
            }
        }

        return '';
    }

    /**
     * Get the current token, optionally creating one if missing.
     *
     * @param  bool $create_if_missing
     * @return string Token string, or empty string when none available.
     */
    public static function get_token( $create_if_missing = false ) {
        $existing = self::token_from_request();
        if ( $existing !== '' ) {
            return $existing;
        }

        if ( ! $create_if_missing ) {
            return '';
        }

        $token = wp_generate_password( self::TOKEN_LENGTH, false, false );
        $token = md5( $token . wp_salt( 'auth' ) );

        if ( ! headers_sent() ) {
            setcookie(
                self::token_cookie_name(),
                $token,
                [
                    'expires'  => time() + self::CART_EXPIRY,
                    'path'     => COOKIEPATH ? COOKIEPATH : '/',
                    'domain'   => COOKIE_DOMAIN,
                    'secure'   => is_ssl(),
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]
            );
        }
        $_COOKIE[ self::token_cookie_name() ] = $token;

        return $token;
    }

    /**
     * Build the wp_options key for a per-token reservation payload.
     *
     * @param  string $token
     * @return string
     */
    public static function storage_key( $token ) {
        return self::STORAGE_KEY_PREFIX . md5( $token );
    }

    /**
     * Coerce a raw stored payload into the canonical cart shape.
     *
     * @param  mixed $data Raw stored payload.
     * @return array|null Canonical cart shape, or null when empty/invalid.
     */
    public static function normalize_cart( $data ) {
        if ( ! is_array( $data ) ) {
            return null;
        }

        // Already a cart.
        if ( isset( $data['items'] ) && is_array( $data['items'] ) ) {
            return $data;
        }

        // Legacy single reservation → wrap as a one-item cart.
        if ( ! empty( $data['accomodation_id'] ) ) {
            $created = isset( $data['_created'] ) ? (int) $data['_created'] : time();
            unset( $data['_created'] );

            return [
                '_created' => $created,
                'items'    => [ 'itm_legacy' => $data ],
            ];
        }

        return null;
    }

    /**
     * Read the current visitor's cart (or null when empty/expired).
     *
     * @return array|null
     */
    public static function get_cart() {
        $token = self::get_token( false );
        if ( empty( $token ) ) {
            return null;
        }

        $key  = self::storage_key( $token );
        $data = get_option( $key, null );

        $cart = self::normalize_cart( $data );
        if ( null === $cart ) {
            return null;
        }

        // Manual expiry: options don't auto-expire.
        $created = isset( $cart['_created'] ) ? (int) $cart['_created'] : 0;
        if ( $created > 0 && ( time() - $created ) > self::CART_EXPIRY ) {
            delete_option( $key );
            return null;
        }

        if ( empty( $cart['items'] ) || ! is_array( $cart['items'] ) ) {
            return null;
        }

        return $cart;
    }

    /**
     * Return the cart items keyed by item key.
     *
     * @return array
     */
    public static function get_items() {
        $cart = self::get_cart();
        return ( $cart && ! empty( $cart['items'] ) ) ? $cart['items'] : [];
    }

    /**
     * Persist a cart array.
     *
     * @param  array $cart Cart array.
     * @return string|false Token on success, false on failure.
     */
    public static function save_cart( array $cart ) {
        $token = self::get_token( true );
        if ( empty( $token ) ) {
            return false;
        }

        if ( empty( $cart['_created'] ) ) {
            $cart['_created'] = time();
        }

        // autoload=no so we don't bloat wp_options bootstrap.
        $key     = self::storage_key( $token );
        $updated = update_option( $key, $cart, false );
        if ( ! $updated && get_option( $key, null ) !== $cart ) {
            return false;
        }

        return $token;
    }

    /**
     * Append an accommodation to the cart.
     *
     * @param  array $item Item payload.
     * @return array|false [ 'token' => string, 'item_key' => string ], or false on failure.
     */
    public static function add_item( array $item ) {
        $cart = self::get_cart();
        if ( ! is_array( $cart ) ) {
            $cart = [ '_created' => time(), 'items' => [] ];
        }

        $item_key = uniqid( 'itm_', true );
        // Keep keys filesystem/JSON-safe (uniqid with more_entropy adds a dot).
        $item_key = str_replace( '.', '', $item_key );

        $cart['items'][ $item_key ] = $item;

        $token = self::save_cart( $cart );
        if ( ! $token ) {
            return false;
        }

        return [ 'token' => $token, 'item_key' => $item_key ];
    }

    /**
     * Replace a single item's payload.
     *
     * @param  string $item_key
     * @param  array  $item
     * @return bool True when the item existed.
     */
    public static function update_item( $item_key, array $item ) {
        $cart = self::get_cart();
        if ( ! is_array( $cart ) || ! isset( $cart['items'][ $item_key ] ) ) {
            return false;
        }

        $cart['items'][ $item_key ] = $item;
        self::save_cart( $cart );
        return true;
    }

    /**
     * Drop one item from the cart.
     *
     * @param  string $item_key
     * @return mixed Removed item payload, or null when absent.
     */
    public static function remove_item( $item_key ) {
        $cart = self::get_cart();
        if ( ! is_array( $cart ) || ! isset( $cart['items'][ $item_key ] ) ) {
            return null;
        }

        $removed = $cart['items'][ $item_key ];
        unset( $cart['items'][ $item_key ] );

        if ( empty( $cart['items'] ) ) {
            self::clear_reservation();
        } else {
            self::save_cart( $cart );
        }

        return $removed;
    }

    /**
     * Backward-compatible single-reservation setter.
     * New code should use add_item().
     *
     * @param  array $reservation
     * @return string|false
     */
    public static function set_reservation( array $reservation ) {
        unset( $reservation['_created'] );
        return self::save_cart( [
            '_created' => time(),
            'items'    => [ uniqid( 'itm_', false ) => $reservation ],
        ] );
    }

    /**
     * Backward-compatible single-reservation getter.
     * Returns the first cart item as a flat array.
     * New code should use get_items().
     *
     * @return array|null
     */
    public static function get_reservation() {
        $items = self::get_items();
        if ( empty( $items ) ) {
            return null;
        }
        return reset( $items );
    }

    /**
     * Clear the current visitor's reservation/cart.
     */
    public static function clear_reservation() {
        $token = self::get_token( false );
        if ( empty( $token ) ) {
            return;
        }
        delete_option( self::storage_key( $token ) );
    }

    /**
     * Bind a server-created payment order to the current cart.
     *
     * @param  array $payment Payment details.
     * @return bool
     */
    public static function set_pending_payment( array $payment ) {
        $cart = self::get_cart();
        if ( ! is_array( $cart ) ) {
            return false;
        }

        if ( empty( $payment ) ) {
            unset( $cart['_payment'] );
        } else {
            $cart['_payment'] = [
                'gateway'  => (string) ( $payment['gateway'] ?? '' ),
                'order_id' => (string) ( $payment['order_id'] ?? '' ),
                'amount'   => number_format( (float) ( $payment['amount'] ?? 0 ), 2, '.', '' ),
                'currency' => strtoupper( (string) ( $payment['currency'] ?? '' ) ),
            ];
        }

        return (bool) self::save_cart( $cart );
    }

    /**
     * Get the payment order bound to the current cart.
     *
     * @return array|null
     */
    public static function get_pending_payment() {
        $cart = self::get_cart();
        if ( ! is_array( $cart ) || empty( $cart['_payment'] ) || ! is_array( $cart['_payment'] ) ) {
            return null;
        }
        return $cart['_payment'];
    }

    /**
     * Sweep abandoned reservations from wp_options.
     * Triggered by hourly WP-Cron event.
     *
     * @return int Number of rows deleted.
     */
    public static function cleanup_stale_reservations() {
        global $wpdb;

        $like = $wpdb->esc_like( self::STORAGE_KEY_PREFIX ) . '%';
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Cron sweep of this plugin's own option rows; results must be current.
        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT option_id, option_name, option_value
                 FROM {$wpdb->options}
                 WHERE option_name LIKE %s
                 LIMIT %d",
                $like,
                self::CLEANUP_LIMIT
            )
        );

        if ( empty( $rows ) ) {
            return 0;
        }

        $deleted = 0;
        $cutoff  = time() - self::CART_EXPIRY;

        foreach ( $rows as $row ) {
            $data    = maybe_unserialize( $row->option_value );
            $created = is_array( $data ) && isset( $data['_created'] ) ? (int) $data['_created'] : 0;

            if ( $created === 0 || $created < $cutoff ) {
                delete_option( $row->option_name );
                $deleted++;
            }
        }

        return $deleted;
    }

    /**
     * Find the native-checkout page ID.
     *
     * @return int Page ID, or 0 when none found.
     */
    public static function page_id() {
        $page_id = (int) get_option( 'zamhb_native_checkout_page_id', 0 );

        if ( $page_id && get_post_status( $page_id ) === 'publish' ) {
            $content = (string) get_post_field( 'post_content', $page_id );
            if ( has_shortcode( $content, 'zamhb_native_checkout' ) || false !== strpos( $content, '[zamhb_native_checkout' ) ) {
                return $page_id;
            }
        }

        $candidates = get_posts( [
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'posts_per_page' => 100,
            'orderby'        => 'ID',
            'order'          => 'ASC',
            'no_found_rows'  => true,
        ] );

        foreach ( $candidates as $candidate ) {
            $content = (string) $candidate->post_content;
            if ( has_shortcode( $content, 'zamhb_native_checkout' ) || false !== strpos( $content, '[zamhb_native_checkout' ) ) {
                update_option( 'zamhb_native_checkout_page_id', (int) $candidate->ID );
                return (int) $candidate->ID;
            }
        }

        return 0;
    }

    /**
     * Find the native-checkout page or create it if missing.
     *
     * @return int Page ID, or 0 on failure.
     */
    public static function ensure_page() {
        $page_id = self::page_id();
        if ( $page_id ) {
            return $page_id;
        }

        $page_id = wp_insert_post( [
            'post_title'   => __( 'Zamzam Hotel Booking Checkout', 'zamzam-hotel-booking' ),
            'post_name'    => 'zamhb-checkout',
            'post_content' => '[zamhb_native_checkout]',
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ] );

        if ( ! is_wp_error( $page_id ) && $page_id ) {
            update_option( 'zamhb_native_checkout_page_id', (int) $page_id );
            return (int) $page_id;
        }

        return 0;
    }

    /**
     * Language slug a post belongs to.
     *
     * @param  int $post_id
     * @return string
     */
    public static function post_language( $post_id ) {
        $post_id = (int) $post_id;

        if ( ! $post_id ) {
            return '';
        }

        if ( function_exists( 'pll_get_post_language' ) ) {
            $lang = pll_get_post_language( $post_id, 'slug' );
            if ( ! empty( $lang ) ) {
                return (string) $lang;
            }
        }

        if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
            // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML public API.
            $details = apply_filters( 'wpml_post_language_details', null, $post_id );
            if ( is_array( $details ) && ! empty( $details['language_code'] ) ) {
                return (string) $details['language_code'];
            }
        }

        return '';
    }

    /**
     * Language the visitor is actually browsing in, read off the referer.
     *
     * @return string Language slug, '' when undeterminable.
     */
    public static function request_language() {
        $slugs = [];

        if ( function_exists( 'pll_languages_list' ) ) {
            $slugs = (array) pll_languages_list( [ 'fields' => 'slug' ] );
        } elseif ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
            // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML public API.
            $languages = apply_filters( 'wpml_active_languages', null );
            if ( is_array( $languages ) ) {
                $slugs = array_keys( $languages );
            }
        }

        if ( empty( $slugs ) ) {
            return '';
        }

        $referer = wp_get_referer();
        if ( empty( $referer ) ) {
            return '';
        }

        $parts = wp_parse_url( $referer );
        if ( ! is_array( $parts ) ) {
            return '';
        }

        // Query-var mode: ?lang=bn
        if ( ! empty( $parts['query'] ) ) {
            $query = [];
            wp_parse_str( $parts['query'], $query );

            if ( ! empty( $query['lang'] ) && in_array( $query['lang'], $slugs, true ) ) {
                return (string) $query['lang'];
            }
        }

        $path      = isset( $parts['path'] ) ? (string) $parts['path'] : '';
        $home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );

        if ( '' !== $home_path && '/' !== $home_path && 0 === strpos( $path, $home_path ) ) {
            $path = substr( $path, strlen( $home_path ) );
        }

        $segment = strtok( ltrim( $path, '/' ), '/' );

        if ( ! empty( $segment ) && in_array( $segment, $slugs, true ) ) {
            return (string) $segment;
        }

        return '';
    }

    /**
     * Resolve a page's version in a given language.
     *
     * @param  int    $page_id
     * @param  string $shortcode Optional shortcode to verify.
     * @param  string $lang      Optional language slug.
     * @return int
     */
    public static function translated_page_id( $page_id, $shortcode = '', $lang = '' ) {
        $page_id = (int) $page_id;
        if ( ! $page_id ) {
            return 0;
        }

        $lang = (string) $lang;

        if ( function_exists( 'pll_get_post' ) ) {
            $translated = ( '' !== $lang ) ? pll_get_post( $page_id, $lang ) : pll_get_post( $page_id );
        } elseif ( function_exists( 'icl_object_id' ) ) {
            $translated = ( '' !== $lang )
                ? icl_object_id( $page_id, 'page', true, $lang )
                : icl_object_id( $page_id, 'page', true );
        } else {
            return $page_id;
        }

        $translated = (int) $translated;

        if ( ! $translated || $translated === $page_id ) {
            return $page_id;
        }

        if ( $shortcode !== '' && ! has_shortcode( (string) get_post_field( 'post_content', $translated ), $shortcode ) ) {
            return $page_id;
        }

        return $translated;
    }

    /**
     * Get published translations of a page, excluding the page itself.
     *
     * @param  int $page_id
     * @return int[]
     */
    public static function page_translation_ids( $page_id ) {
        $page_id = (int) $page_id;
        $ids     = [];

        if ( ! $page_id ) {
            return $ids;
        }

        if ( function_exists( 'pll_get_post_translations' ) ) {
            $ids = array_map( 'intval', (array) pll_get_post_translations( $page_id ) );
        } elseif ( function_exists( 'icl_object_id' ) ) {
            // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML public API.
            $languages = apply_filters( 'wpml_active_languages', null, [ 'skip_missing' => 1 ] );
            if ( is_array( $languages ) ) {
                foreach ( array_keys( $languages ) as $code ) {
                    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML public API.
                    $ids[] = (int) apply_filters( 'wpml_object_id', $page_id, 'page', false, $code );
                }
            }
        }

        $ids = array_filter(
            $ids,
            function ( $id ) use ( $page_id ) {
                return $id && $id !== $page_id && get_post_status( $id ) === 'publish';
            }
        );

        return array_values( array_unique( $ids ) );
    }

    /**
     * Build the native-checkout URL, resolving translations when active.
     *
     * @param  string $lang Optional language slug.
     * @return string
     */
    public static function url( $lang = '' ) {
        $page_id = self::ensure_page();

        if ( $page_id ) {
            if ( '' === $lang ) {
                $lang = self::request_language();
            }

            $url = get_permalink( self::translated_page_id( $page_id, 'zamhb_native_checkout', $lang ) );
        } else {
            $url = home_url( '/' );
        }

        return apply_filters( 'zamhb_native_checkout_url', $url, $page_id, $lang );
    }

    /**
     * Check whether native checkout is enabled in plugin settings.
     *
     * @return bool
     */
    public static function is_enabled() {
        $settings = get_option( 'zamhb_settings', [] );
        return ( isset( $settings['booking-type'] ) && $settings['booking-type'] === 'native_checkout' );
    }

    /**
     * Read a native-checkout payment-gateway setting.
     *
     * @param  string $key    Setting id.
     * @param  mixed  $default Returned when absent.
     * @return mixed
     */
    public static function get_setting( $key, $default = '' ) {
        $settings = get_option( 'zamhb_settings', [] );

        if ( isset( $settings['payment-gateways'] ) && is_array( $settings['payment-gateways'] )
            && array_key_exists( $key, $settings['payment-gateways'] ) ) {
            return $settings['payment-gateways'][ $key ];
        }

        if ( array_key_exists( $key, (array) $settings ) ) {
            return $settings[ $key ];
        }

        return $default;
    }
}
