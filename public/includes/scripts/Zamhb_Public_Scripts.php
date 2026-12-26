<?php
/**
 * Front-end assets OOP refactor.
 *
 * @package Zamhb\Public\Scripts
 */

namespace Zamhb\Public\Scripts;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Class Zamhb_Public_Scripts
 *
 * Handles front-end asset registration, enqueuing, and localization.
 * All functionality previously in the procedural plugin-scripts.php.
 *
 * @since 1.0.0
 */
class Zamhb_Public_Scripts {

    /**
     * Whether assets have been enqueued this request.
     *
     * @var bool
     */
    private static $enqueued = false;

    /**
     * Register all front-end assets.
     *
     * Runs immediately on `init` priority 5 if `init` has not yet fired,
     * or right away if `init` already passed.
     *
     * @since 1.0.0
     */
    public static function register() {
        if ( did_action( 'init' ) ) {
            self::register_frontend_assets();
        } else {
            add_action( 'init', [ __CLASS__, 'register_frontend_assets' ], 5 );
        }

        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_styles' ], 999 );
        add_filter( 'do_shortcode_tag', [ __CLASS__, 'enqueue_assets_for_shortcode' ], 10, 2 );
        add_filter( 'render_block', [ __CLASS__, 'enqueue_assets_for_block' ], 10, 2 );
        add_action( 'elementor/frontend/widget/before_render', [ __CLASS__, 'enqueue_assets_for_elementor_widget' ] );
    }

    /**
     * Register all front-end styles and scripts.
     *
     * @since 1.0.0
     */
    public static function register_frontend_assets() {
        $css_version = filemtime( ZAMHB_PATH . 'public/assets/css/public.css' );

        wp_register_style( 'zamhb-daterangepicker-style', ZAMHB_URL . 'public/assets/css/date-range-picker.css', array(), $css_version );
        wp_register_style( 'zamhb-style', ZAMHB_URL . 'public/assets/css/public.css', array(), $css_version );

        $widgets_css_ver = file_exists( ZAMHB_PATH . 'public/assets/css/widgets.css' ) ? filemtime( ZAMHB_PATH . 'public/assets/css/widgets.css' ) : $css_version;
        wp_register_style( 'zamhb-widgets-style', ZAMHB_URL . 'public/assets/css/widgets.css', array( 'zamhb-style' ), $widgets_css_ver );

        $widget_styles_ver = file_exists( ZAMHB_PATH . 'public/assets/css/widget-styles.css' ) ? filemtime( ZAMHB_PATH . 'public/assets/css/widget-styles.css' ) : $css_version;
        wp_register_style( 'zamhb-widget-styles', ZAMHB_URL . 'public/assets/css/widget-styles.css', array( 'zamhb-style' ), $widget_styles_ver );

        wp_add_inline_style( 'zamhb-style', '.zamhb-date-field{position:relative;display:block;width:100%}.zamhb-date-field .zamhb-date-machine{color:transparent;-webkit-text-fill-color:transparent;caret-color:transparent}.zamhb-date-field .zamhb-date-machine::selection{background:transparent}.zamhb-date-field .zamhb-date-display{position:absolute;top:0;left:0;width:100%;height:100%;margin:0;pointer-events:none;background:transparent;border-color:transparent;box-shadow:none}.daterangepicker td.active.start-date{pointer-events:none;cursor:not-allowed}' );
        wp_register_style( 'zamhb-fontawesome-style', ZAMHB_URL . 'public/assets/css/fontawesome.all.min.css', array(), '7.2.0', 'all' );
        wp_register_style( 'swiper', ZAMHB_URL . 'public/assets/css/swiper-bundle.min.css', array(), '12.1.4', 'all' );

        wp_register_script( 'zamhb-date-range-picker-js', ZAMHB_URL . 'public/assets/js/date-range-picker.js', array( 'jquery' ), '3.1', true );
        wp_register_script( 'zamhb-swiper', ZAMHB_URL . 'public/assets/js/swiper-bundle.min.js', array(), '12.1.4', true );
        wp_register_script( 'zamhb-swiper-init', ZAMHB_URL . 'public/assets/js/swiper-init.js', array( 'zamhb-swiper' ), ZAMHB_VERSION, true );
        wp_register_script( 'zamhb-public-script', ZAMHB_URL . 'public/assets/js/public.js', array(), ZAMHB_VERSION, true );
        $booking_js_ver = file_exists( ZAMHB_PATH . 'public/assets/js/booking.js' ) ? filemtime( ZAMHB_PATH . 'public/assets/js/booking.js' ) : ZAMHB_VERSION;
        wp_register_script( 'zamhb-booking-script', ZAMHB_URL . 'public/assets/js/booking.js', array(), $booking_js_ver, true );
    }

    /**
     * Enqueue front-end styles on every front-end page.
     *
     * @since 1.0.0
     */
    public static function enqueue_styles() {
        self::enqueue_frontend_styles();

        if ( self::page_needs_frontend_assets() ) {
            self::enqueue_frontend_assets();
        }
    }

    /**
     * Whether the current page is known to show plugin output.
     *
     * @since 1.0.0
     * @return bool
     */
    public static function page_needs_frontend_assets() {
        $force = apply_filters( 'zamhb_load_frontend_assets', null );
        if ( null !== $force ) {
            return (bool) $force;
        }

       
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( isset( $_GET['elementor-preview'] ) || ( function_exists( 'bricks_is_builder' ) && bricks_is_builder() ) ) {
            return true;
        }

        if ( is_singular( 'zamhb_accomodation' ) || is_post_type_archive( 'zamhb_accomodation' ) || is_tax( get_object_taxonomies( 'zamhb_accomodation' ) ) ) {
            return true;
        }

  
        if ( ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) ) {
            return true;
        }

        if ( ! is_singular() ) {
            return self::elementor_locations_use_plugin();
        }

        $post_id = get_queried_object_id();

        
        $settings = get_option( 'zamhb_settings', array() );
        $pages    = array_filter( array_map( 'absint', array(
            $settings['archive-page'] ?? 0,
            $settings['search-result-page'] ?? 0,
            $settings['account-page'] ?? 0,
        ) ) );
        if ( $pages && in_array( (int) \Zamhb\Admin\Classes\ZAMHB_Helper::get_main_post_id_for_translated( $post_id ), $pages, true ) ) {
            return true;
        }

        if ( self::content_uses_plugin( $post_id ) ) {
            return true;
        }

        return self::elementor_locations_use_plugin();
    }

    /**
     * Whether a post's content, Elementor data or Bricks data contains one of
     * our shortcodes, blocks or widgets.
     *
     * @since 1.0.0
     * @param int $post_id
     * @return bool
     */
    public static function content_uses_plugin( $post_id ) {
        $content = (string) get_post_field( 'post_content', $post_id );
        if ( false !== strpos( $content, '[zamhb_' ) || false !== strpos( $content, '<!-- wp:zamhb/' ) ) {
            return true;
        }

        $elementor = get_post_meta( $post_id, '_elementor_data', true );
        if ( is_string( $elementor ) && false !== strpos( $elementor, '"widgetType":"zamhb' ) ) {
            return true;
        }

        foreach ( array( '_bricks_page_content_2', '_bricks_page_header_2', '_bricks_page_footer_2' ) as $bricks_key ) {
            $bricks = get_post_meta( $post_id, $bricks_key, true );
            if ( ! empty( $bricks ) && false !== strpos( maybe_serialize( $bricks ), 'zamhb' ) ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Elementor Pro theme-builder header/footer holding one of our widgets.
     *
     * @since 1.0.0
     * @return bool
     */
    public static function elementor_locations_use_plugin() {
        if ( ! class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
            return false;
        }
        try {
            $conditions = \ElementorPro\Modules\ThemeBuilder\Module::instance()->get_conditions_manager();
            foreach ( array( 'header', 'footer' ) as $location ) {
                foreach ( (array) $conditions->get_documents_for_location( $location ) as $document_id => $document ) {
                    if ( self::content_uses_plugin( (int) $document_id ) ) {
                        return true;
                    }
                }
            }
        } catch ( \Throwable $e ) {
            return false;
        }
        return false;
    }

    /**
     * Enqueue assets when a zamhb shortcode renders.
     *
     * @since 1.0.0
     * @param string $output Shortcode output.
     * @param string $tag    Shortcode tag.
     * @return string
     */
    public static function enqueue_assets_for_shortcode( $output, $tag ) {
        if ( 0 === strpos( (string) $tag, 'zamhb_' ) ) {
            self::enqueue_frontend_assets();
        }
        return $output;
    }

    /**
     * Enqueue assets when a zamhb block renders.
     *
     * @since 1.0.0
     * @param string $block_content Block content.
     * @param array  $block         Block parsed attributes.
     * @return string
     */
    public static function enqueue_assets_for_block( $block_content, $block ) {
        if ( ! empty( $block['blockName'] ) && 0 === strpos( $block['blockName'], 'zamhb/' ) ) {
            self::enqueue_frontend_assets();
        }
        return $block_content;
    }

    /**
     * Enqueue assets when an Elementor zamhb widget renders.
     *
     * @since 1.0.0
     * @param \Elementor\Widget_Base $widget Widget instance.
     */
    public static function enqueue_assets_for_elementor_widget( $widget ) {
        if ( is_object( $widget ) && method_exists( $widget, 'get_name' ) && 0 === strpos( (string) $widget->get_name(), 'zamhb' ) ) {
            self::enqueue_frontend_assets();
        }
    }

    /**
     * Front-end styles, on every front-end page.
     *
     * @since 1.0.0
     */
    public static function enqueue_frontend_styles() {
        if ( is_admin() ) {
            return;
        }
        wp_enqueue_style( 'dashicons' );
        wp_enqueue_style( 'zamhb-daterangepicker-style' );
        wp_enqueue_style( 'zamhb-style' );
        wp_enqueue_style( 'zamhb-widgets-style' );
        wp_enqueue_style( 'zamhb-widget-styles' );
        wp_enqueue_style( 'zamhb-fontawesome-style' );
        wp_enqueue_style( 'swiper' );
    }

    /**
     * Enqueue the front-end assets and their script data.
     * Safe to call more than once and from inside a render callback.
     *
     * @since 1.0.0
     */
    public static function enqueue_frontend_assets() {
        if ( self::$enqueued || is_admin() ) {
            return;
        }
        self::$enqueued = true;

        if ( ! wp_script_is( 'zamhb-booking-script', 'registered' ) ) {
            self::register_frontend_assets();
        }

        self::enqueue_frontend_styles();
        wp_enqueue_script( 'jquery' );
        wp_enqueue_script( 'moment' );
        wp_enqueue_script( 'zamhb-date-range-picker-js' );
        wp_enqueue_script( 'zamhb-swiper' );
        wp_enqueue_script( 'zamhb-swiper-init' );
        wp_enqueue_script( 'zamhb-public-script' );
        wp_enqueue_script( 'zamhb-booking-script' );

        $locale = get_locale();
        $zamhb_settings = get_option( 'zamhb_settings' );
        $apply_text_default = isset( $zamhb_settings['string_apply'] ) && ! empty( $zamhb_settings['string_apply'] ) ? $zamhb_settings['string_apply'] : '';
        $cancel_text_default = isset( $zamhb_settings['string_cancel'] ) && ! empty( $zamhb_settings['string_cancel'] ) ? $zamhb_settings['string_cancel'] : '';

        
        \Zamhb\Admin\Classes\ZAMHB_Helper::zamhb_set_accomodation_localize( is_singular() ? get_queried_object_id() : null );

        
        $zamhb_notice_msg = ! empty( $zamhb_settings['cart-blocking-notice-msg'] )
            ? esc_html( $zamhb_settings['cart-blocking-notice-msg'] )
            : esc_html__( 'Your reservation is held for', 'zamzam-hotel-booking' );
        wp_localize_script( 'zamhb-booking-script', 'zamhb_cart_notice', [
            'enabled' => ! empty( $zamhb_settings['cart-blocking-switcher'] ) ? '1' : '0',
            'msg'     => $zamhb_notice_msg,
        ] );

        wp_localize_script( 'zamhb-public-script', 'zamhb_rest', [
            'root'  => esc_url( rest_url() ),
            'nonce' => wp_create_nonce( 'wp_rest' ),
        ] );

        $zamhb_settings_arr = is_array( $zamhb_settings ) ? $zamhb_settings : [];
        $zamhb_nonce_action = \Zamhb\Admin\Classes\ZAMHB_Helper::generate_secure_nonce_action( 'zamhb_global_nonce_action' );
        $zamhb_core         = new \Zamhb\Admin\Classes\CoreEngine();
        $zamhb_current_id   = is_singular( 'zamhb_accomodation' ) ? get_queried_object_id() : 0;
        $zamhb_current_meta = $zamhb_current_id ? get_post_meta( $zamhb_current_id, 'zamhb_accomodation_metaboxes', true ) : [];

        wp_localize_script( 'zamhb-booking-script', 'zamhb_ajax', [
            'ajaxurl'                     => admin_url( 'admin-ajax.php' ),
            'is_admin'                    => is_admin(),
            'nonce'                       => wp_create_nonce( $zamhb_nonce_action ),
            'pluginURL'                   => ZAMHB_URL,
            'siteTimezone'                => wp_timezone_string(),
            'siteToday'                   => \Zamhb\Admin\Classes\ZAMHB_Helper::zamhb_today(),
            'direct_booking'              => ! empty( $zamhb_settings_arr['direct-booking'] ),
            'cart_blocking_enabled'       => ! empty( $zamhb_settings_arr['cart-blocking-switcher'] ),
            'calendar_start_date_buffer'  => (int) ( $zamhb_settings_arr['calendar_start_date_buffer'] ?? 0 ),
            'booking_capacity_count_show' => true,
            'requiredMinNights'           => 1,
            'requiredMaxNights'           => 999,
            'checkInDayErrorMsg'          => $zamhb_settings_arr['string_check_in_day_error_msg'] ?? __( 'Check-in is only permitted on:', 'zamzam-hotel-booking' ),
            'wooCartUrl'                  => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
            'wooCheckoutUrl'              => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
            'currency'                    => [
                'symbol'   => $zamhb_core->get_zamhb_currency_symbol(),
                'position' => $zamhb_core->get_zamhb_currency_position(),
            ],
            'currentAccomodationMeta'     => is_array( $zamhb_current_meta ) ? $zamhb_current_meta : [],
            'booking_capacities'          => [
                'min_adult'    => (int) ( $zamhb_settings_arr['booking-min-adult-capacity'] ?? 1 ),
                'min_children' => (int) ( $zamhb_settings_arr['booking-min-children-capacity'] ?? 0 ),
            ],
            'search_capacities'           => [
                'min_adult'    => (int) ( $zamhb_settings_arr['min-adult-capacity'] ?? 1 ),
                'max_adult'    => (int) ( $zamhb_settings_arr['adult-capacity'] ?? 10 ),
                'min_children' => (int) ( $zamhb_settings_arr['min-children-capacity'] ?? 0 ),
                'max_children' => (int) ( $zamhb_settings_arr['children-capacity'] ?? 10 ),
            ],
            'translations'                => [
                'minimumCapacity'          => __( 'Minimum capacity reached.', 'zamzam-hotel-booking' ),
                'maximumCapacity'          => __( 'Maximum capacity reached.', 'zamzam-hotel-booking' ),
                'minNightsErrorMsgAvCal'   => __( 'Required Minimum Nights: ', 'zamzam-hotel-booking' ),
                'maxNightsErrorMsgAvCal'   => __( 'Required Maximum Nights: ', 'zamzam-hotel-booking' ),
                'unavailableRangeErrorMsg' => __( 'Those dates are not available.', 'zamzam-hotel-booking' ),
            ],
            'admin_translations'          => [],
        ] );

       
        $zamhb_moment_format = \Zamhb\Admin\Classes\ZAMHB_Helper::zamhb_date_format_to_moment( get_option( 'date_format', 'F j, Y' ) );

       
        $zamhb_tz = wp_timezone();

        $zamhb_months = array();
        for ( $m = 1; $m <= 12; $m++ ) {
            $zamhb_month_sample = new \DateTime( sprintf( '2025-%02d-15 12:00:00', $m ), $zamhb_tz );
            $zamhb_months[] = wp_date( 'F', $zamhb_month_sample->getTimestamp() );
        }

        $zamhb_weekdays_short = array();
        $zamhb_weekday_sample = new \DateTime( '2025-01-05 12:00:00', $zamhb_tz ); // a Sunday
        for ( $d = 0; $d < 7; $d++ ) {
            $zamhb_weekdays_short[] = wp_date( 'D', $zamhb_weekday_sample->getTimestamp() );
            $zamhb_weekday_sample->modify( '+1 day' );
        }

        $zamhb_months_short = array();
        for ( $m = 1; $m <= 12; $m++ ) {
            $zamhb_month_sample = new \DateTime( sprintf( '2025-%02d-15 12:00:00', $m ), $zamhb_tz );
            $zamhb_months_short[] = wp_date( 'M', $zamhb_month_sample->getTimestamp() );
        }

      
        $translations = [
            'displayFormat'     => $zamhb_moment_format,
            'locale'            => str_replace( '_', '-', strtolower( $locale ) ),
            'months'            => $zamhb_months,
            'monthsShort'       => $zamhb_months_short,
            'weekdaysShort'     => $zamhb_weekdays_short,
            'applyLabel'        => ! empty( $apply_text_default ) ? self::zamhb_get_translated_string( $apply_text_default ) : __( 'Apply', 'zamzam-hotel-booking' ),
            'cancelLabel'       => ! empty( $cancel_text_default ) ? self::zamhb_get_translated_string( $cancel_text_default ) : __( 'Cancel', 'zamzam-hotel-booking' ),
            'BookedTooltip'     => __( 'Already Booked!', 'zamzam-hotel-booking' ),
            'holidayTooltip'    => __( 'This is Holiday!', 'zamzam-hotel-booking' ),
            'fromLabel'         => __( 'From', 'zamzam-hotel-booking' ),
            'toLabel'           => __( 'To', 'zamzam-hotel-booking' ),
            'customRangeLabel'  => __( 'Custom Range', 'zamzam-hotel-booking' ),
            'weekLabel'         => __( 'W', 'zamzam-hotel-booking' ),
            'firstDay'          => get_option( 'start_of_week' ),
            'currentLocale'     => $locale,
        ];

        wp_localize_script( 'zamhb-date-range-picker-js', 'zamhb_daterangepicker_i18n', $translations );
    }

    /**
     * Get a translated string for date picker labels.
     *
     * @since 1.0.0
     * @param string $string The raw string to translate.
     * @return string
     */
    public static function zamhb_get_translated_string( $string ) {
        return \Zamhb\Admin\Settings\Zamhb_Admin_Settings::zamhb_get_translated_string( $string );
    }

    /**
     * Hand a slider's Swiper options to public/assets/js/swiper-init.js
     * through a hidden data attribute.
     *
     * @since 1.0.0
     * @param string $selector CSS selector of the .swiper element to start.
     * @param array  $options  Swiper options.
     */
    public static function zamhb_print_swiper_config( $selector, $options ) {
        if ( ! wp_script_is( 'zamhb-swiper-init', 'registered' ) ) {
            self::register_frontend_assets();
        }
        wp_enqueue_script( 'zamhb-swiper-init' );

        printf(
            '<div class="zamhb-swiper-config" hidden data-zamhb-swiper="%s"></div>',
            esc_attr( wp_json_encode( array( 'selector' => $selector, 'options' => $options ) ) )
        );
    }
}


// phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
if ( ! class_exists( 'ZAMHB_Public_Scripts' ) ) {
    class_alias( 'Zamhb\Public\Scripts\Zamhb_Public_Scripts', 'ZAMHB_Public_Scripts' );
}


if ( ! function_exists( 'zamhb_print_swiper_config' ) ) {
    function zamhb_print_swiper_config( $selector, $options ) {
        \Zamhb\Public\Scripts\Zamhb_Public_Scripts::zamhb_print_swiper_config( $selector, $options );
    }
}
