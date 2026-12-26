<?php
use SureCart\Models\Order;
use SureCart\Models\Checkout;
use SureCart\Models\PaymentMethod;
use SureCart\Models\ManualPaymentMethod;
use SureCart\Models\Customer;
use SureCart\Models\ShippingMethod;
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
function zamhb_add_view_booking_data_link_zamhb_booking($actions, $post) {
    if ($post->post_type == 'zamhb_booking') { // Target the 'zamhb_booking' post type
        unset($actions['view']);
        $actions['view_booking_data'] = '<a href="' . admin_url('admin.php?page=view_booking_data&post=' . $post->ID) . '">View Booking</a>';
    }
    return $actions;
}
add_filter('post_row_actions', 'zamhb_add_view_booking_data_link_zamhb_booking', 10, 2);
function zamhb_get_booking_data_tables() {

         // Verify nonce for security
    if (isset($_POST['zamhb_save_meta'])) {
        wp_verify_nonce( sanitize_text_field(wp_unslash($_POST['zamhb_save_meta'])), 'zamhb_save_meta_box_nonce');
    }
    
    if (isset($_GET['post']) && get_post_type(sanitize_text_field(wp_unslash($_GET['post']))) == 'zamhb_booking') {
        $post_id = intval(sanitize_text_field(wp_unslash($_GET['post'])));
        
        // Security check: make sure the user has permission to view the post
        if (!current_user_can('edit_post', $post_id)) {
            wp_die(esc_html('You do not have permission to access this page.'));
        }


        $zamhb_settings = get_option( 'zamhb_settings' );
        $booking_type = $zamhb_settings['booking-type'];

        // Retrieve and display your custom data for the zamhb_booking post type
        $booking_metaboxes = get_post_meta($post_id, 'zamhb_booking_metaboxes', true);

        $hotel_core = new ZAMHB_Core();
        $currency_symbol = html_entity_decode($hotel_core->get_zamhb_currency_symbol());
        $accomodation_id = $booking_metaboxes['booking_accomodation_id'];
        $accomodation_title = get_the_title($accomodation_id);
        $booking_start_date = $booking_metaboxes['booking_start_date'];
        $booking_end_date = $booking_metaboxes['booking_end_date'];

        $time_slot = !empty($booking_metaboxes['booking_start_time']) && !empty($booking_metaboxes['booking_end_time']) ? ZAMHB_Helper::format_to_wp_time($booking_metaboxes['booking_start_time']) . ' - ' . ZAMHB_Helper::format_to_wp_time($booking_metaboxes['booking_end_time']) : '';

        $adult_quantity = !empty($booking_metaboxes['adult_quantity']) ? $booking_metaboxes['adult_quantity'] : 0;
        $children_quantity = !empty($booking_metaboxes['children_quantity']) ? $booking_metaboxes['children_quantity'] : 0;
        $room_quantity = !empty($booking_metaboxes['room_quantity']) ? $booking_metaboxes['room_quantity'] : 1;
        $extra_bed_quantity = !empty($booking_metaboxes['extra_bed_quantity']) ? $booking_metaboxes['extra_bed_quantity'] : 0;
        $extra_services = !empty($booking_metaboxes['extra_services_html']) ? $booking_metaboxes['extra_services_html'] : '';
        
        $base_price = !empty($booking_metaboxes['base_price']) ? $booking_metaboxes['base_price'] : 0;
        $subtotal_price = !empty($booking_metaboxes['subtotal_price']) ? $booking_metaboxes['subtotal_price'] : 0;  
        $extra_bed_price = !empty($booking_metaboxes['extra_bed_price']) ? $booking_metaboxes['extra_bed_price'] : 0;  
        $total_price = !empty($booking_metaboxes['total_price']) ? $booking_metaboxes['total_price'] : $subtotal_price;  
        $total_paid = !empty($booking_metaboxes['total_paid']) ? $booking_metaboxes['total_paid'] : 0;
        $deposit_amount = !empty($booking_metaboxes['deposit_amount']) ? $booking_metaboxes['deposit_amount'] : 0;  
        $due_amount = $subtotal_price - $total_paid;

        $extra_services_charge = !empty($booking_metaboxes['extra_service_price']) ? $booking_metaboxes['extra_service_price'] : 0;  

        // Customer Details
        
        $order_id = !empty($booking_metaboxes['order_id']) ? $booking_metaboxes['order_id'] : '';
        $order = '';

        $billing_data = [];
       
        if($booking_type == 'woocommerce' && class_exists('WooCommerce')){
             $order = wc_get_order($order_id);
             if($order){
                $billing_data['order_status'] = $order->get_status();
                $billing_data['first_name'] = $order->get_billing_first_name();
                $billing_data['last_name'] = $order->get_billing_last_name();
                $billing_data['customer_name'] = trim($billing_data['first_name'] . ' ' . $billing_data['last_name']); // Concatenate first and last name
                $payment_gateways = WC()->payment_gateways->payment_gateways();
                $payment_method_code = $order->get_payment_method();
                $payment_gateway = $payment_gateways[ $payment_method_code ];
                $billing_data['payment_method_name'] = $payment_gateway->get_title();
                $billing_data['billing_email'] = $order->get_billing_email();
                $billing_data['billing_phone'] = $order->get_billing_phone();
                $billing_data['billing_company'] = $order->get_billing_company();
                $billing_data['billing_city'] = $order->get_billing_city();
                $billing_data['billing_state'] = $order->get_billing_state();
                $billing_data['billing_postcode'] = $order->get_billing_postcode();
                $billing_data['billing_country'] = $order->get_billing_country();
                $billing_data['billing_address_1'] = $order->get_billing_address_1();
                $billing_data['billing_address_2'] = $order->get_billing_address_2();
            }
        }else {
            $order = $booking_metaboxes;
            $customer = !empty($booking_metaboxes['customer']) ? $booking_metaboxes['customer'] : [];
            
             if(!empty($customer)){
                $billing_data['order_status'] = $booking_metaboxes['booking_status'];
                $billing_data['customer_name'] = $customer['name']; // Concatenate first and last name
                $billing_data['payment_method_name'] = esc_html__('N/A', 'zamzam-hotel-booking');
                $billing_data['billing_email'] = $customer['email'];
                $billing_data['billing_phone'] = $customer['phone'];
            }
        }

       
        $billing_data = apply_filters( 'zamhb_billing_data_booking_view', $billing_data, $order_id, $booking_type);

        
        if($order){  

            $hotel_core = new ZAMHB_Core();

            ?>
            <div class="wrap">


                <h1><?php esc_html_e('Booking Details', 'zamzam-hotel-booking') ?></h1>
                <?php
                    /**
                     * Fires after the Booking Details title so add-ons can
                     * render Download / Print buttons.
                     *
                     * @param int $post_id Booking post id.
                     */
                    do_action( 'zamhb_after_booking_details_title', $post_id );
                ?>

                <h3><?php esc_html_e('Rooms & Services', 'zamzam-hotel-booking') ?></h3>

                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Field', 'zamzam-hotel-booking') ?></th>
                            <th><?php esc_html_e('Value', 'zamzam-hotel-booking') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php esc_html_e('Booking Date', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html(get_the_date( get_option('date_format'), $post_id )); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Booking Start Date', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html(ZAMHB_Helper::zamhb_format_date( $booking_start_date )); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Booking End Date', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html(ZAMHB_Helper::zamhb_format_date( $booking_end_date )); ?></td>
                        </tr>
                        <?php 
                            if(!empty($time_slot)) {
                                
                                ?>
                                    <tr>
                                        <td><?php esc_html_e('Time Slot', 'zamzam-hotel-booking') ?></td>
                                        <td><?php echo esc_html($time_slot); ?></td>
                                    </tr>
                                <?php
                            }
                        ?>
                        <tr>
                            <td><?php esc_html_e('Room', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($accomodation_title); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Number of Rooms', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($room_quantity); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Number of Extra Beds', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($extra_bed_quantity); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Adults', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($adult_quantity); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Childrens', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($children_quantity); ?></td>
                        </tr>
                        <?php 
                            if(!empty($extra_services)){
                                ?>
                            <tr>
                                <td><?php esc_html_e('Extra Services', 'zamzam-hotel-booking') ?></td>
                                <td><?php echo esc_html($extra_services); ?></td>
                            </tr>
                                <?php
                            }
                        ?>
                    </tbody>
                </table>

                <h3><?php esc_html_e('Customer & Billings', 'zamzam-hotel-booking') ?></h3>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Field', 'zamzam-hotel-booking') ?></th>
                            <th><?php esc_html_e('Value', 'zamzam-hotel-booking') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ( !empty($billing_data['customer_name']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('Name', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['customer_name']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_email']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('Email Address', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_email']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_phone']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('Phone Number', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_phone']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_company']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('Company', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_company']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_city']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('City', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_city']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_state']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('State', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_state']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_postcode']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('Post Code', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_postcode']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_country']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('Country', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_country']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_address_1']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('Address One', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_address_1']); ?></td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( !empty($billing_data['billing_address_2']) ) : ?>
                        <tr>
                            <td><?php esc_html_e('Address Two', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo esc_html($billing_data['billing_address_2']); ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <h3><?php esc_html_e('Payment', 'zamzam-hotel-booking') ?></h3>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Field', 'zamzam-hotel-booking') ?></th>
                            <th><?php esc_html_e('Value', 'zamzam-hotel-booking') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(!empty($billing_data['order_status'])) {
                            ?>
                                <tr>
                                    <td><?php esc_html_e('Payment Status', 'zamzam-hotel-booking') ?></td>
                                    <td><?php echo esc_html(ucfirst(strtolower($billing_data['order_status']))); ?></td>
                                </tr>
                            <?php
                        }

                        if(!empty($billing_data['payment_method_name'])) {
                            ?>
                                <tr>
                                    <td><?php esc_html_e('Payment Method', 'zamzam-hotel-booking') ?></td>
                                    <td><?php echo esc_html(ucfirst(strtolower($billing_data['payment_method_name']))); ?></td>
                                </tr>
                            <?php
                        }
                       ?>
                       
                        <tr>
                            <td><?php esc_html_e('Base Price', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo wp_kses_post($hotel_core->zamhb_price($base_price)); ?></td>
                        </tr>
                        <?php 
                            if(!empty($extra_bed_price)){
                                ?>
                                    <tr>
                                        <td><?php esc_html_e('Extra Bed Price', 'zamzam-hotel-booking') ?></td>
                                        <td><?php echo wp_kses_post($hotel_core->zamhb_price($extra_bed_price)); ?></td>
                                    </tr>
                                <?php
                            }
                            if(!empty($extra_services_charge)){
                                ?>
                                    <tr>
                                        <td><?php esc_html_e('Service Charge', 'zamzam-hotel-booking') ?></td>
                                        <td><?php echo wp_kses_post($hotel_core->zamhb_price($extra_services_charge)); ?></td>
                                    </tr>
                                <?php
                            }
                        ?>
                         <tr>
                            <td><?php esc_html_e('SubTotal', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo wp_kses_post($hotel_core->zamhb_price($subtotal_price)); ?></td>
                        </tr>
                        
                        
                        <?php 
                        
                        if(!empty($deposit_amount)){
                            ?>
                                <tr>
                                    <td><?php esc_html_e('Initial Deposit', 'zamzam-hotel-booking') ?></td>
                                    <td><?php echo wp_kses_post($hotel_core->zamhb_price($deposit_amount)); ?></td>
                                </tr>
                            <?php
                        }
                        if(!empty($due_amount)){
                            ?>
                             <tr>
                                <td><?php esc_html_e('Due', 'zamzam-hotel-booking') ?></td>
                                <td><?php echo wp_kses_post($hotel_core->zamhb_price($due_amount)); ?></td>
                            </tr>
                            <?php
                        }
                        ?>
                        <tr>
                            <td><?php esc_html_e('Total Paid', 'zamzam-hotel-booking') ?></td>
                            <td><?php echo wp_kses_post($hotel_core->zamhb_price($total_paid)); ?></td>
                        </tr> 
                        
                    </tbody>
                </table>

                <?php 
                    // after_zamhb_booking_details_html
                    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Public hook name kept for backward compatibility with existing integrations.
                    do_action( 'after_zamhb_booking_details_html', $order_id );
                ?>
                <p><a href="<?php echo esc_url(admin_url('edit.php?post_type=zamhb_booking')); ?>" class="button button-primary"><?php esc_html_e('Back to Booking List', 'zamzam-hotel-booking'); ?></a></p>
            </div>
            <?php
        }else{
            echo '<div class="notice notice-error"><p>' . esc_html__('Invalid booking. Order not found.', 'zamzam-hotel-booking') . '</p></div>';
            
        }
        
		
    } else {
       echo '<div class="notice notice-error"><p>' . esc_html__('Invalid booking. Order not found.', 'zamzam-hotel-booking') . '</p></div>';
    }


    
}