<?php
/**
 * Native Checkout Coupon Handler.
 *
 * Manages coupon usage tracking and validation during the native checkout flow.
 * Delegates to Zamhb\Admin\PostTypes\CouponCore for coupon post-type operations.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\ProcessingEngine
 */

namespace Zamhb\Admin\InternalCheckout\ProcessingEngine;

use Zamhb\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Checkout_Coupon
 *
 * Tracks coupon usage counts and applies coupons to cart items during checkout.
 */
class Checkout_Coupon {

    /**
     * Post meta key for coupon usage data.
     *
     * @var string
     */
    const META_KEY = 'zamhb_coupon_metaboxes';

    /**
     * Track coupon usage incrementally.
     *
     * @param  int    $post_id Coupon post ID.
     * @param  int    $count   Number to increment by.
     * @return bool True on success.
     */
    public static function set_usage_count( $post_id, $count = 1 ) {
        $post_id = (int) $post_id;
        $count   = (int) $count;

        if ( ! $post_id ) {
            return false;
        }

        $meta = get_post_meta( $post_id, self::META_KEY, true );
        if ( ! is_array( $meta ) ) {
            $meta = [];
        }

        $meta['usage_count'] = isset( $meta['usage_count'] ) ? (int) $meta['usage_count'] + $count : $count;
        $meta['used_by']     = isset( $meta['used_by'] ) ? (int) $meta['used_by'] + $count : $count;

        return update_post_meta( $post_id, self::META_KEY, $meta );
    }

    /**
     * Get coupon usage count.
     *
     * @param  int $post_id Coupon post ID.
     * @return int
     */
    public static function get_usage_count( $post_id ) {
        $post_id = (int) $post_id;

        if ( ! $post_id ) {
            return 0;
        }

        $meta = get_post_meta( $post_id, self::META_KEY, true );
        return is_array( $meta ) && isset( $meta['usage_count'] ) ? (int) $meta['usage_count'] : 0;
    }

    /**
     * Validate and apply coupon code against cart items via CouponCore.
     *
     * @param  string $coupon_code Coupon code string.
     * @param  array  $items       Cart items array.
     * @return array|\WP_Error Validated result, or WP_Error on failure.
     */
    public static function apply_to_cart( $coupon_code, array $items ) {
        $plugin = \Zamhb\Plugin::instance();
        $coupon_core = $plugin->get_coupon_core();

        if ( ! $coupon_core ) {
            return new \WP_Error(
                'zamhb_coupon_core_missing',
                esc_html__( 'Coupon system unavailable.', 'zamzam-hotel-booking' ),
                [ 'status' => 500 ]
            );
        }

        return $coupon_core->apply_to_cart( $coupon_code, $items );
    }
}
