<?php
/**
 * Native Checkout Pricing Calculator.
 *
 * Calculates cart totals and per-item pricing during native checkout.
 * Supports per-item price extraction and cart-level total aggregation.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\ProcessingEngine
 */

namespace Zamhb\Admin\InternalCheckout\ProcessingEngine;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Pricing
 *
 * Static utility for checkout pricing calculations.
 */
class Pricing {

    /**
     * Calculate cart total from canonical cart array.
     *
     * @param  array $cart Cart array from Helpers::get_cart().
     * @return float Total amount.
     */
    public static function calculate_cart( array $cart ) {
        if ( empty( $cart['items'] ) || ! is_array( $cart['items'] ) ) {
            return 0.0;
        }

        $total = 0.0;
        foreach ( $cart['items'] as $item ) {
            if ( is_array( $item ) && isset( $item['price'] ) ) {
                $total += (float) $item['price'];
            }
        }

        return (float) number_format( $total, 2, '.', '' );
    }

    /**
     * Calculate total for a single item array.
     *
     * @param  array $item Item payload.
     * @return float
     */
    public static function calculate( array $item ) {
        if ( ! is_array( $item ) ) {
            return 0.0;
        }

        return (float) number_format( (float) ( $item['price'] ?? 0 ), 2, '.', '' );
    }

    /**
     * Calculate item price with optional quantity multiplier.
     *
     * @param  array  $item    Item payload.
     * @param  int    $quantity Quantity multiplier.
     * @return float Total for this line item.
     */
    public static function calculate_line_item( array $item, $quantity = 1 ) {
        if ( ! is_array( $item ) ) {
            return 0.0;
        }

        $price    = (float) ( $item['price'] ?? 0 );
        $quantity = (int) $quantity;

        return (float) number_format( $price * $quantity, 2, '.', '' );
    }

    /**
     * Get currency setting for checkout.
     *
     * @return string Currency code, defaults to 'USD'.
     */
    public static function get_currency() {
        $settings = get_option( 'zamhb_settings', [] );
        return isset( $settings['currency'] ) ? strtoupper( (string) $settings['currency'] ) : 'USD';
    }
}
