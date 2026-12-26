<?php
/**
 * Native Checkout controller.
 *
 * Registers the native checkout shortcode, scripts, styles, and AJAX endpoints.
 * Orchestrates cart manipulation, coupon validation, payment initiation,
 * reservation release, and cart recalculation via the Helpers reservation layer.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\ProcessingEngine
 */

namespace Zamhb\Admin\InternalCheckout\ProcessingEngine;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Checkout
 *
 * Handles native checkout AJAX requests and frontend shortcode rendering.
 */
class Checkout {

    /**
     * Checkout instance.
     *
     * @var Checkout|null
     */
    private static $instance = null;

    /**
     * Return the singleton instance.
     *
     * @return Checkout
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Private constructor — singleton pattern.
     * Hooks all checkout-related WordPress hooks exactly once.
     */
    private function __construct() {
        add_action( 'init', [ $this, 'init' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ], 20 );
        add_shortcode( 'zamhb_native_checkout', [ $this, 'render_shortcode' ] );

        // AJAX handlers.
        add_action( 'wp_ajax_zamhb_native_apply_coupon', [ $this, 'ajax_apply_coupon' ] );
        add_action( 'wp_ajax_nopriv_zamhb_native_apply_coupon', [ $this, 'ajax_apply_coupon' ] );
        add_action( 'wp_ajax_zamhb_native_create_payment', [ $this, 'ajax_create_payment' ] );
        add_action( 'wp_ajax_nopriv_zamhb_native_create_payment', [ $this, 'ajax_create_payment' ] );
        add_action( 'wp_ajax_zamhb_native_complete_checkout', [ $this, 'ajax_complete_checkout' ] );
        add_action( 'wp_ajax_nopriv_zamhb_native_complete_checkout', [ $this, 'ajax_complete_checkout' ] );
        add_action( 'wp_ajax_zamhb_native_release_reservation', [ $this, 'ajax_release_reservation' ] );
        add_action( 'wp_ajax_nopriv_zamhb_native_release_reservation', [ $this, 'ajax_release_reservation' ] );
        add_action( 'wp_ajax_zamhb_native_recalculate', [ $this, 'ajax_recalculate' ] );
        add_action( 'wp_ajax_nopriv_zamhb_native_recalculate', [ $this, 'ajax_recalculate' ] );
        add_action( 'wp_ajax_zamhb_native_remove_item', [ $this, 'ajax_remove_item' ] );
        add_action( 'wp_ajax_nopriv_zamhb_native_remove_item', [ $this, 'ajax_remove_item' ] );
    }

    /**
     * Initialize checkout on init.
     */
    public function init() {
        // Verify native checkout is enabled before rendering anything.
        if ( ! Helpers::is_enabled() ) {
            return;
        }

        // Ensure page exists and is configured.
        Helpers::ensure_page();
    }

    /**
     * Build the checkout view-models and pricing payload from the current cart.
     *
     * @return array{items_view:array,pricing:array,gateways:array}
     */
    private function build_checkout_context() {
        $core     = new \Zamhb\Admin\Classes\CoreEngine();
        $settings = get_option( 'zamhb_settings', [] );
        $gw_opts  = ( isset( $settings['payment-gateways'] ) && is_array( $settings['payment-gateways'] ) )
            ? $settings['payment-gateways']
            : [];
        $tax_rate = isset( $gw_opts['native-checkout-tax-rate'] )
            ? (float) $gw_opts['native-checkout-tax-rate']
            : (float) ( $settings['native-checkout-tax-rate'] ?? 0 );

        $items      = Helpers::get_items();
        $items_view = [];
        $items_out  = [];
        $subtotal   = 0.0;

        foreach ( $items as $key => $item ) {
            if ( ! is_array( $item ) ) {
                continue;
            }
            $acc_id     = (int) ( $item['accomodation_id'] ?? 0 );
            $start_date = (string) ( $item['start_date'] ?? '' );
            $end_date   = (string) ( $item['end_date'] ?? '' );
            $item_total = (float) ( $item['total_price'] ?? $item['subtotal_price'] ?? $item['price'] ?? 0 );
            $nights     = (int) ( $item['night'] ?? 1 );

            $subtotal += $item_total;

            $item_price_data = [
                'daysCount'      => max( 1, $nights ),
                'totalPrice'     => $item_total,
                'totalPriceHtml' => $core->zamhb_price( $item_total ),
            ];

            $items_out[ $key ] = $item_price_data;

            $items_view[] = [
                'item_key'           => $key,
                'accomodation_id'    => $acc_id,
                'accomodation_title' => $acc_id ? get_the_title( $acc_id ) : '',
                'start_date'         => $start_date,
                'end_date'           => $end_date,
                'start_date_label'   => $start_date ? \Zamhb\Admin\Classes\ZAMHB_Helper::zamhb_format_date( $start_date ) : '',
                'end_date_label'     => $end_date ? \Zamhb\Admin\Classes\ZAMHB_Helper::zamhb_format_date( $end_date ) : '',
                'start_time'         => (string) ( $item['start_time'] ?? '' ),
                'end_time'           => (string) ( $item['end_time'] ?? '' ),
                'room_quantity'      => (int) ( $item['room_quantity'] ?? 1 ),
                'adult_quantity'     => (int) ( $item['adult_quantity'] ?? 1 ),
                'children_quantity'  => (int) ( $item['children_quantity'] ?? 0 ),
                'extra_bed_quantity' => (int) ( $item['extra_bed_quantity'] ?? 0 ),
                'pricing'            => $item_price_data,
                'services'           => [],
                'selected_services'  => [],
            ];
        }

        $tax_amount  = $tax_rate > 0 ? round( $subtotal * ( $tax_rate / 100 ), 2 ) : 0.0;
        $grand_total = round( $subtotal + $tax_amount, 2 );

        $pricing = [
            'subtotalPrice'      => $subtotal,
            'subtotalPriceHtml'  => $core->zamhb_price( $subtotal ),
            'couponCode'         => '',
            'couponValid'        => false,
            'couponDiscount'     => 0.0,
            'couponDiscountHtml' => $core->zamhb_price( 0 ),
            'taxRate'            => $tax_rate,
            'taxAmount'          => $tax_amount,
            'taxAmountHtml'      => $core->zamhb_price( $tax_amount ),
            'grandTotal'         => $grand_total,
            'grandTotalHtml'     => $core->zamhb_price( $grand_total ),
            'items'              => $items_out,
        ];

        $gateways = \Zamhb\Admin\InternalCheckout\PaymentPortals\Gateway_Manager::instance()->get_enabled_gateways();

        return [
            'items_view' => $items_view,
            'pricing'    => $pricing,
            'gateways'   => $gateways,
        ];
    }

    /**
     * Enqueue frontend assets for the native checkout page.
     */
    public function enqueue_assets() {
        $checkout_page_id = Helpers::page_id();
        if ( ! $checkout_page_id || ! is_page( $checkout_page_id ) ) {
            return;
        }

        $js_rel   = 'admin/includes/InternalCheckout/assets/js/checkout.js';
        $css_rel  = 'admin/includes/InternalCheckout/assets/css/checkout.css';
        $js_ver   = file_exists( ZAMHB_PATH . $js_rel ) ? filemtime( ZAMHB_PATH . $js_rel ) : ZAMHB_VERSION;
        $css_ver  = file_exists( ZAMHB_PATH . $css_rel ) ? filemtime( ZAMHB_PATH . $css_rel ) : ZAMHB_VERSION;

        wp_enqueue_script(
            'zamhb-native-checkout',
            ZAMHB_URL . $js_rel,
            [ 'jquery' ],
            $js_ver,
            true
        );

        wp_enqueue_style(
            'zamhb-native-checkout',
            ZAMHB_URL . $css_rel,
            [],
            $css_ver
        );

        $ctx = $this->build_checkout_context();

        $config = [
            'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
            'nonce'            => wp_create_nonce( 'zamhb_native_checkout_nonce' ),
            'token'            => Helpers::get_token( false ),
            'tokenParam'       => Helpers::request_param(),
            'pageId'           => $checkout_page_id,
            'pageUrl'          => Helpers::url(),
            'countriesJsonUrl' => ZAMHB_URL . 'public/assets/lib/countries.json',
            'customerFields'   => [],
            'cartBlock'        => null,
            'pricing'          => $ctx['pricing'],
            'i18n'             => [
                'selectCountry' => __( 'Select a country…', 'zamzam-hotel-booking' ),
                'selectState'   => __( 'Select a state…', 'zamzam-hotel-booking' ),
                'processing'    => __( 'Processing…', 'zamzam-hotel-booking' ),
                'genericError'  => __( 'Something went wrong. Please try again.', 'zamzam-hotel-booking' ),
                'paymentFailed' => __( 'Could not complete your reservation. Please check your details and try again.', 'zamzam-hotel-booking' ),
                'invalidEmail'  => __( 'Please enter a valid email address.', 'zamzam-hotel-booking' ),
                'missingTerms'  => __( 'Please accept the terms and conditions to continue.', 'zamzam-hotel-booking' ),
                'missingPayment'=> __( 'Please select a payment method.', 'zamzam-hotel-booking' ),
                'missingField'  => __( 'Please fill in all required fields.', 'zamzam-hotel-booking' ),
                'noneSelected'  => __( 'None selected', 'zamzam-hotel-booking' ),
            ],
        ];

        wp_localize_script( 'zamhb-native-checkout', 'zamhbNativeCheckout', $config );
    }

    /**
     * Render the native checkout shortcode.
     *
     * @return string HTML output.
     */
    public function render_shortcode() {
        ob_start();

        $ctx        = $this->build_checkout_context();
        $items_view = $ctx['items_view'];
        $pricing    = $ctx['pricing'];
        $gateways   = $ctx['gateways'];

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $is_thankyou = ! empty( $_GET['booking'] ) && get_post_type( absint( $_GET['booking'] ) ) === 'zamhb_booking';

        if ( ! $is_thankyou && empty( $items_view ) ) {
            $archive_url = get_post_type_archive_link( 'zamhb_accomodation' );
            echo '<div class="zamhb-native-checkout"><div class="zamhb-container"><div class="zamhb-card">';
            echo '<h2>' . esc_html__( 'Your reservation cart is empty', 'zamzam-hotel-booking' ) . '</h2>';
            echo '<p>' . esc_html__( 'Please select an accommodation and dates to proceed to checkout.', 'zamzam-hotel-booking' ) . '</p>';
            if ( $archive_url ) {
                echo '<p><a href="' . esc_url( $archive_url ) . '" class="zamhb-btn-submit" style="display:inline-block;text-decoration:none;">' . esc_html__( 'Browse Accommodations', 'zamzam-hotel-booking' ) . '</a></p>';
            }
            echo '</div></div></div>';
            return ob_get_clean();
        }

        $view_file = plugin_dir_path( __DIR__ ) . 'CheckoutViews/checkout-page.php';

        if ( file_exists( $view_file ) ) {
            require $view_file;
        } else {
            echo '<div class="zamhb-notice error">';
            echo esc_html__( 'Native checkout template not found.', 'zamzam-hotel-booking' );
            echo '</div>';
        }

        return ob_get_clean();
    }

    /**
     * Common AJAX handler setup: nonce check.
     * Public checkout endpoints must work for guests as well as logged-in users.
     *
     * @return bool True when the request is authorized.
     */
    private function authorize_request() {
        $nonce = isset( $_POST['nonce'] )
            ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) )
            : ( isset( $_POST['security'] ) ? sanitize_text_field( wp_unslash( $_POST['security'] ) ) : '' );

        if ( ! wp_verify_nonce( $nonce, 'zamhb_native_checkout_nonce' ) ) {
            return false;
        }

        return true;
    }

    /**
     * JSON success response.
     *
     * @param  mixed $data
     * @param  int   $code
     * @return void
     */
    private function json_success( $data = null, $code = 200 ) {
        wp_send_json_success( $data, $code );
    }

    /**
     * JSON error response.
     *
     * @param  string $message
     * @param  int    $code
     * @return void
     */
    private function json_error( $message, $code = 400 ) {
        wp_send_json_error( [ 'message' => $message ], $code );
    }

    /**
     * AJAX: Apply a coupon to the current reservation/cart.
     */
    public function ajax_apply_coupon() {
        check_ajax_referer( 'zamhb_native_checkout_nonce', 'security' );

        if ( ! $this->authorize_request() ) {
            $this->json_error( esc_html__( 'Unauthorized.', 'zamzam-hotel-booking' ), 403 );
        }

        $coupon_code = sanitize_text_field( wp_unslash( $_POST['coupon_code'] ?? '' ) );

        if ( empty( $coupon_code ) ) {
            $this->json_error( esc_html__( 'Coupon code is required.', 'zamzam-hotel-booking' ), 400 );
        }

        $cart = Helpers::get_cart();
        if ( ! is_array( $cart ) ) {
            $this->json_error( esc_html__( 'No active reservation found.', 'zamzam-hotel-booking' ), 404 );
        }

        $items = Helpers::get_items();
        if ( empty( $items ) ) {
            $this->json_error( esc_html__( 'Your reservation is empty.', 'zamzam-hotel-booking' ), 404 );
        }

        // Delegate coupon validation to CouponCore via Plugin instance.
        $plugin = Plugin::instance();
        $coupons = $plugin->get_coupon_core();

        if ( ! $coupons ) {
            $this->json_error( esc_html__( 'Coupon system unavailable.', 'zamzam-hotel-booking' ), 500 );
        }

        $result = $coupons->apply_to_cart( $coupon_code, $items );

        if ( $result instanceof \WP_Error ) {
            $this->json_error( $result->get_error_message(), 400 );
        }

        // Persist coupon application state in cart metadata.
        Helpers::set_pending_payment( [] ); // Reset pending payment so it's recalculated.

        $this->json_success( [
            'coupon' => $coupon_code,
            'cart'   => $cart,
        ] );
    }

    /**
     * AJAX: Create a payment order for the current reservation.
     */
    public function ajax_create_payment() {
        check_ajax_referer( 'zamhb_native_checkout_nonce', 'security' );

        if ( ! $this->authorize_request() ) {
            $this->json_error( esc_html__( 'Unauthorized.', 'zamzam-hotel-booking' ), 403 );
        }

        $gateway = sanitize_text_field( wp_unslash( $_POST['gateway'] ?? '' ) );

        if ( empty( $gateway ) ) {
            $this->json_error( esc_html__( 'Payment gateway is required.', 'zamzam-hotel-booking' ), 400 );
        }

        $cart = Helpers::get_cart();
        if ( ! is_array( $cart ) || empty( $cart['items'] ) ) {
            $this->json_error( esc_html__( 'No active reservation found.', 'zamzam-hotel-booking' ), 404 );
        }

        $total = 0.0;
        foreach ( $cart['items'] as $item ) {
            if ( is_array( $item ) && isset( $item['price'] ) ) {
                $total += (float) $item['price'];
            }
        }

        $plugin = Plugin::instance();
        $payment_core = $plugin->get_payment_core();

        if ( ! $payment_core ) {
            $this->json_error( esc_html__( 'Payment system unavailable.', 'zamzam-hotel-booking' ), 500 );
        }

        $order = $payment_core->create_order( $gateway, $total, 'USD', $cart['items'] );

        if ( $order instanceof \WP_Error ) {
            $this->json_error( $order->get_error_message(), 500 );
        }

        Helpers::set_pending_payment( [
            'gateway'  => $gateway,
            'order_id' => $order['order_id'] ?? '',
            'amount'   => $total,
            'currency' => 'USD',
        ] );

        $this->json_success( [
            'order_id'  => $order['order_id'] ?? '',
            'amount'    => $total,
            'currency'  => 'USD',
            'gateway'   => $gateway,
        ] );
    }

    /**
     * AJAX: Complete checkout (convert reservation to booking post).
     */
    public function ajax_complete_checkout() {
        if ( ! $this->authorize_request() ) {
            $this->json_error( esc_html__( 'Session expired. Please refresh the page and try again.', 'zamzam-hotel-booking' ), 403 );
        }

        $cart = Helpers::get_cart();
        if ( ! is_array( $cart ) || empty( $cart['items'] ) ) {
            $this->json_error( esc_html__( 'Your reservation cart is empty or expired.', 'zamzam-hotel-booking' ), 404 );
        }

        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified in authorize_request().
        $first_name = sanitize_text_field( wp_unslash( $_POST['firstName'] ?? '' ) );
        $last_name  = sanitize_text_field( wp_unslash( $_POST['lastName'] ?? '' ) );
        $email      = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
        $phone      = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
        $country    = sanitize_text_field( wp_unslash( $_POST['country'] ?? '' ) );
        $state      = sanitize_text_field( wp_unslash( $_POST['state'] ?? '' ) );
        $city       = sanitize_text_field( wp_unslash( $_POST['city'] ?? '' ) );
        $postcode   = sanitize_text_field( wp_unslash( $_POST['postcode'] ?? '' ) );
        $notes      = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );
        $gateway_id = sanitize_key( wp_unslash( $_POST['gateway'] ?? 'cod' ) );
        // phpcs:enable WordPress.Security.NonceVerification.Missing

        if ( '' === $first_name || '' === $last_name || ! is_email( $email ) || '' === $phone ) {
            $this->json_error( esc_html__( 'Please fill in all required guest details.', 'zamzam-hotel-booking' ), 400 );
        }

        $settings      = get_option( 'zamhb_settings', [] );
        $auto_approval = ! isset( $settings['booking-auto-approval'] ) || (bool) $settings['booking-auto-approval'];
        $gw_opts       = ( isset( $settings['payment-gateways'] ) && is_array( $settings['payment-gateways'] ) )
            ? $settings['payment-gateways']
            : [];
        $tax_rate      = isset( $gw_opts['native-checkout-tax-rate'] )
            ? (float) $gw_opts['native-checkout-tax-rate']
            : (float) ( $settings['native-checkout-tax-rate'] ?? 0 );

        $gw_manager = \Zamhb\Admin\InternalCheckout\PaymentPortals\Gateway_Manager::instance();
        $order_ref  = 'ZAMHB-' . wp_generate_password( 8, false, false );
        $currency   = Pricing::get_currency();

        $grand_total = 0.0;
        foreach ( $cart['items'] as $it ) {
            if ( is_array( $it ) ) {
                $grand_total += (float) ( $it['total_price'] ?? $it['subtotal_price'] ?? $it['price'] ?? 0 );
            }
        }
        if ( $tax_rate > 0 ) {
            $grand_total = round( $grand_total * ( 1 + $tax_rate / 100 ), 2 );
        }

        $gw_result = $gw_manager->process_payment( $gateway_id, $order_ref, $grand_total, $currency, $cart['items'] );
        if ( is_wp_error( $gw_result ) ) {
            $this->json_error( $gw_result->get_error_message(), 400 );
        }

        $booking_status = ( 'cod' === $gateway_id && $auto_approval )
            ? 'processing'
            : ( isset( $gw_result['status'] ) ? sanitize_key( $gw_result['status'] ) : 'pending' );

        $customer_meta = [
            'first_name' => $first_name,
            'last_name'  => $last_name,
            'email'      => $email,
            'phone'      => $phone,
            'country'    => $country,
            'state'      => $state,
            'city'       => $city,
            'postcode'   => $postcode,
            'notes'      => $notes,
        ];

        $booking_ids = [];
        foreach ( $cart['items'] as $item ) {
            if ( ! is_array( $item ) ) {
                continue;
            }
            $acc_id     = (int) ( $item['accomodation_id'] ?? 0 );
            $acc_title  = $acc_id ? get_the_title( $acc_id ) : __( 'Room Booking', 'zamzam-hotel-booking' );
            $start_date = sanitize_text_field( (string) ( $item['start_date'] ?? '' ) );
            $end_date   = sanitize_text_field( (string) ( $item['end_date'] ?? '' ) );
            $item_total = (float) ( $item['total_price'] ?? $item['subtotal_price'] ?? $item['price'] ?? 0 );
            if ( $tax_rate > 0 ) {
                $item_total = round( $item_total * ( 1 + $tax_rate / 100 ), 2 );
            }

            $post_id = wp_insert_post( [
                'post_type'   => 'zamhb_booking',
                'post_status' => 'publish',
                'post_title'  => trim( $acc_title . ' - ' . $first_name . ' ' . $last_name ),
            ], true );

            if ( is_wp_error( $post_id ) || ! $post_id ) {
                continue;
            }

            $booking_meta = [
                'booking_accomodation_id' => $acc_id,
                'booking_start_date'      => $start_date,
                'booking_end_date'        => $end_date,
                'booking_start_time'      => sanitize_text_field( (string) ( $item['start_time'] ?? '' ) ),
                'booking_end_time'        => sanitize_text_field( (string) ( $item['end_time'] ?? '' ) ),
                'room_quantity'           => (int) ( $item['room_quantity'] ?? 1 ),
                'adult_quantity'          => (int) ( $item['adult_quantity'] ?? 1 ),
                'children_quantity'       => (int) ( $item['children_quantity'] ?? 0 ),
                'extra_bed_quantity'      => (int) ( $item['extra_bed_quantity'] ?? 0 ),
                'night'                   => (int) ( $item['night'] ?? 1 ),
                'subtotal_price'          => (float) ( $item['subtotal_price'] ?? $item_total ),
                'total_price'             => $item_total,
                'total_paid'              => ( 'cod' === $gateway_id || 'bacs' === $gateway_id ) ? 0.0 : $item_total,
                'booking_status'          => $booking_status,
                'payment_gateway'         => $gateway_id,
                'order_ref'               => $order_ref,
                'booking_source'          => 'native_checkout',
                'extra_services'          => $item['extra_services'] ?? [],
                'extra_services_html'     => $item['extra_services_html'] ?? '',
            ];

            update_post_meta( $post_id, 'zamhb_booking_metaboxes', $booking_meta );
            update_post_meta( $post_id, 'zamhb_booking_customer_details_metaboxes', $customer_meta );
            update_post_meta( $post_id, '_zamhb_booking_end_date', $end_date );

            $booking_ids[] = (int) $post_id;
        }

        if ( empty( $booking_ids ) ) {
            $this->json_error( esc_html__( 'Failed to create booking. Please try again.', 'zamzam-hotel-booking' ), 500 );
        }

        $primary_id = $booking_ids[0];
        Helpers::clear_reservation();

        $redirect_url = add_query_arg( [ 'booking' => $primary_id ], Helpers::url() );

        wp_send_json_success( [
            'booking_id'   => $primary_id,
            'booking_ids'  => $booking_ids,
            'redirect_url' => esc_url_raw( $redirect_url ),
            'redirect'     => esc_url_raw( $redirect_url ),
        ] );
    }

    /**
     * AJAX: Release/reset the current reservation.
     */
    public function ajax_release_reservation() {
        if ( ! $this->authorize_request() ) {
            $this->json_error( esc_html__( 'Unauthorized.', 'zamzam-hotel-booking' ), 403 );
        }

        Helpers::clear_reservation();

        $this->json_success( [
            'released' => true,
        ] );
    }

    /**
     * AJAX: Recalculate cart totals.
     */
    public function ajax_recalculate() {
        if ( ! $this->authorize_request() ) {
            $this->json_error( esc_html__( 'Unauthorized.', 'zamzam-hotel-booking' ), 403 );
        }

        $cart = Helpers::get_cart();
        if ( ! is_array( $cart ) || empty( $cart['items'] ) ) {
            $this->json_error( esc_html__( 'No active reservation found.', 'zamzam-hotel-booking' ), 404 );
        }

        $total = 0.0;
        $items = [];

        foreach ( $cart['items'] as $key => $item ) {
            if ( ! is_array( $item ) ) {
                continue;
            }

            $price = (float) ( $item['price'] ?? 0 );
            $total += $price;

            $items[ $key ] = [
                'price'   => $price,
                'currency' => strtoupper( $item['currency'] ?? 'USD' ),
                'accomodation_id' => (int) ( $item['accomodation_id'] ?? 0 ),
            ];
        }

        $this->json_success( [
            'total'   => number_format( $total, 2 ),
            'items'   => $items,
            'cart'    => $cart,
        ] );
    }

    /**
     * AJAX: Remove an item from the reservation/cart.
     */
    public function ajax_remove_item() {
        if ( ! $this->authorize_request() ) {
            $this->json_error( esc_html__( 'Unauthorized.', 'zamzam-hotel-booking' ), 403 );
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified above.
        $item_key = sanitize_text_field( wp_unslash( $_POST['item_key'] ?? '' ) );

        if ( empty( $item_key ) ) {
            $this->json_error( esc_html__( 'Item key is required.', 'zamzam-hotel-booking' ), 400 );
        }

        $removed = Helpers::remove_item( $item_key );

        if ( null === $removed ) {
            $this->json_error( esc_html__( 'Item not found in reservation.', 'zamzam-hotel-booking' ), 404 );
        }

        $ctx = $this->build_checkout_context();

        $this->json_success( [
            'removed_item_key' => $item_key,
            'empty'            => empty( $ctx['items_view'] ),
            'pricing'          => $ctx['pricing'],
            'cart'             => Helpers::get_cart(),
        ] );
    }
}
