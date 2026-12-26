<?php
/**
 * Abstract Payment Gateway.
 *
 * Base class for all native checkout payment gateways.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\PaymentPortals
 */

namespace Zamhb\Admin\InternalCheckout\PaymentPortals;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Abstract Class Abstract_Gateway
 *
 * Defines the contract for payment gateway integration.
 */
abstract class Abstract_Gateway {

    /**
     * Gateway ID.
     *
     * @var string
     */
    protected $id = '';

    /**
     * Gateway title.
     *
     * @var string
     */
    protected $title = '';

    /**
     * Gateway description.
     *
     * @var string
     */
    protected $description = '';

    /**
     * Return gateway ID.
     *
     * @return string
     */
    public function get_id() {
        return $this->id;
    }

    /**
     * Return gateway title.
     *
     * @return string
     */
    public function get_title() {
        return $this->title;
    }

    /**
     * Return gateway description.
     *
     * @return string
     */
    public function get_description() {
        return $this->description;
    }

    /**
     * Optional HTML instructions rendered on the thank-you screen.
     *
     * @param  int[] $booking_ids Completed booking IDs.
     * @return string
     */
    public function get_instructions_html( array $booking_ids = [] ) {
        return '';
    }

    /**
     * Process a payment order.
     *
     * @param  string $order_id Order identifier.
     * @param  float  $amount   Amount to charge.
     * @param  string $currency Currency code.
     * @param  array  $items    Cart items.
     * @return array|\WP_Error Payment result, or WP_Error on failure.
     */
    abstract public function process_payment( $order_id, $amount, $currency, array $items );
}
