<?php
/**
 * Helper class for Zamzam Hotel Booking.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\Classes
 */

namespace Zamhb\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class ZAMHB_Helper
 */
class ZAMHB_Helper {

    /**
     * Return $value only when it is one of $allowed, otherwise $default.
     *
     * @param mixed    $value   Requested style.
     * @param string[] $allowed Known style values.
     * @param string   $default Fallback style.
     * @return string
     */
    public static function zamhb_allowed_style( $value, array $allowed, $default ) {
        $value = is_scalar( $value ) ? (string) $value : '';
        return in_array( $value, $allowed, true ) ? $value : $default;
    }

    /**
     * Generate nonce field.
     *
     * @param string $action
     * @param string $field
     * @param bool   $echo
     * @return string|null
     */
    public static function zamhb_nonce_field( $action = 'zamhb_action', $field = 'zamhb_nonce', $echo = true ) {
        $nonce_action = sanitize_key( $action ) . '_' . md5( home_url() );
        $nonce_field  = wp_nonce_field( $nonce_action, sanitize_key( $field ), true, false );

        $allowed_tags = array(
            'input' => array(
                'type'  => true,
                'id'    => true,
                'name'  => true,
                'value' => true,
            ),
        );

        $safe_nonce_field = wp_kses( $nonce_field, $allowed_tags );

        if ( $echo ) {
            echo wp_kses( $safe_nonce_field, $allowed_tags );
            return null;
        }

        return $safe_nonce_field;
    }

    /**
     * Get periodicity label HTML for accommodation pricing.
     *
     * @param int    $accomodation_id      Accommodation post ID.
     * @param string $periodicity_string   Periodicity string.
     * @return string HTML label.
     */
    public static function zamhb_price_periodicity_label_html( $accomodation_id = null, $periodicity_string = '' ) {
        if ( empty( $periodicity_string ) ) {
            return '';
        }
        $label = sanitize_text_field( $periodicity_string );
        return '<span class="zamhb-periodicity-label">' . esc_html( $label ) . '</span>';
    }

    /**
     * Convert a WordPress date format into a moment.js format string.
     *
     * The format is walked token by token: a backslash escapes the next
     * character so literal text is copied verbatim. That matters because
     * locales ship escaped words (Spanish "j \d\e F \d\e Y") and a plain
     * strtr() would rewrite the letters inside those escapes into date
     * tokens, producing wrong output.
     *
     * @param string $date_format WordPress date_format setting.
     * @return string Moment.js format string.
     */
    public static function zamhb_date_format_to_moment( $date_format ) {
        if ( ! is_string( $date_format ) || '' === $date_format ) {
            return 'YYYY-MM-DD';
        }

        // WordPress -> moment token map (only tokens we actually emit).
        $map = array(
            'Y' => 'YYYY',
            'y' => 'YY',
            'm' => 'MM',
            'n' => 'M',
            'F' => 'MMMM',
            'M' => 'MMM',
            'd' => 'DD',
            'j' => 'D',
            'D' => 'ddd',
            'l' => 'dddd',
            'N' => 'ddd',
            'S' => 'do',
            'a' => 'a',
            'A' => 'A',
            'H' => 'HH',
            'G' => 'H',
            'h' => 'hh',
            'i' => 'mm',
            's' => 'ss',
        );

        $output = '';
        $length = strlen( $date_format );

        for ( $i = 0; $i < $length; $i++ ) {
            $char = $date_format[ $i ];

            // Escaped literal: copy the escaped character verbatim.
            if ( '\\' === $char ) {
                $i++;
                if ( $i < $length ) {
                    $output .= $date_format[ $i ];
                }
                continue;
            }

           
            if ( isset( $map[ $char ] ) ) {
                $output .= $map[ $char ];
                continue;
            }

           
            $output .= $char;
        }

        return $output;
    }

    /**
     * Localize the current accommodation for the public booking runtime.
     *
     * Safe to call with null (no singular context) or an unknown ID: it is a
     * no-op in both cases. The localized key is consumed by the booking
     * runtime on the current page; repeated calls during one render are
     * memoized.
     *
     * @param int|null $accomodation_id Accommodation post ID, or null.
     * @return void
     */
    public static function zamhb_set_accomodation_localize( $accomodation_id = null ) {
        $accomodation_id = $accomodation_id ? (int) $accomodation_id : 0;

        if ( ! $accomodation_id ) {
            return;
        }

        static $localized = array();
        if ( isset( $localized[ $accomodation_id ] ) ) {
            return;
        }
        $localized[ $accomodation_id ] = true;

        $post = get_post( $accomodation_id );
        if ( ! $post || 'zamhb_accomodation' !== $post->post_type ) {
            return;
        }

        if ( ! wp_script_is( 'zamhb-booking-script', 'registered' ) ) {
            return;
        }

        wp_localize_script(
            'zamhb-booking-script',
            'zamhb_accomodation_id',
            array( 'id' => $accomodation_id )
        );
    }

    /**
     * Return today's date in Y-m-d format.
     *
     * @return string
     */
    public static function zamhb_today() {
        return gmdate( 'Y-m-d' );
    }

    /**
     * Format a date string using WordPress's configured date format (or a custom format).
     *
     * @param string $date   Date string.
     * @param string $format Optional PHP date format. Defaults to site date_format option.
     * @return string
     */
    public static function zamhb_format_date( $date, $format = '' ) {
        if ( empty( $date ) ) {
            return '';
        }

        $timestamp = is_numeric( $date ) ? (int) $date : strtotime( (string) $date );
        if ( false === $timestamp ) {
            return (string) $date;
        }

        $date_format = ! empty( $format ) ? $format : get_option( 'date_format', 'Y-m-d' );
        return function_exists( 'wp_date' ) ? wp_date( $date_format, $timestamp ) : gmdate( $date_format, $timestamp );
    }

    /**
     * Return a moment.js-compatible format hint matching the site's date format.
     *
     * @return string
     */
    public static function zamhb_date_format_hint() {
        return self::zamhb_date_format_to_moment( get_option( 'date_format', 'Y-m-d' ) );
    }

    /**
     * Format a time string using WordPress's configured time format.
     *
     * @param string $time   Time string (e.g. "14:00").
     * @param string $format Optional PHP time format.
     * @return string
     */
    public static function zamhb_format_time( $time, $format = '' ) {
        if ( empty( $time ) ) {
            return '';
        }

        $timestamp = is_numeric( $time ) ? (int) $time : strtotime( (string) $time );
        if ( false === $timestamp ) {
            return (string) $time;
        }

        $time_format = ! empty( $format ) ? $format : get_option( 'time_format', 'g:i a' );
        return function_exists( 'wp_date' ) ? wp_date( $time_format, $timestamp ) : gmdate( $time_format, $timestamp );
    }

    /**
     * Return default check-in / check-out dates (delegates to CoreEngine).
     *
     * @return array{start_date:string,end_date:string}
     */
    public static function get_zamhb_default_start_end_date() {
        $core = new CoreEngine();
        return $core->get_zamhb_default_start_end_date();
    }

    /**
     * Return available hourly time slots for an accommodation on a date.
     *
     * @param int    $accomodation_id Accommodation post ID.
     * @param string $date            Date in Y-m-d format.
     * @return array
     */
    public static function get_available_times_by_date( $accomodation_id, $date = '' ) {
        return (array) apply_filters( 'zamhb_available_times_by_date', array(), $accomodation_id, $date );
    }

    /**
     * Whether an extra service is marked mandatory.
     *
     * @param int        $service_id Service post ID.
     * @param array|null $metaboxes  Optional cached service meta array.
     * @return bool
     */
    public static function zamhb_is_service_mandatory( $service_id, $metaboxes = null ) {
        if ( ! is_array( $metaboxes ) ) {
            $metaboxes = get_post_meta( $service_id, 'zamhb_service_metaboxes', true );
        }
        return ! empty( $metaboxes['is_mandatory'] );
    }

    /**
     * Return the max selectable quantity for an extra service.
     *
     * @param int        $service_id Service post ID.
     * @param array|null $metaboxes  Optional cached service meta array.
     * @return int
     */
    public static function zamhb_get_service_max_quantity( $service_id, $metaboxes = null ) {
        if ( ! is_array( $metaboxes ) ) {
            $metaboxes = get_post_meta( $service_id, 'zamhb_service_metaboxes', true );
        }
        return isset( $metaboxes['service_max_quantity'] ) ? absint( $metaboxes['service_max_quantity'] ) : 0;
    }

    /**
     * Calculate the difference in hours between two date/time pairs.
     *
     * @param string $start_date Start date (Y-m-d).
     * @param string $end_date   End date (Y-m-d).
     * @param string $start_time Start time (e.g. "09:00").
     * @param string $end_time   End time (e.g. "17:00").
     * @return float Hours difference (0 if times are empty or invalid).
     */
    public static function zamhb_calculate_time_diff( $start_date = '', $end_date = '', $start_time = '', $end_time = '' ) {
        if ( empty( $start_time ) || empty( $end_time ) ) {
            return 0;
        }

        $start_str = trim( ( ! empty( $start_date ) ? $start_date : gmdate( 'Y-m-d' ) ) . ' ' . $start_time );
        $end_str   = trim( ( ! empty( $end_date ) ? $end_date : ( ! empty( $start_date ) ? $start_date : gmdate( 'Y-m-d' ) ) ) . ' ' . $end_time );

        $start_ts = strtotime( $start_str );
        $end_ts   = strtotime( $end_str );

        if ( false === $start_ts || false === $end_ts || $end_ts <= $start_ts ) {
            return 0;
        }

        return ( $end_ts - $start_ts ) / 3600;
    }

    /**
     * Clamp a requested service quantity to its configured maximum.
     *
     * @param int        $service_id Service post ID.
     * @param int        $quantity   Requested quantity.
     * @param array|null $metaboxes  Optional cached service meta array.
     * @return int
     */
    public static function zamhb_clamp_service_quantity( $service_id, $quantity, $metaboxes = null ) {
        $qty = max( 0, (int) $quantity );
        $max = self::zamhb_get_service_max_quantity( $service_id, $metaboxes );
        return ( $max > 0 && $qty > $max ) ? $max : $qty;
    }

    /**
     * Clamp quantities across a list of selected services.
     *
     * @param array $selected_services List of selected service arrays or IDs.
     * @return array
     */
    public static function zamhb_clamp_selected_services( $selected_services ) {
        if ( ! is_array( $selected_services ) ) {
            return array();
        }

        foreach ( $selected_services as $key => $service ) {
            if ( is_array( $service ) && ! empty( $service['id'] ) ) {
                $qty = isset( $service['quantity'] ) ? (int) $service['quantity'] : 1;
                $selected_services[ $key ]['quantity'] = self::zamhb_clamp_service_quantity( $service['id'], $qty );
            }
        }

        return $selected_services;
    }

    /**
     * Return minimum stay nights override from an active session/season, or 0.
     *
     * @param int    $accomodation_id Accommodation post ID.
     * @param string $start_date      Check-in date (Y-m-d).
     * @param string $end_date        Check-out date (Y-m-d).
     * @return int
     */
    public static function get_zamhb_min_stay_night_by_session( $accomodation_id, $start_date = '', $end_date = '' ) {
        return (int) apply_filters( 'zamhb_min_stay_night_by_session', 0, $accomodation_id, $start_date, $end_date );
    }

    /**
     * Return session-based minimum night rules for the calendar.
     *
     * @param int $accomodation_id Accommodation post ID.
     * @return array
     */
    public static function get_zamhb_session_min_nights_rules( $accomodation_id ) {
        return (array) apply_filters( 'zamhb_session_min_nights_rules', array(), $accomodation_id );
    }

    /**
     * Resolve the cart product ID for an accommodation depending on booking type.
     * For native checkout no WooCommerce product is needed, so returns the accommodation ID.
     *
     * @param int    $accomodation_id Accommodation post ID.
     * @param string $booking_type    Booking type slug.
     * @return int
     */
    public static function get_product_id_for_cart( $accomodation_id, $booking_type = 'woocommerce' ) {
        if ( 'woocommerce' !== $booking_type ) {
            return (int) $accomodation_id;
        }
        $product_id = (int) get_post_meta( $accomodation_id, '_zamhb_wc_product_id', true );
        return $product_id ? $product_id : (int) $accomodation_id;
    }

    /**
     * Whether an accommodation uses per-stay pricing (flat rate for whole stay)
     * instead of per-night pricing.
     *
     * @param int    $accomodation_id Accommodation post ID.
     * @param array|null $metaboxes   Optional cached metaboxes array.
     * @return bool
     */
    public static function zamhb_is_per_stay_pricing( $accomodation_id = null, array $metaboxes = null ) {
        if ( null === $metaboxes ) {
            if ( null === $accomodation_id ) {
                global $post;
                $accomodation_id = ! empty( $post->ID ) ? (int) $post->ID : 0;
            }
            $metaboxes = get_post_meta( $accomodation_id, 'zamhb_accomodation_metaboxes', true );
        }
        return ! empty( $metaboxes['pricing_mode'] ) && 'per_stay' === $metaboxes['pricing_mode'];
    }

    /**
     * Resolve the default-language post ID for a translated accommodation.
     *
     * Mirrors ZAMHB_Booking_Calendar::get_main_accomodation_id(): Polylang
     * first, then WPML's original-element filter, falling back to the ID
     * itself when no translation exists.
     *
     * @param int $post_id Post ID.
     * @return int
     */
    public static function get_main_post_id_for_translated( $post_id ) {
        $post_id = intval( $post_id );

        if ( ! $post_id ) {
            return 0;
        }

        $main_post_id = 0;

        if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
            $default_lang = pll_default_language();
            $main_post_id = $default_lang ? intval( pll_get_post( $post_id, $default_lang ) ) : 0;
        } elseif ( function_exists( 'icl_object_id' ) ) {
            // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Third-party filter provided by WPML, name cannot be prefixed.
            $main_post_id = intval( apply_filters( 'wpml_original_element_id', null, $post_id, 'post_zamhb_accomodation' ) );
        }

        return $main_post_id ? $main_post_id : $post_id;
    }

    public static function zamhb_get_booking_statuses() {
        return [
            'pending'         => __( 'Pending', 'zamzam-hotel-booking' ),
            'processing'      => __( 'Processing', 'zamzam-hotel-booking' ),
            'on-hold'         => __( 'On Hold', 'zamzam-hotel-booking' ),
            'completed'       => __( 'Completed', 'zamzam-hotel-booking' ),
            'deposit-payment' => __( 'Deposit Payment', 'zamzam-hotel-booking' ),
            'cancelled'       => __( 'Cancelled', 'zamzam-hotel-booking' ),
            'refunded'        => __( 'Refunded', 'zamzam-hotel-booking' ),
            'failed'          => __( 'Failed', 'zamzam-hotel-booking' ),
        ];
    }

    public static function zamhb_get_payment_statuses() {
        return [
            'pending'    => __( 'Pending', 'zamzam-hotel-booking' ),
            'processing' => __( 'Processing', 'zamzam-hotel-booking' ),
            'on-hold'    => __( 'On Hold', 'zamzam-hotel-booking' ),
            'completed'  => __( 'Completed', 'zamzam-hotel-booking' ),
            'cancelled'  => __( 'Cancelled', 'zamzam-hotel-booking' ),
            'refunded'   => __( 'Refunded', 'zamzam-hotel-booking' ),
            'failed'     => __( 'Failed', 'zamzam-hotel-booking' ),
        ];
    }

    public static function generate_secure_nonce_action( $action = 'zamhb_global_nonce_action' ) {
        return sanitize_key( $action ) . '_' . md5( home_url() );
    }
}


if ( ! class_exists( 'ZAMHB_Helper' ) ) {
    class_alias( 'Zamhb\Admin\Classes\ZAMHB_Helper', 'ZAMHB_Helper' );
}


if ( ! function_exists( 'zamhb_get_translated_string' ) ) {
    function zamhb_get_translated_string( $string ) {
        return \Zamhb\Admin\Settings\Zamhb_Admin_Settings::zamhb_get_translated_string( $string );
    }
}