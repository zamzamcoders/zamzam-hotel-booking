<?php
namespace Zamhb\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class_alias( __NAMESPACE__ . '\ZAMHB_Admin_Booking', 'ZAMHB_Admin_Booking' );

class ZAMHB_Admin_Booking {
    public function __construct() {
        add_action( 'wp_after_insert_post', [$this, 'create_order_after_save_booking_post'], 10, 3 );
        add_action( 'save_post_zamhb_booking', [$this, 'zamhb_update_booking_title_on_save'], 10, 3 );
        add_filter( 'zamhb_zamhb_booking_metaboxes_save', [$this, 'update_booking_metaboxes'], 10, 3 );
    }

   
    public static function get_linked_order_id( $booking_id, $metaboxes = null ) {
        if ( is_array( $metaboxes ) && ! empty( $metaboxes['order_id'] ) ) {
            return absint( $metaboxes['order_id'] );
        }

        $stored = get_post_meta( $booking_id, 'zamhb_booking_metaboxes', true );
        if ( is_array( $stored ) && ! empty( $stored['order_id'] ) ) {
            return absint( $stored['order_id'] );
        }

        return absint( get_post_meta( $booking_id, '_order_post_created', true ) );
    }

    function update_booking_metaboxes ($data, $post_id, $obj) {

        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), ZAMHB_Helper::generate_secure_nonce_action('zamhb_global_nonce_action') ) ) {
            $new_status = '';
        }else{
            $new_status = !empty($_POST['post_status']) ? sanitize_text_field( wp_unslash( $_POST['post_status'] ) ) : '';
        }

        $zamhb_booking_metaboxes = $data;

        if(!empty($new_status)){
            $zamhb_booking_metaboxes['booking_status'] = $new_status;
        }

       
        $order_id = self::get_linked_order_id( $post_id, $data );
        $zamhb_booking_metaboxes['order_id'] = $order_id ? $order_id : '';

        return $zamhb_booking_metaboxes;
    }

    function update_woocommerce_order($order_id, $subtotal = '', $total_paid = '', $status = 'processing', $product_id = '', $address = '', $item_meta = []) {
        
        $order = wc_get_order( $order_id );

        if ( !$order ) {
            return false; // Order not found
        }

       
        if( !empty($product_id) ) {

            
            $items = $order->get_items();

            if ( ! empty( $items ) ) {
                $first_item = reset( $items ); // Get the first item object
                $order->remove_item( $first_item->get_id() );
            }

            $item_id = $order->add_product( wc_get_product( $product_id ), 1 ); // 123 = Product ID, 2 = Qty
        }

       
        $item_id = !empty($item_id) ? $item_id : array_key_first($order->get_items());

       
        $order->calculate_totals();

        
        if( !empty($address) ) {
           
            if ( !is_array($address) ) {
                $address = [];
            }
            $order->set_address( $address, 'billing' );
        }
        

        $item = $order->get_item( $item_id );

        
        if ( $item && $item instanceof WC_Order_Item_Product ) {

            if( !is_numeric($subtotal) ) {
                $subtotal = $order->get_subtotal(); 
            }

            if( !is_numeric($total_paid) ) {
                $total_paid = $order->get_total(); 
            }

           
            $item->set_subtotal( $subtotal );
            $item->set_total( $subtotal );

            
            if ( ! empty( $item_meta ) && is_array( $item_meta ) ) {
                foreach ( $item_meta as $key => $value ) {
                   
                    $item->update_meta_data( $key, $value );
                }
            }

           
            $item->save();
        }

       
        if ( !is_numeric($total_paid) ) {
            $total_paid = $order->get_total(); 
        }
        
        $order->set_total( $total_paid );  

        if (!empty($status) && $status !== $order->get_status()) {
            $order->update_status( $status, 'Order updated programmatically.' );
        }

        
        if ( ! empty($meta_data) && is_array($meta_data) ) {
            foreach ($meta_data as $key => $value) {
                $order->update_meta_data($key, $value);
            }
        }

        
        $order->save();

        return true; // Order updated successfully

    }

    function create_order_after_save_booking_post($booking_id, $booking, $update){

       
        if( (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || $booking->post_type !== 'zamhb_booking' ) return;

        static $processing = false;

        if ( $processing ) {
            return;
        }

        if ( $update !== true) {
            return;
        }

        if ( ! isset( $_POST['nonce'] ) ||
            ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), ZAMHB_Helper::generate_secure_nonce_action('zamhb_global_nonce_action') ) ) {
            $new_status = $booking->post_status;
        }else{
            $new_status = !empty($_POST['post_status']) ? sanitize_text_field( wp_unslash( $_POST['post_status'] ) ) : 'not found';
        }

        $processing = true;
        $order_id = self::get_linked_order_id( $booking_id );

        $booking_status = $booking->post_status;
        

       
        $allowed_statuses = array_keys(ZAMHB_Helper::zamhb_get_booking_statuses());
        if( !in_array($booking_status, $allowed_statuses) ) {
            return;
        }

        $zamhb_settings = get_option('zamhb_settings');
        $booking_type = isset($zamhb_settings['booking-type']) ? $zamhb_settings['booking-type'] : '';

        $room_visibility = in_array('rooms', $zamhb_settings['booking-form-fields']) ? true : false;
        $visible_fields  = $zamhb_settings['booking-form-fields'] ?? [];

        $thumbnail_id = get_post_meta( $booking_id, '_thumbnail_id', true );
        $address = get_post_meta( $booking_id, 'zamhb_booking_customer_details_metaboxes', true);

        $zamhb_booking_metaboxes = get_post_meta( $booking_id, 'zamhb_booking_metaboxes', true);
        $accomodation_id = !empty($zamhb_booking_metaboxes['booking_accomodation_id']) ? $zamhb_booking_metaboxes['booking_accomodation_id'] : '';
        $room_quantity = !empty($zamhb_booking_metaboxes['room_quantity']) ? $zamhb_booking_metaboxes['room_quantity'] : 1;
        $extra_bed_quantity = !empty($zamhb_booking_metaboxes['extra_bed_quantity']) ? $zamhb_booking_metaboxes['extra_bed_quantity'] : 0;
        $adult_quantity = !empty($zamhb_booking_metaboxes['adult_quantity']) ? $zamhb_booking_metaboxes['adult_quantity'] : 1;
        $children_quantity = !empty($zamhb_booking_metaboxes['children_quantity']) ? $zamhb_booking_metaboxes['children_quantity'] : 0;
       
        $start_date = !empty($zamhb_booking_metaboxes['booking_start_date']) ? $zamhb_booking_metaboxes['booking_start_date'] : '';
        $end_date = !empty($zamhb_booking_metaboxes['booking_end_date']) ? $zamhb_booking_metaboxes['booking_end_date'] : '';
        $dates = !empty($zamhb_booking_metaboxes['dates']) ? $zamhb_booking_metaboxes['dates'] : '';
        $details_html = !empty($zamhb_booking_metaboxes['details_html']) ? $zamhb_booking_metaboxes['details_html'] : '';
        $extra_services = !empty($zamhb_booking_metaboxes['extra_services']) ? $zamhb_booking_metaboxes['extra_services'] : '';
        $subtotal_price = !empty($zamhb_booking_metaboxes['subtotal_price']) ? $zamhb_booking_metaboxes['subtotal_price'] : 0;
        $base_price = !empty($zamhb_booking_metaboxes['base_price']) ? $zamhb_booking_metaboxes['base_price'] : 0;
        $total_price = !empty($zamhb_booking_metaboxes['total_price']) ? $zamhb_booking_metaboxes['total_price'] : 0;
        $extra_services_charge = !empty($zamhb_booking_metaboxes['extra_service_price']) ? $zamhb_booking_metaboxes['extra_service_price'] : 0;
        $extra_bed_price = !empty($zamhb_booking_metaboxes['extra_bed_price']) ? $zamhb_booking_metaboxes['extra_bed_price'] : 0;
        $total_paid = !empty($zamhb_booking_metaboxes['total_paid']) ? $zamhb_booking_metaboxes['total_paid'] : 0;
        $new_due = (float) $total_price - (float) $total_paid;
        $extra_services_html = $this->format_extra_services($extra_services, $room_visibility);
        $details_html = $this->format_details($zamhb_booking_metaboxes, $visible_fields);
        
        if(!empty($accomodation_id)){
            $meta_data = [
                'Accomodation ID' => $accomodation_id,
                'Total Price' => $total_price,
                'Subtotal Price' => $subtotal_price,
                'Base Price' => $base_price,
                'Extra Services Charge' => $extra_services_charge,
                'Extra Bed Price' => $extra_bed_price,
                'Rooms' => $room_quantity,
                'Extra Bed' => $extra_bed_quantity,
                'Adults' => $adult_quantity,
                'Children' => $children_quantity,
                'Start Date' => $start_date,
                'End Date' => $end_date,
                'Date' => $dates,
                'Details' => $details_html,
                'Extra Services IDs' => $extra_services,
                'Extra Services' => $extra_services_html,
            ];
            
            $zamhb_booking_metaboxes['extra_services_html'] = $extra_services_html; 

          
            if(!empty($order_id)) {

               
                $is_done_initial_update = get_post_meta($booking_id, 'is_done_initial_update', true);
                

                if($is_done_initial_update == 'yes') {

                    // booking status change
                    if($new_due > 0 && $total_paid > 0){
                        $booking_status = 'deposit-payment';
                    }

                    if($new_due > 0){
                        update_post_meta($order_id, 'zamhb_booking_due_amount', $new_due);
                    }
                    
                    if($new_due < 1){

                        if (!empty($zamhb_settings['booking-auto-approval']) && $zamhb_settings['booking-auto-approval'] == true) {
                            $booking_status = 'completed';
                        }else{
                            $booking_status = 'processing';
                        }
                        delete_post_meta( $order_id, 'zamhb_booking_due_amount');
                    }

                    if(in_array($new_status, ['processing', 'on-hold', 'cancelled', 'failed', 'refunded', 'trash'])){
                        $booking_status = $new_status;
                    }


                   
                    $admin_created_order = absint( get_post_meta( $booking_id, '_order_post_created', true ) ) === (int) $order_id;
                    $rewrite_order = apply_filters( 'zamhb_admin_booking_rewrite_woocommerce_order', $admin_created_order, $order_id, $booking_id );

                    if ($rewrite_order && $booking_type == 'woocommerce' && class_exists( 'woocommerce' )) {
                        $product_id = get_post_meta($accomodation_id, '_woocommerce_product_id', true);
                        $this->update_woocommerce_order($order_id, $subtotal_price, $total_paid, $booking_status, $product_id, $address, $meta_data);

                        // assign accomodation_id to woocommerce product
                        update_post_meta($product_id, '_accomodation_id', $accomodation_id);
                    }
                }
                
                update_post_meta($booking_id, 'is_done_initial_update', 'yes');

                $processing = false; 
                return;
            }else{

                /**
                 * Fires when an admin saves a booking that has no order linked yet.
                 *
                 * @param int   $booking_id Booking post ID.
                 * @param array $args       Prepared booking data.
                 */
                do_action( 'zamhb_admin_booking_saved_without_order', $booking_id, array(
                    'booking_type'    => $booking_type,
                    'booking_status'  => $booking_status,
                    'accomodation_id' => $accomodation_id,
                    'thumbnail_id'    => $thumbnail_id,
                    'address'         => $address,
                    'subtotal_price'  => $subtotal_price,
                    'new_due'         => $new_due,
                    'meta_data'       => $meta_data,
                ) );

                $processing = false;
                return;
            }
        }
    }

    function zamhb_update_booking_title_on_save( $post_id, $post, $update ) {

     
        if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
            return;
        }

       
        if ( !$update ) {
            return;
        }

       
        if ( in_array( $post->post_status, [ 'trash', 'auto-draft' ], true ) ) {
            return;
        }

        // Re-entrancy guard
        static $running = false;
        if ( $running ) return;
        $running = true;

        if ( ! isset( $_POST['nonce'] ) ||
            ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), ZAMHB_Helper::generate_secure_nonce_action('zamhb_global_nonce_action') ) ) {
            $zamhb_booking_metaboxes = get_post_meta( $post_id, 'zamhb_booking_metaboxes', true );
        }else{
            $zamhb_booking_metaboxes = !empty($_POST['zamhb_booking_metaboxes']) ? map_deep( wp_unslash( $_POST['zamhb_booking_metaboxes']), 'sanitize_text_field' ) : $zamhb_booking_metaboxes;
        }


        $accommodation_id = is_array( $zamhb_booking_metaboxes ) && ! empty( $zamhb_booking_metaboxes['booking_accomodation_id'] ) ? (int) $zamhb_booking_metaboxes['booking_accomodation_id'] : 0;
        $accommodation_title = $accommodation_id ? get_the_title( $accommodation_id ) : '';
        $new_title = 'Booking #' . $post_id . ( $accommodation_title ? ' for: ' . $accommodation_title : '' );
    
       
        if ( get_post_field( 'post_title', $post_id ) !== $new_title ) {
           
            wp_update_post( [
                'ID' => $post_id,
                'post_title' => $new_title,
                ] );
        }

       
        set_transient( 'zamhb_manual_booking_done_' . $post_id, true, 10 ); 
        $running = false;
    }

    /**
     * Build extra services titles.
     */
    private function format_extra_services($extra_services, $room_visibility) {
        if (empty($extra_services) || !is_array($extra_services)) return '';

        $titles = [];
        foreach ($extra_services as $service) {
            $service_id = $service['id'];
            $qty        = (int) ($service['quantity'] ?? 0);
            $title      = get_the_title($service_id);

            if ($qty > 0) {
                $meta        = get_post_meta($service_id, 'zamhb_service_metaboxes', true);
                $charge_type = $meta['service_charge_type'] ?? '';
                if ($room_visibility || $charge_type !== 'room') {
                    $title .= " For {$qty} " . ucfirst(strtolower($charge_type));
                }
            }
            $titles[] = $title;
        }
        return implode(', ', $titles);
    }

    /**
     * Build booking details string.
     */
    private function format_details($data, $visible_fields) {
        $map = [
            'rooms'      => ['label' => 'Room',     'qty' => $data['room_quantity']],
            'extra_beds' => ['label' => 'Extra Bed','qty' => $data['extra_bed_quantity']],
            'adults'     => ['label' => 'Adult',    'qty' => $data['adult_quantity']],
            'childrens'  => ['label' => 'Children', 'qty' => $data['children_quantity']],
        ];

        $details = [];
        foreach ($map as $key => $info) {
            if (in_array($key, $visible_fields) && $info['qty'] > 0) {
                $details[] = "{$info['label']}: {$info['qty']}";
            }
        }
        return implode(', ', $details);
    }


}
if(is_admin()) {
    new ZAMHB_Admin_Booking();
}