<?php
namespace Zamhb\Public\Widgets;

/**
 * Elementor Extension
 *
 * @package Zamzam Hotel Booking
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Main Elementor_Extension Class
 *
 * The main class that initiates and runs the plugin.
 *
 * @since 1.0.0
 */
final class Elementor_Extension {

    /**
     * Plugin Version
     *
     * @since 1.0.0
     *
     * @var string The plugin version.
     */
    const VERSION = '1.0.0';

    /**
     * Minimum Elementor Version
     *
     * @since 1.0.0
     *
     * @var string Minimum Elementor version required to run the plugin.
     */
    const MINIMUM_ELEMENTOR_VERSION = '2.0.0';

    /**
     * Minimum PHP Version
     *
     * @since 1.0.0
     *
     * @var string Minimum PHP version required to run the plugin.
     */
    const MINIMUM_PHP_VERSION = '7.0';

    /**
     * Instance
     *
     * @since 1.0.0
     *
     * @access private
     * @static
     *
     * @var Zamhb_Elementor_Extension The single instance of the class.
     */
    private static $_instance = null;

    /**
     * Instance
     *
     * Ensures only one instance of the class is loaded or can be loaded.
     *
     * @since 1.0.0
     *
     * @access public
     * @static
     *
     * @return Zamhb_Elementor_Extension An instance of the class.
     */
    public static function instance() {

        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;

    }

    /**
     * Constructor
     *
     * @since 1.0.0
     *
     * @access public
     */
    public function __construct() {

        add_action( 'elementor/widgets/register', [ $this, 'init_widgets' ] );
        add_action( 'elementor/elements/categories_registered', [ $this, 'add_elementor_widget_categories' ] );

    }

    public function add_elementor_widget_categories( $elements_manager ) {

        $elements_manager->add_category(
            'zamhb_category',
            [
                'title' => esc_html__('Zamzam Hotel Booking', 'zamzam-hotel-booking' ),
                'icon' => esc_attr('fa fa-smile-o'),
            ]
        );
    }

    public function init_widgets() {

        // Load helper class first
        require_once( __DIR__ . '/class-widget-helper.php' );

        // Search Form
        require_once( __DIR__ . '/zamhb-search-form/zamhb-search-form.php' );
        \Elementor\Plugin::instance()->widgets_manager->register( new \Zamhb_Search_Widget() );

        // Booking Form
        require_once( __DIR__ . '/zamhb-booking-form/zamhb-booking-form.php' );
        \Elementor\Plugin::instance()->widgets_manager->register( new \Zamhb_Booking_Form_Widget() );

        // Availability Calendar
        require_once( __DIR__ . '/zamhb-availability-calendar/zamhb-availability-calendar.php' );
        \Elementor\Plugin::instance()->widgets_manager->register( new \Zamhb_Availability_Calendar_Widget() );

        // Accommodation Grid
        require_once( __DIR__ . '/zamhb-accomodation-grid/zamhb-accomodation-grid.php' );
        \Elementor\Plugin::instance()->widgets_manager->register( new \Zamhb_Room_Grid_Widget() );

        // Accommodation Slider
        require_once( __DIR__ . '/zamhb-accomodation-slider/zamhb-accomodation-slider.php' );
        \Elementor\Plugin::instance()->widgets_manager->register( new \Zamhb_Room_Slider_Widget() );

    }
}
Elementor_Extension::instance();

// Backward compatibility class alias.
if ( ! class_exists( 'Zamhb_Elementor_Extension' ) ) {
    class_alias( 'Zamhb\Public\Widgets\Elementor_Extension', 'Zamhb_Elementor_Extension' );
}
