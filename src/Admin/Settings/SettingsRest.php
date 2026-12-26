<?php
namespace Zamhb\Admin\Settings;

use WP_REST_Server;
use WP_REST_Request;
use WP_REST_Response;

if ( ! defined( 'ABSPATH' ) ) exit;

class SettingsRest {
    const NS = 'zamhb/v1';

    /**
     * Map of legacy snake_case keys (written by the earlier minimal React settings page)
     * to the canonical keys read throughout the plugin.
     */
    private const LEGACY_KEY_MAP = [
        'availability_calendar'      => 'availability-calendar',
        'day_wise_pricing'           => 'day-wise-pricing',
        'check_in_out_time'          => 'check-in-out-time',
        'check_in_time'              => 'check-in-time',
        'check_out_time'             => 'check-out-time',
        'extra_services'             => 'extra-services-switcher',
        'accommodation_gallery'      => 'accomodation-gallery',
        'booking_auto_approval'      => 'booking-auto-approval',
        'booking_form'               => 'booking-form',
        'booking_btn'                => 'booking-btn-switcher',
        'search_form_archive'        => 'search-form-archive',
        'adult_capacity'             => 'adult-capacity',
        'children_capacity'          => 'children-capacity',
        'min_adult_capacity'         => 'min-adult-capacity',
        'min_children_capacity'      => 'min-children-capacity',
        'archive_page'               => 'archive-page',
        'search_result_page'         => 'search-result-page',
        'account_page'               => 'account-page',
        'terms_page'                 => 'terms-and-conditions-page',
        'archive_page_template_style'=> 'archive-page-template-style',
        'single_page_template_style' => 'single-page-template-style',
    ];

    private const GATEWAY_KEYS = [
        'gateway-cod-enable',
        'cod-title',
        'cod-description',
        'gateway-bacs-enable',
        'bacs-title',
        'bacs-description',
        'bacs-instructions',
        'bacs-accounts',
        'gateway-paypal-enable',
        'paypal-mode',
        'paypal-client-id',
        'paypal-client-secret',
        'native-checkout-tax-rate',
    ];

    /**
     * Scalar and array option schema. Complex nested groups (payment-gateways,
     * rules repeaters, holidays, color groups, spacing/dimensions) are handled
     * by dedicated sanitizers below.
     */
    private static function scalar_schema(): array {
        $admin_email = get_option( 'admin_email', '' );
        return [
            // General -> Display & Features
            'availability-calendar'                => [ 'bool', true ],
            'day-wise-pricing'                     => [ 'bool', true ],
            'check-in-out-time'                    => [ 'bool', true ],
            'check-in-time'                        => [ 'text', '' ],
            'check-out-time'                       => [ 'text', '' ],
            'extra-services-switcher'              => [ 'bool', true ],
            'accomodation-gallery'                 => [ 'bool', true ],
            'currency_symbol'                      => [ 'text', '' ],
            'currency_position'                    => [ 'select', 'left', [ 'left', 'right' ] ],

            // General -> Search Options
            'search-form-archive'                  => [ 'bool', true ],
            'search-form-fields'                   => [ 'array', [ 'adults', 'childrens' ], [ 'adults', 'childrens', 'rooms' ] ],
            'min-adult-capacity'                   => [ 'int', 1 ],
            'adult-capacity'                       => [ 'int', 10 ],
            'min-children-capacity'                => [ 'int', 0 ],
            'children-capacity'                    => [ 'int', 10 ],
            'search-form-calendar-icon'            => [ 'bool', false ],

            // General -> Booking Options
            'booking-auto-approval'                => [ 'bool', true ],
            'booking-form'                         => [ 'bool', true ],
            'booking-form-calendar-icon'           => [ 'bool', false ],
            'booking-btn-switcher'                 => [ 'bool', true ],
            'booking-min-adult-capacity'           => [ 'int', 1 ],
            'booking-min-children-capacity'        => [ 'int', 0 ],
            'booking-form-fields'                  => [ 'array', [ 'adults', 'childrens', 'rooms', 'extra_beds' ], [ 'adults', 'childrens', 'rooms', 'extra_beds' ] ],

            // Pages
            'archive-page'                         => [ 'text', '' ],
            'archive-page-template-style'          => [ 'select', 'style-one', [ 'style-one', 'style-two' ] ],
            'single-page-template-style'           => [ 'select', 'style-one', [ 'style-one', 'style-two' ] ],
            'search-result-page'                   => [ 'text', '' ],
            'account-page'                         => [ 'text', '' ],
            'terms-and-conditions-page'            => [ 'text', '' ],

            // Accommodations
            'accomodation_base_name'               => [ 'text', 'zamhb_accomodation' ],
            'accomodation_posts_per_page'          => [ 'int', 6 ],
            'accomodation_posts_per_row'           => [ 'int', 3 ],
            'accomodation_posts_order_by'          => [ 'select', 'none', [ 'none', 'id', 'date', 'title', 'name', 'menu_order', 'random' ] ],
            'accomodation_posts_order'             => [ 'select', 'DESC', [ 'DESC', 'ASC' ] ],
            'related-accomodation-switcher-in-single' => [ 'bool', true ],

            // Booking & Checkout
            'booking-type'                         => [ 'select', 'native_checkout', [ 'woocommerce', 'surecart', 'native_checkout', 'external', 'booking_request', 'disable' ] ],
            'booking-form-type'                    => [ 'select', 'default', [ 'default', 'cf7', 'fluentform' ] ],
            'booking-form-shortcode'               => [ 'text', '' ],
            'external-booking-link'                => [ 'url', '' ],
            'direct-booking'                       => [ 'bool', true ],
            'cart-blocking-switcher'               => [ 'bool', false ],
            'cart-blocking-time'                   => [ 'int', 5 ],
            'cart-blocking-notice-msg'             => [ 'text', 'Your selected room dates are temporarily held for' ],
            'checkout-billing-fields'              => [
                'array',
                [ 'billing_first_name', 'billing_last_name', 'billing_email', 'billing_phone', 'billing_address_1' ],
                [ 'billing_first_name', 'billing_last_name', 'billing_company', 'billing_email', 'billing_phone', 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_postcode', 'billing_country', 'billing_state' ],
            ],
            'checkout-shipping-fields'             => [
                'array',
                [ 'shipping_first_name', 'shipping_last_name', 'shipping_address_1' ],
                [ 'shipping_first_name', 'shipping_last_name', 'shipping_company', 'shipping_address_1', 'shipping_address_2', 'shipping_city', 'shipping_postcode', 'shipping_country', 'shipping_state' ],
            ],
            'checkout-additional-fields'           => [ 'bool', false ],
            'recipent_email'                       => [ 'email', $admin_email ],

            // Booking Rules scalars
            'string_check_in_day_error_msg'        => [ 'text', 'Check-in is only permitted on:' ],
            'calendar_start_date_buffer'           => [ 'int', 0 ],

            // Design scalars
            'booking-form-style'                   => [ 'select', 'style-two', [ 'default', 'style-one', 'style-two' ] ],

            // Translation / UI Strings
            'string_reserve'                       => [ 'text', 'Reserve' ],
            'string_check_availability'            => [ 'text', 'Check Availability' ],
            'string_from'                          => [ 'text', 'From' ],
            'view_details'                         => [ 'text', 'View Room' ],
            'string_night'                         => [ 'text', 'night' ],
            'string_hour'                          => [ 'text', 'hour' ],
            'string_check_in'                      => [ 'text', 'Check-in' ],
            'string_check_out'                     => [ 'text', 'Check-out' ],
            'string_guest'                         => [ 'text', 'Guest' ],
            'string_adult'                         => [ 'text', 'Adults' ],
            'string_children'                      => [ 'text', 'Children' ],
            'string_room'                          => [ 'text', 'Room' ],
            'string_rooms'                         => [ 'text', 'Rooms' ],
            'available_rooms'                      => [ 'text', 'Rooms Available:' ],
            'string_extra_bed'                     => [ 'text', 'Extra Bed' ],
            'string_extra_services'                => [ 'text', 'Optional Add-ons' ],
            'string_total_cost'                    => [ 'text', 'Total Stay Cost' ],
            'string_disocunted_price'              => [ 'text', 'Offer Price' ],
            'string_book_your_stay'                => [ 'text', 'Book Your Stay' ],
            'string_book_now'                      => [ 'text', 'Book Now' ],
            'string_booking_success_msg'           => [ 'text', 'Room added to your reservation summary.' ],
            'string_booking_failed_msg'            => [ 'text', 'Could not complete reservation. Please check your dates and try again.' ],
            'string_booking_request_success_msg'   => [ 'text', 'Your booking inquiry has been sent. We will confirm shortly.' ],
            'string_booking_request_failed_msg'    => [ 'text', 'Unable to send your booking inquiry. Please try again.' ],
            'string_availability_calendar'         => [ 'text', 'Availability Calendar' ],
            'string_apply'                         => [ 'text', 'Apply' ],
            'string_cancel'                        => [ 'text', 'Cancel' ],
            'string_related_sub_title'             => [ 'text', '' ],
            'string_related__title'                => [ 'text', '' ],
            'string_pay_later_due'                 => [ 'text', 'Balance Due at Property' ],
            'string_pay_now'                       => [ 'text', 'Pay Now' ],
            'string_deposit_amount'                => [ 'text', 'Deposit Amount' ],
            'string_pay_deposit'                   => [ 'text', 'Pay Deposit' ],
            'string_pay_full_amount'               => [ 'text', 'Pay Full Amount' ],
            'string_please_wait'                   => [ 'text', 'Processing…' ],
            'string_already_booked_msg'            => [ 'text', 'The selected dates are unavailable:' ],
            'string_time_error_msg'                => [ 'text', 'That time slot is no longer available.' ],
            'string_time_slots'                    => [ 'text', 'Available Time Slots' ],
        ];
    }

    public static function get_defaults(): array {
        $defaults = [];
        foreach ( self::scalar_schema() as $key => $def ) {
            $defaults[ $key ] = $def[1];
        }

        $defaults['payment-gateways'] = [
            'gateway-cod-enable'       => true,
            'cod-title'                => 'Pay at Property',
            'cod-description'          => 'Confirm your reservation now and settle the bill in cash or card upon arrival.',
            'gateway-bacs-enable'      => false,
            'bacs-title'               => 'Bank Wire Transfer',
            'bacs-description'         => 'Transfer your booking total directly to our hotel bank account using your Booking ID as the payment reference.',
            'bacs-instructions'        => '',
            'bacs-accounts'            => [],
            'gateway-paypal-enable'    => true,
            'paypal-mode'              => 'sandbox',
            'paypal-client-id'         => '',
            'paypal-client-secret'     => '',
            'native-checkout-tax-rate' => 0,
        ];

        $defaults['min_nights_rules']   = [];
        $defaults['max_nights_rules']   = [];
        $defaults['check_in_day_rules'] = [];
        $defaults['holidays']           = [];

        $defaults['calendar-colors'] = [
            'booked-bg-color'   => '#bebcbb',
            'booked-color'      => '#181818',
            'active-bg-color'   => '#ab8965',
            'active-color'      => '#ffffff',
            'inrange-bg-color'  => '#181818',
            'inrange-color'     => '#ffffff',
            'reserved-bg-color' => '#70533a',
            'reserved-color'    => '#ffffff',
        ];

        $defaults['theme-colors'] = [
            'primary-color'   => '#ab8965',
            'secondary-color' => '#fff5ed',
            'territory-color' => '#70533a',
            'success-color'   => '#1ec734',
            'danger-color'    => '#e41749',
            'dark-color'      => '#181818',
            'text-color'      => '#212529',
            'white-color'     => '#ffffff',
            'border-color'    => '#ab8965',
        ];

        $defaults['page-spacing']        = [ 'top' => '', 'bottom' => '', 'unit' => 'px' ];
        $defaults['page-container-size'] = [ 'width' => '', 'unit' => 'px' ];

        return $defaults;
    }

    /**
     * Normalize stored settings so legacy snake_case keys and flat gateway keys
     * are hydrated into the canonical structure expected by both PHP & the React UI.
     */
    public static function normalize_settings( $raw ): array {
        $raw      = is_array( $raw ) ? $raw : [];
        $defaults = self::get_defaults();

        foreach ( self::LEGACY_KEY_MAP as $legacy => $canonical ) {
            if ( ! array_key_exists( $canonical, $raw ) && array_key_exists( $legacy, $raw ) ) {
                $raw[ $canonical ] = $raw[ $legacy ];
            }
        }

        // Hydrate legacy flat gateway settings into `payment-gateways`.
        $gateways = ( isset( $raw['payment-gateways'] ) && is_array( $raw['payment-gateways'] ) )
            ? $raw['payment-gateways']
            : [];
        foreach ( self::GATEWAY_KEYS as $gkey ) {
            if ( ! array_key_exists( $gkey, $gateways ) && array_key_exists( $gkey, $raw ) ) {
                $gateways[ $gkey ] = $raw[ $gkey ];
            }
        }
        $raw['payment-gateways'] = array_merge( $defaults['payment-gateways'], $gateways );

        // Pull Booking Rules defaults from legacy add-on options when not yet stored in zamhb_settings.
        if ( class_exists( \Zamhb\Admin\BookingRules\Booking_Rules::class ) ) {
            if ( ! array_key_exists( 'calendar_start_date_buffer', $raw ) ) {
                $raw['calendar_start_date_buffer'] = \Zamhb\Admin\BookingRules\Booking_Rules::get_field_default( 'calendar_start_date_buffer', 0 );
            }
            if ( ! array_key_exists( 'string_check_in_day_error_msg', $raw ) ) {
                $raw['string_check_in_day_error_msg'] = \Zamhb\Admin\BookingRules\Booking_Rules::get_week_field_default( 'string_check_in_day_error_msg', 'Only allowed check in day is :' );
            }
        }

        foreach ( $defaults as $key => $default ) {
            if ( ! array_key_exists( $key, $raw ) ) {
                $raw[ $key ] = $default;
            } elseif ( is_array( $default ) && in_array( $key, [ 'calendar-colors', 'theme-colors', 'page-spacing', 'page-container-size' ], true ) ) {
                $raw[ $key ] = array_merge( $default, is_array( $raw[ $key ] ) ? $raw[ $key ] : [] );
            }
        }

        // Convert legacy numeric page IDs to strings for React <select>.
        foreach ( [ 'archive-page', 'search-result-page', 'account-page', 'terms-and-conditions-page' ] as $pk ) {
            $raw[ $pk ] = ( ! empty( $raw[ $pk ] ) && (int) $raw[ $pk ] > 0 ) ? (string) (int) $raw[ $pk ] : '';
        }

        return $raw;
    }

    public function register_routes(): void {
        register_rest_route( self::NS, '/settings', [
            [
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => [ $this, 'get_settings' ],
                'permission_callback' => fn() => current_user_can( 'manage_options' ),
            ],
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => [ $this, 'save_settings' ],
                'permission_callback' => fn() => current_user_can( 'manage_options' ),
            ],
        ] );
    }

    public function get_settings(): WP_REST_Response {
        return rest_ensure_response( self::normalize_settings( get_option( 'zamhb_settings', [] ) ) );
    }

    public function save_settings( WP_REST_Request $req ): WP_REST_Response {
        $body     = $req->get_json_params();
        $body     = is_array( $body ) ? $body : [];
        $current  = self::normalize_settings( get_option( 'zamhb_settings', [] ) );
        $clean    = [];

        // Preserve any extra keys set by third-party add-ons.
        foreach ( $current as $k => $v ) {
            if ( ! array_key_exists( $k, self::LEGACY_KEY_MAP ) ) {
                $clean[ $k ] = $v;
            }
        }

        foreach ( self::scalar_schema() as $key => $def ) {
            [ $type, $default ] = $def;
            $allowed = $def[2] ?? [];
            $val     = array_key_exists( $key, $body ) ? $body[ $key ] : ( $current[ $key ] ?? $default );

            $clean[ $key ] = match ( $type ) {
                'bool'   => (bool) $val,
                'int'    => (int) $val,
                'email'  => sanitize_email( (string) $val ),
                'url'    => esc_url_raw( (string) $val ),
                'array'  => $this->sanitize_string_array( $val, $allowed ),
                'select' => in_array( $val, $allowed, true ) ? $val : $default,
                default  => sanitize_text_field( (string) $val ),
            };
        }

        // Keep page IDs as integers when set, empty string when default.
        foreach ( [ 'archive-page', 'search-result-page', 'account-page', 'terms-and-conditions-page' ] as $pk ) {
            $clean[ $pk ] = ! empty( $clean[ $pk ] ) ? (string) absint( $clean[ $pk ] ) : '';
        }

        $clean['payment-gateways']    = $this->sanitize_payment_gateways( $body['payment-gateways'] ?? $current['payment-gateways'] );
        $clean['min_nights_rules']    = $this->sanitize_nights_rules( $body['min_nights_rules'] ?? $current['min_nights_rules'], 'min_nights' );
        $clean['max_nights_rules']    = $this->sanitize_nights_rules( $body['max_nights_rules'] ?? $current['max_nights_rules'], 'max_nights' );
        $clean['check_in_day_rules']  = $this->sanitize_check_in_day_rules( $body['check_in_day_rules'] ?? $current['check_in_day_rules'] );
        $clean['holidays']            = $this->sanitize_holidays( $body['holidays'] ?? $current['holidays'] );
        $clean['calendar-colors']     = $this->sanitize_color_group( $body['calendar-colors'] ?? $current['calendar-colors'], self::get_defaults()['calendar-colors'] );
        $clean['theme-colors']        = $this->sanitize_color_group( $body['theme-colors'] ?? $current['theme-colors'], self::get_defaults()['theme-colors'] );
        $clean['page-spacing']        = $this->sanitize_spacing( $body['page-spacing'] ?? $current['page-spacing'] );
        $clean['page-container-size'] = $this->sanitize_dimensions( $body['page-container-size'] ?? $current['page-container-size'] );

        update_option( 'zamhb_settings', $clean );

        /**
         * Fires after Zamzam Hotel Booking settings are saved (used by Booking Rules legacy sync).
         */
        do_action( 'zamhb_zamhb_settings_saved', $clean );

        return rest_ensure_response( [
            'saved'    => true,
            'settings' => self::normalize_settings( $clean ),
        ] );
    }

    private function sanitize_string_array( $val, array $allowed = [] ): array {
        if ( ! is_array( $val ) ) {
            return [];
        }
        $out = [];
        foreach ( $val as $item ) {
            $item = sanitize_text_field( (string) $item );
            if ( $item === '' ) continue;
            if ( ! empty( $allowed ) && ! in_array( $item, $allowed, true ) ) continue;
            if ( ! in_array( $item, $out, true ) ) {
                $out[] = $item;
            }
        }
        return $out;
    }

    private function sanitize_payment_gateways( $raw ): array {
        $defaults = self::get_defaults()['payment-gateways'];
        $raw      = is_array( $raw ) ? $raw : [];

        $accounts = [];
        if ( ! empty( $raw['bacs-accounts'] ) && is_array( $raw['bacs-accounts'] ) ) {
            foreach ( $raw['bacs-accounts'] as $row ) {
                if ( ! is_array( $row ) ) continue;
                $accounts[] = [
                    'account_name'   => sanitize_text_field( (string) ( $row['account_name'] ?? '' ) ),
                    'account_number' => sanitize_text_field( (string) ( $row['account_number'] ?? '' ) ),
                    'bank_name'      => sanitize_text_field( (string) ( $row['bank_name'] ?? '' ) ),
                    'sort_code'      => sanitize_text_field( (string) ( $row['sort_code'] ?? '' ) ),
                    'iban'           => sanitize_text_field( (string) ( $row['iban'] ?? '' ) ),
                    'bic'            => sanitize_text_field( (string) ( $row['bic'] ?? '' ) ),
                ];
            }
        }

        $mode = $raw['paypal-mode'] ?? $defaults['paypal-mode'];

        return [
            'gateway-cod-enable'       => isset( $raw['gateway-cod-enable'] ) ? (bool) $raw['gateway-cod-enable'] : $defaults['gateway-cod-enable'],
            'cod-title'                => sanitize_text_field( (string) ( $raw['cod-title'] ?? $defaults['cod-title'] ) ),
            'cod-description'          => sanitize_textarea_field( (string) ( $raw['cod-description'] ?? $defaults['cod-description'] ) ),
            'gateway-bacs-enable'      => isset( $raw['gateway-bacs-enable'] ) ? (bool) $raw['gateway-bacs-enable'] : $defaults['gateway-bacs-enable'],
            'bacs-title'               => sanitize_text_field( (string) ( $raw['bacs-title'] ?? $defaults['bacs-title'] ) ),
            'bacs-description'         => sanitize_textarea_field( (string) ( $raw['bacs-description'] ?? $defaults['bacs-description'] ) ),
            'bacs-instructions'        => sanitize_textarea_field( (string) ( $raw['bacs-instructions'] ?? $defaults['bacs-instructions'] ) ),
            'bacs-accounts'            => $accounts,
            'gateway-paypal-enable'    => isset( $raw['gateway-paypal-enable'] ) ? (bool) $raw['gateway-paypal-enable'] : $defaults['gateway-paypal-enable'],
            'paypal-mode'              => in_array( $mode, [ 'sandbox', 'live' ], true ) ? $mode : 'sandbox',
            'paypal-client-id'         => sanitize_text_field( (string) ( $raw['paypal-client-id'] ?? '' ) ),
            'paypal-client-secret'     => sanitize_text_field( (string) ( $raw['paypal-client-secret'] ?? '' ) ),
            'native-checkout-tax-rate' => max( 0, (float) ( $raw['native-checkout-tax-rate'] ?? 0 ) ),
        ];
    }

    private function sanitize_nights_rules( $raw, string $nights_key ): array {
        if ( ! is_array( $raw ) ) {
            return [];
        }
        $out = [];
        foreach ( $raw as $row ) {
            if ( ! is_array( $row ) ) continue;
            $nights = max( 1, (int) ( $row[ $nights_key ] ?? 1 ) );
            $acc    = $this->sanitize_string_array( $row['accomodations'] ?? [ 'all' ] );
            if ( empty( $acc ) ) {
                $acc = [ 'all' ];
            }
            $out[] = [
                $nights_key     => $nights,
                'accomodations' => $acc,
            ];
        }
        return $out;
    }

    private function sanitize_check_in_day_rules( $raw ): array {
        if ( ! is_array( $raw ) ) {
            return [];
        }
        $valid_days = [ 'all', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday' ];
        $out        = [];
        foreach ( $raw as $row ) {
            if ( ! is_array( $row ) ) continue;
            $days = $this->sanitize_string_array( $row['check_in_day'] ?? [ 'all' ], $valid_days );
            if ( empty( $days ) ) {
                $days = [ 'all' ];
            }
            $acc = $this->sanitize_string_array( $row['accomodations'] ?? [ 'all' ] );
            if ( empty( $acc ) ) {
                $acc = [ 'all' ];
            }
            $out[] = [
                'check_in_day'  => $days,
                'accomodations' => $acc,
            ];
        }
        return $out;
    }

    private function sanitize_holidays( $raw ): array {
        if ( ! is_array( $raw ) ) {
            return [];
        }
        $out = [];
        foreach ( $raw as $row ) {
            if ( ! is_array( $row ) ) continue;
            $date_raw = $row['holiday-date'] ?? [];
            $from     = is_array( $date_raw ) ? sanitize_text_field( (string) ( $date_raw['from'] ?? '' ) ) : sanitize_text_field( (string) $date_raw );
            $to       = is_array( $date_raw ) ? sanitize_text_field( (string) ( $date_raw['to'] ?? $from ) ) : $from;
            if ( $to === '' ) {
                $to = $from;
            }
            $out[] = [
                'holiday-date'     => [ 'from' => $from, 'to' => $to ],
                'holiday-title'    => sanitize_text_field( (string) ( $row['holiday-title'] ?? '' ) ),
                'accomodation-ids' => $this->sanitize_string_array( $row['accomodation-ids'] ?? [] ),
            ];
        }
        return $out;
    }

    private function sanitize_color_group( $raw, array $defaults ): array {
        $raw = is_array( $raw ) ? $raw : [];
        $out = [];
        foreach ( $defaults as $key => $fallback ) {
            $val         = isset( $raw[ $key ] ) ? sanitize_hex_color( (string) $raw[ $key ] ) : '';
            $out[ $key ] = $val ?: $fallback;
        }
        return $out;
    }

    private function sanitize_spacing( $raw ): array {
        $raw = is_array( $raw ) ? $raw : [];
        return [
            'top'    => isset( $raw['top'] ) && $raw['top'] !== '' ? (string) absint( $raw['top'] ) : '',
            'bottom' => isset( $raw['bottom'] ) && $raw['bottom'] !== '' ? (string) absint( $raw['bottom'] ) : '',
            'unit'   => 'px',
        ];
    }

    private function sanitize_dimensions( $raw ): array {
        $raw = is_array( $raw ) ? $raw : [];
        return [
            'width' => isset( $raw['width'] ) && $raw['width'] !== '' ? (string) absint( $raw['width'] ) : '',
            'unit'  => 'px',
        ];
    }
}
