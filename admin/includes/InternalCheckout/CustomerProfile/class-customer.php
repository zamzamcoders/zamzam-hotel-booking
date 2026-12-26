<?php
/**
 * Customer Data Model.
 *
 * Represents a customer entity with booking-related data.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\CustomerProfile
 */

namespace Zamhb\Admin\InternalCheckout\CustomerProfile;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Customer
 *
 * Simple data object for customer information.
 */
class Customer {

    /**
     * User meta key storing a pending email-change request.
     */
    const META_PENDING_EMAIL = '_zamhb_pending_email';

    /**
     * @var int User ID
     */
    public $user_id = 0;

    /**
     * @var string First name
     */
    public $first_name = '';

    /**
     * @var string Last name
     */
    public $last_name = '';

    /**
     * @var string Email
     */
    public $email = '';

    /**
     * @var string Phone
     */
    public $phone = '';

    /**
     * @var string Address
     */
    public $address = '';

    /**
     * @var string City
     */
    public $city = '';

    /**
     * @var string Country
     */
    public $country = '';

    /**
     * Constructor.
     *
     * @param  int   $user_id
     * @param  array $data
     */
    public function __construct( $user_id = 0, array $data = [] ) {
        $this->user_id    = (int) $user_id;
        $this->first_name = isset( $data['first_name'] ) ? sanitize_text_field( $data['first_name'] ) : '';
        $this->last_name  = isset( $data['last_name'] ) ? sanitize_text_field( $data['last_name'] ) : '';
        $this->email      = isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '';
        $this->phone      = isset( $data['phone'] ) ? sanitize_text_field( $data['phone'] ) : '';
        $this->address    = isset( $data['address'] ) ? sanitize_text_field( $data['address'] ) : '';
        $this->city       = isset( $data['city'] ) ? sanitize_text_field( $data['city'] ) : '';
        $this->country    = isset( $data['country'] ) ? sanitize_text_field( $data['country'] ) : '';
    }

    /**
     * Create a Customer from a WordPress user ID.
     *
     * @param  int $user_id
     * @return Customer
     */
    public static function from_user( $user_id ) {
        $user_id = (int) $user_id;
        if ( ! $user_id ) {
            return new self();
        }

        $user = get_userdata( $user_id );
        if ( ! $user ) {
            return new self( $user_id );
        }

        return new self( $user_id, [
            'first_name' => $user->first_name,
            'last_name'  => $user->last_name,
            'email'      => $user->user_email,
            'phone'      => get_user_meta( $user_id, 'billing_phone', true ),
            'address'    => get_user_meta( $user_id, 'billing_address_1', true ),
            'city'       => get_user_meta( $user_id, 'billing_city', true ),
            'country'    => get_user_meta( $user_id, 'billing_country', true ),
        ] );
    }

    /**
     * Get full name.
     *
     * @return string
     */
    public function get_full_name() {
        return trim( $this->first_name . ' ' . $this->last_name );
    }

    /**
     * Check if customer has valid data.
     *
     * @return bool
     */
    public function is_valid() {
        return $this->user_id > 0 && is_email( $this->email );
    }

    /**
     * Get booking post IDs belonging to a WordPress user (by author or email match).
     *
     * @param  \WP_User|int $user
     * @return int[]
     */
    public function get_user_booking_ids( $user ) {
        $wp_user = $user instanceof \WP_User ? $user : get_userdata( (int) $user );
        if ( ! $wp_user || ! $wp_user->ID ) {
            return [];
        }

        $all = get_posts( [
            'post_type'      => 'zamhb_booking',
            'post_status'    => [ 'publish', 'pending', 'on-hold', 'processing', 'completed', 'cancelled', 'refunded' ],
            'posts_per_page' => 200,
            'orderby'        => 'ID',
            'order'          => 'DESC',
            'fields'         => 'ids',
        ] );

        $matched    = [];
        $user_email = strtolower( trim( (string) $wp_user->user_email ) );

        foreach ( $all as $bid ) {
            $post = get_post( $bid );
            if ( ! $post ) {
                continue;
            }
            if ( (int) $post->post_author === (int) $wp_user->ID ) {
                $matched[] = (int) $bid;
                continue;
            }
            if ( '' !== $user_email ) {
                $cmeta = get_post_meta( $bid, 'zamhb_booking_customer_details_metaboxes', true );
                if ( is_array( $cmeta ) && strtolower( trim( (string) ( $cmeta['email'] ?? '' ) ) ) === $user_email ) {
                    $matched[] = (int) $bid;
                }
            }
        }

        return $matched;
    }

    /**
     * Convert to array.
     *
     * @return array
     */
    public function to_array() {
        return [
            'user_id'    => $this->user_id,
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'address'    => $this->address,
            'city'       => $this->city,
            'country'    => $this->country,
        ];
    }
}

if ( ! class_exists( 'ZAMHB_Native_Account_Customer' ) ) {
    class_alias( __NAMESPACE__ . '\Customer', 'ZAMHB_Native_Account_Customer' );
}
