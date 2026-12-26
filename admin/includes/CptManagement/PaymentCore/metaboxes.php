<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
function zamhb_add_custom_columns_payment($columns) {
    $columns['amount'] = esc_html__( 'Amount', 'zamzam-hotel-booking' );
    $columns['payment_status'] = esc_html__( 'Status', 'zamzam-hotel-booking' );
    $columns['booking_id'] = esc_html__( 'Booking', 'zamzam-hotel-booking' );
    return $columns;
}
add_filter('manage_zamhb_payment_posts_columns', 'zamhb_add_custom_columns_payment');

function zamhb_custom_column_content_payment($column, $post_id) {

    $zamhb_payment_metaboxes = get_post_meta($post_id, 'zamhb_payment_metaboxes', true);
    $payment_status = get_post_status( $post_id );
    $zamhb_payment_metaboxes = get_post_meta( $post_id, 'zamhb_payment_metaboxes', true );
    $booking_id = $zamhb_payment_metaboxes['booking_id'];
    $booking_status = get_post_status( $booking_id );

    $hotel_core = new ZAMHB_Core();
    $amount = $hotel_core->zamhb_price($zamhb_payment_metaboxes['amount']);

    switch ($column) {
        case 'amount':
            $edit_url = get_edit_post_link($post_id);
            echo '<a href="'.esc_url( $edit_url ).'" target="_blank"><div class="order-amount"><span>' . wp_kses_post($amount) . '</span></div></a>';
            break;
        case 'payment_status':
            $edit_url = get_edit_post_link($post_id);
            echo '<a href="'.esc_url( $edit_url ).'" target="_blank"><mark class="order-status status-' . esc_attr($payment_status) . '"><span>' . esc_html($payment_status) . '</span></mark></a>';
            break;
        case 'booking_id':
            $edit_url = get_edit_post_link($booking_id) ?? '';
            if($edit_url) 
            echo '<a href="'.esc_url( $edit_url ).'" target="_blank"><mark class="order-status status-' . esc_attr($booking_status) . '"><span>#' . esc_html($booking_id) . '</span></mark></a>';
            break;
    }
}
add_action('manage_zamhb_payment_posts_custom_column', 'zamhb_custom_column_content_payment', 10, 2);


function zamhb_reorder_columns_payment($columns) {

    // Save the date column
    $date_column = $columns['date'];
    unset($columns['date']); // Remove the date column temporarily

    // Add your custom columns
    $columns['amount'] = esc_html__( 'Amount', 'zamzam-hotel-booking' );
    $columns['payment_status'] = esc_html__( 'Status', 'zamzam-hotel-booking' );
    $columns['booking_id'] = esc_html__( 'Booking', 'zamzam-hotel-booking' );

    // Add the date column back as the last column
    $columns['date'] = $date_column;

    return $columns;

}
add_filter('manage_zamhb_payment_posts_columns', 'zamhb_reorder_columns_payment');

if( class_exists( 'ZAMHB' ) ) {
    


    $post_id = '';

    // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
    if ( isset( $_GET['post'] ) && isset( $_GET['nonce'] ) ) {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
        $post_id = sanitize_text_field( wp_unslash( $_GET['post'] ) );
    }
    

    $zamhb_conditional_hidden_class = 'hidden-metabox';
    $zamhb_saved_currency = 'USD';

    if(!empty($post_id)){
        $status = get_post_status( $post_id );

        if($status != 'publish'){
            $zamhb_conditional_hidden_class = 'hidden-metabox';
        }

        $zamhb_payment_metaboxes = get_post_meta($post_id, 'zamhb_payment_metaboxes', true);
        $zamhb_saved_currency = !empty($post_id) && !empty($zamhb_payment_metaboxes['currency'] ) ? $zamhb_payment_metaboxes['currency'] : 'USD';

    }else{
        $zamhb_conditional_hidden_class = '';
    }

    $zamhb_booking_id = '';

    $zamhb_saved_country = !empty($post_id) ? ZAMHB_Helper::get_current_payment_customer_metadata( $post_id, 'country' ) : ZAMHB_Helper::get_current_booking_customer_metadata( $zamhb_booking_id, 'country' );
    $zamhb_saved_state = !empty($post_id) ? ZAMHB_Helper::get_current_payment_customer_metadata( $post_id, 'state' ) : ZAMHB_Helper::get_current_booking_customer_metadata( $zamhb_booking_id, 'state' );
    $zamhb_saved_city = !empty($post_id) ? ZAMHB_Helper::get_current_payment_customer_metadata( $post_id, 'city' ) : ZAMHB_Helper::get_current_booking_customer_metadata( $zamhb_booking_id, 'city' );
    
    $zamhb_saved_state_name = !empty(ZAMHB_Helper::zamhb_get_wc_state_city_name($zamhb_saved_country, $zamhb_saved_state)) ? ZAMHB_Helper::zamhb_get_wc_state_city_name($zamhb_saved_country, $zamhb_saved_state) : $zamhb_saved_state;
    $zamhb_saved_city_name = !empty(ZAMHB_Helper::zamhb_get_wc_state_city_name($zamhb_saved_country, $zamhb_saved_city)) ? ZAMHB_Helper::zamhb_get_wc_state_city_name($zamhb_saved_country, $zamhb_saved_city) : $zamhb_saved_city;

    // Set a unique slug-like ID
    $zamhb_prefix = 'zamhb_payment_metaboxes';
    // Create a metabox
    ZAMHB::createMetabox( $zamhb_prefix, array(
        'title'              => 'Payment Options',
        'post_type'          => 'zamhb_payment',
        'data_type'          => 'serialize',
        'context'            => 'advanced',
        'priority'           => 'default',
        'exclude_post_types' => array(),
        'page_templates'     => '',
        'post_formats'       => '',
        'show_restore'       => false,
        'enqueue_webfont'    => true,
        'async_webfont'      => false,
        'output_css'         => true,
        'nav'                => 'inline',
        'theme'              => 'light',
        'class'              => '',
    ) );

    // Create a section
    ZAMHB::createSection( $zamhb_prefix, array(
        'title'  => '',
        'fields' => array(
            array(
                'id'          => 'booking_id',
                'type'        => 'select',
                'title'       => 'Booking Id',
                //'placeholder' => 'Enter booking id',
                //'class'       => 'hidden-metabox'
                'options'     => ZAMHB_Helper::zamhb_get_booking_ids(),
                'validate' => 'zamhb_validate_for_required', // Required validation
                'required' => true,
                'class'    => 'required-field',
            ),
            array(
                'id'          => 'transaction_id',
                'type'        => 'text',
                'title'       => 'Transaction Id',
                'placeholder' => 'Enter transaction id',
                //'class'       => 'hidden-metabox'
            ),
            array(
                'id'    => 'gateway',
                'type'  => 'select',
                'title' => 'Payment Gateway',
                'placeholder' => 'Select a payment gateway',
                'options' => ZAMHB_Helper::zamhb_get_payment_gateways(),
                'default' => 'manual',
                'validate' => 'zamhb_validate_for_required', // Required validation
                'required' => true,
                'class'    => 'required-field',
            ),
            array(
                'id'    => 'gateway_mode',
                'type'  => 'select',
                'title' => 'Payment Gateway Mode',
                'placeholder' => 'Select a payment gateway',
                'options' => [
                    'test' => 'Test Mode',
                    'live' => 'Live Mode'
                ],
                'default' => 'live',
                'validate' => 'zamhb_validate_for_required', // Required validation
                'required' => true,
                'class'    => 'required-field',
            ),
            array(
                'id'          => 'amount',
                'type'        => 'number',
                'title'       => 'Amount',
                'min'         => 1,
                'validate' => 'zamhb_validate_for_required', // Required validation
                'required' => true,
                'class'    => 'required-field',
            ),
            array(
                'id'          => 'fee',
                'type'        => 'number',
                'title'       => 'Fee',
            ),
            array(
                'id'          => 'currency',
                'type'        => 'select',
                'title'       => 'Currency',
                'options'     => ['' => 'Select a currency'],
                'class'    => 'required-field',
                'attributes'  => array(
                    'data-saved-value' => $zamhb_saved_currency ?? 'USD',
                    'class' => 'zamhb-payment-currency'
                ),
                'default'     => 'USD'
            ),
            array(
                'id'          => 'payment_type',
                'type'        => 'text',
                'title'       => 'Payment Type',
                'placeholder' => 'Enter a payment type',
            ),
            array(
                'id'          => 'note',
                'type'        => 'text',
                'title'       => 'Note',
            ),
        )
    ) );


    // Set a unique slug-like ID
    $zamhb_prefix = 'zamhb_payment_customer_details_metaboxes';
    // Create a metabox
    ZAMHB::createMetabox( $zamhb_prefix, array(
        'title'              => 'Customer Details Options',
        'post_type'          => 'zamhb_payment',
        'data_type'          => 'serialize',
        'context'            => 'advanced',
        'priority'           => 'default',
        'exclude_post_types' => array(),
        'page_templates'     => '',
        'post_formats'       => '',
        'show_restore'       => false,
        'enqueue_webfont'    => true,
        'async_webfont'      => false,
        'output_css'         => true,
        'nav'                => 'inline',
        'theme'              => 'light',
        'class'              => '',
    ) );

    ZAMHB::createSection( $zamhb_prefix, array(
        'title'  => '',
        'fields' => array(
            array(
                'id'          => 'first_name',
                'type'        => 'text',
                'title'       => 'First Name',
                'validate' => 'zamhb_validate_for_required', // Required validation
                'required' => true,
                'class'    => 'required-field',
            ),
            array(
                'id'          => 'last_name',
                'type'        => 'text',
                'title'       => 'Last Name',
                'validate' => 'zamhb_validate_for_required', // Required validation
                'required' => true,
                'class'    => 'required-field',
            ),
            array(
                'id'          => 'email',
                'type'        => 'text',
                'title'       => 'Email',
                'validate' => 'zamhb_validate_for_required', // Required validation
                'required' => true,
                'class'    => 'required-field',
            ),
            array(
                'id'          => 'phone',
                'type'        => 'text',
                'title'       => 'phone',
                'validate' => 'zamhb_validate_for_required', // Required validation
                'required' => true,
                'class'    => 'required-field',
            ),
            array(
                    'id'          => 'country',
                    'type'        => 'select',
                    'title'       => 'Country',
                    //'placeholder' => 'Select an country',
                    'options'     => ['' => 'Select an country'],
                    'class'    => 'required-field',
                    'attributes' => array(
                        'data-saved-value' => $zamhb_saved_country,
                        'class' => 'zamhb-customer-country',
                    ),
                    'validate' => 'zamhb_validate_for_required', // Required validation
                    'required' => true,
                ),
                array(
                    'id'          => 'state',
                    'type'        => 'select',
                    'title'       => 'State',
                    //'placeholder' => 'Select an state',
                    'class'    => 'required-field',
                    'options'     => ['' => 'Select an state'],
                    'attributes' => array(
                        'data-saved-value' => $zamhb_saved_state_name,
                        'class' => 'zamhb-customer-state'
                    ),
                    // Required only for countries that actually have states.
                    'validate' => 'zamhb_validate_state_for_required',
                    'required' => true,
                ),
            array(
                'id'          => 'city',
                'type'        => 'text',
                'title'       => 'City',
            ),
            array(
                'id'          => 'address_1',
                'type'        => 'text',
                'title'       => 'Address line one',
                'required' => true,
            ),
            array(
                'id'          => 'address_2',
                'type'        => 'text',
                'title'       => 'Address line two',
            ),
            array(
                'id'          => 'postcode',
                'type'        => 'text',
                'title'       => 'Postcode / ZIP',
                'required' => true,
            ),
        )
    ) );



}


