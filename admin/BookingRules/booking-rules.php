<?php
/**
 * Booking Rules — minimum / maximum nights and allowed check-in day.
 *
 * @package Zamhb\Admin\BookingRules
 */

namespace Zamhb\Admin\BookingRules;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

require_once __DIR__ . '/includes/class.booking-rules.php';
require_once __DIR__ . '/includes/class.admin-settings.php';
require_once __DIR__ . '/includes/class.filters.php';

/**
 * Kept for backwards compatibility — third party code has been able to call this since
 * the min max add-on was bundled.
 */
if ( ! function_exists( 'zamhb_is_min_max_addon_active' ) ) {
	function zamhb_is_min_max_addon_active() {
		return ! \Zamhb\Admin\BookingRules\Booking_Rules::owns_nights();
	}
}
