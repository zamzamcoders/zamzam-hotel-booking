<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Include refactored admin files / classes
require_once __DIR__ . '/../BookingRules/booking-rules.php';
require_once __DIR__ . '/admin-settings.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/classes/HotelHelper.php';
require_once __DIR__ . '/classes/BookingCalendar.php';
require_once __DIR__ . '/classes/BookingCalendarAjax.php';
require_once __DIR__ . '/classes/CoreEngine.php';
require_once __DIR__ . '/classes/BookingIndex.php';
require_once __DIR__ . '/classes/BookingManager.php';
require_once __DIR__ . '/classes/AdminBooking.php';
require_once __DIR__ . '/classes/WcBookingRepair.php';
require_once __DIR__ . '/classes/MetaboxSettings.php';
require_once __DIR__ . '/../../class.session-manager.php';
require_once __DIR__ . '/classes/CouponManager.php';
require_once __DIR__ . '/classes/SearchEngine.php';
require_once __DIR__ . '/classes/TemplateLoader.php';
require_once __DIR__ . '/CptManagement/init.php';
require_once __DIR__ . '/shortcodes.php';
require_once __DIR__ . '/classes/AdminView.php';
require_once __DIR__ . '/plugin-scripts.php';
require_once __DIR__ . '/InternalCheckout/CheckoutLoader.php';
require_once __DIR__ . '/woocommerce-filters.php';

// Initialize static classes where registration hook is needed
if ( class_exists( 'Zamhb\Admin\Settings\Zamhb_Admin_Settings' ) ) {
    Zamhb\Admin\Settings\Zamhb_Admin_Settings::register();
}
if ( class_exists( 'Zamhb\Admin\Shortcodes\Zamhb_Admin_Shortcodes' ) ) {
    Zamhb\Admin\Shortcodes\Zamhb_Admin_Shortcodes::register();
}
if ( class_exists( 'Zamhb\Admin\Scripts\Zamhb_Admin_Scripts' ) ) {
    Zamhb\Admin\Scripts\Zamhb_Admin_Scripts::register();
}
if ( class_exists( 'Zamhb\Admin\Installer\Zamhb_Admin_Installer' ) ) {
    Zamhb\Admin\Installer\Zamhb_Admin_Installer::register();
}
if ( class_exists( 'Zamhb\Admin\Integrations\WooCommerce\Zamhb_WooCommerce_Filters' ) ) {
    Zamhb\Admin\Integrations\WooCommerce\Zamhb_WooCommerce_Filters::register();
}
