<?php
/**
 * Plugin Name: Zamzam Hotel Booking
 * Description: A complete hotel booking solution for WordPress.
 * Plugin URI:  https://github.com/zamzamcoders/zamzam-hotel-booking
 * Author:      ZamZamcoders
 * Author URI:  https://profiles.wordpress.org/zamzamcoders/
 * Version:     1.0.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: zamzam-hotel-booking
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'ZAMHB_VERSION',     '1.0.0' );
define( 'ZAMHB_FILE',        __FILE__ );
define( 'ZAMHB_PATH',        plugin_dir_path( __FILE__ ) );
define( 'ZAMHB_URL',         plugin_dir_url( __FILE__ ) );
define( 'ZAMHB_PLUGIN_BASE', plugin_basename( __FILE__ ) );

if ( file_exists( ZAMHB_PATH . 'vendor/autoload.php' ) ) {
    require_once ZAMHB_PATH . 'vendor/autoload.php';
}

require_once ZAMHB_PATH . 'admin/includes/activation.php';
require_once ZAMHB_PATH . 'public/includes/widgets/widgets.php';

register_activation_hook( ZAMHB_FILE, [ \Zamhb\Admin\Installer\Zamhb_Admin_Installer::class, 'activate' ] );
register_deactivation_hook( ZAMHB_FILE, [ \Zamhb\Admin\Installer\Zamhb_Admin_Installer::class, 'deactivate' ] );

add_action( 'plugins_loaded', function () {
    if ( class_exists( 'Zamhb\Plugin' ) ) {
        \Zamhb\Plugin::instance();
    }
}, 12 );
