<?php
namespace Zamhb\Admin\Classes;

use DateInterval;
use DatePeriod;
use DateTime;
use WP_Query;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class_alias( __NAMESPACE__ . '\ZAMHB_Search', 'ZAMHB_Search' );

class ZAMHB_Search {

    private static $_instance = null;
	
	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

    public function __construct() {

        if ( did_action( 'plugins_loaded' ) ) {
            $this->init();
        } else {
            add_action( 'plugins_loaded', [ $this, 'init' ] );
        }
        add_action( "wp_ajax_nopriv_zamhb_get_disabled_dates_by_accomodation_id", array ( $this, 'zamhb_get_disabled_dates_by_accomodation_id' ) );
        add_action( "wp_ajax_zamhb_get_disabled_dates_by_accomodation_id",        array ( $this, 'zamhb_get_disabled_dates_by_accomodation_id' ) );

	}

    public function init() {
		
		add_filter('theme_page_templates', [$this, 'zamhb_register_page_template']);
        add_filter('template_include', [$this, 'zamhb_load_template']);
	}

    public function zamhb_search_page_by_title( $page_title, $post_type = 'page' ) {
        
        $args = array(
            'post_type'      => $post_type,
            'post_status'    => 'publish', // Only fetch published pages
            'title'          => $page_title,
            'posts_per_page' => 1,         // Limit to one result
        );
        
        
        $query = new WP_Query( $args );
        
       
        if ( $query->have_posts() ) {
            return $query->posts[0]; // Return the first found page
        }
    
        
        return false;
    }

    public function zamhb_get_disabled_dates_by_accomodation_id($accomodation_id, $start_date = '', $end_date = '') {

       
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), ZAMHB_Helper::generate_secure_nonce_action('zamhb_global_nonce_action'))) {
            wp_send_json_error(['message' => 'Invalid nonce']);
            die();
        }
    
        if (isset($_POST['accomodation_id'])) {
            $accomodation_id = sanitize_text_field(wp_unslash($_POST['accomodation_id']));
        }

        if (isset($_POST['start_date'])) {
            $start_date = sanitize_text_field(wp_unslash($_POST['start_date']));
        }

        if (isset($_POST['end_date'])) {
            $end_date = sanitize_text_field(wp_unslash($_POST['end_date']));
        }

        $zamhb_settings = get_option('zamhb_settings', []);
        $booked_dates = [];
        $total_room_bookings_per_date = []; // Track room bookings per date
        $total_booked_slots_hours = 0;
        $total_slots_hours = false;
        
        $accomodation_metas = get_post_meta($accomodation_id, 'zamhb_accomodation_metaboxes', true);

        $is_single_day_plugin_active = get_option('zamhb_single_day_activated');
        $pricing_periodicity = false;
        if ($is_single_day_plugin_active) {
            $pricing_periodicity = !empty($accomodation_metas['pricing_periodicity']) ? $accomodation_metas['pricing_periodicity'] : false;
            $zamhb_single_day_settings = get_option( 'zamhb_single_day_settings', []);
            $slots_start_time  = $zamhb_single_day_settings['start_time'];
            $slots_end_time  = $zamhb_single_day_settings['end_time'];
            $total_slots_hours = ZAMHB_Helper::zamhb_calculate_time_diff('', '', $slots_start_time, $slots_end_time);
        }

        $holidays = isset($zamhb_settings['holidays']) ? $zamhb_settings['holidays'] : [];
        $finally_holidays = [];

        if ( ! empty( $holidays ) ) {
            foreach ( $holidays as $holiday ) {
                $accommodation_ids = $holiday['accomodation-ids'] ?? [];
                $holiday_date      = $holiday['holiday-date'] ?? null;

                $is_applicable = empty($accommodation_ids) || (is_array($accommodation_ids) && in_array($accomodation_id, $accommodation_ids));

                if ( $is_applicable && $holiday_date ) {
                    if ( is_array($holiday_date) && isset($holiday_date['from'], $holiday_date['to']) ) {
                        $start = DateTime::createFromFormat('Y-m-d', $holiday_date['from']);
                        $end   = DateTime::createFromFormat('Y-m-d', $holiday_date['to']);
                        if ( $start && $end ) {
                            $end->modify('+1 day'); // Include end date
                            $interval  = new DateInterval('P1D');
                            $dateRange = new DatePeriod($start, $interval, $end);

                            foreach ( $dateRange as $date ) {
                                $finally_holidays[] = $date->format('Y-m-d');
                            }
                        }
                    } else {
                        $finally_holidays[] = $holiday_date;
                    }
                }
            }
        }

        
        
        $allowed_total_rooms = isset($accomodation_metas['total_rooms']) ? intval($accomodation_metas['total_rooms']) : 0;
        $total_rooms = isset($accomodation_metas['total_rooms']) ? intval($accomodation_metas['total_rooms']) : 1;
        $available_rooms = isset($accomodation_metas['available_rooms']) ? intval($accomodation_metas['available_rooms']) : $total_rooms;

        $min_max_nights_settings = [
            'required_min_nights' => 1,
            'required_max_nights' => 999,
        ];

        $min_max_nights_settings = apply_filters('zamhb_min_max_nights_settings_before_search', $min_max_nights_settings, $accomodation_id, $accomodation_metas);
        
        
        $session_min_nights_rules = [];
        if(class_exists('ZAMHB_ADVANCED_PRICING')){

            $session_min_nights_rules = ZAMHB_Helper::get_zamhb_session_min_nights_rules($accomodation_id);

            $min_stay_night_by_session = ZAMHB_Helper::get_zamhb_min_stay_night_by_session($accomodation_id, $start_date, $end_date);
            if($min_stay_night_by_session > 0){
                
                $min_max_nights_settings['required_min_nights'] = max(
                    (int) $min_max_nights_settings['required_min_nights'],
                    (int) $min_stay_night_by_session
                );
            }
        }

       
        $bookings_args = [
            'post_type'      => 'zamhb_booking',
            'posts_per_page' => -1,
            'post_status'    => ['publish', 'deposit-payment', 'pending', 'processing', 'on-hold', 'completed'],
            'fields' => 'ids',
            'no_found_rows'  => true,
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Indexed date key; replaces loading every booking.
            'meta_query'     => ZAMHB_Booking_Index::ending_on_or_after_query( wp_date( 'Y-m-d', strtotime( '-1 day' ) ) ),
        ];
    
        $bookings = new WP_Query($bookings_args);
        update_meta_cache( 'post', $bookings->posts );
        $checked_in_out_dates = [];
    
        if ($bookings->have_posts()) {
            while ($bookings->have_posts()) {
                $bookings->the_post();
                $meta_values = get_post_meta(get_the_ID(), 'zamhb_booking_metaboxes', true);
                $booking_status = isset($meta_values['booking_status']) ? $meta_values['booking_status'] : '';

                $completed_booking_status_maps = array(
					'pending',
					'deposit-payment',
					'processing',
					'on-hold',
					'completed'
				); 
     

                if (is_array($meta_values) && in_array($booking_status, $completed_booking_status_maps) && isset($meta_values['booking_accomodation_id'], $meta_values['booking_start_date'], $meta_values['booking_end_date'])) {
                    
                    $booking_accomodation_id = intval($meta_values['booking_accomodation_id']);
                    $booking_start_date = $meta_values['booking_start_date'];
                    $booking_end_date = $meta_values['booking_end_date'];
                    $accommodation_metaboxes = get_post_meta($booking_accomodation_id, 'zamhb_accomodation_metaboxes', true);
                    $total_rooms = $accommodation_metaboxes['total_rooms'] ?? 1;

                    $booked_accomodation_ids = [];
                    $accomodation_id = ZAMHB_Helper::get_main_post_id_for_translated($accomodation_id);

                    $booking_accomodation_id = ZAMHB_Helper::get_main_post_id_for_translated($booking_accomodation_id);
                    
                    if ($accomodation_id == $booking_accomodation_id) {

                        // Convert dates to DateTime objects
                        $start_date = new DateTime($booking_start_date);
                        $end_date = new DateTime($booking_end_date);
                        $booked_id = get_the_ID();
                        $booking_metas = get_post_meta($booked_id, 'zamhb_booking_metaboxes', true);
                        $booked_room_quantity = isset($booking_metas['room_quantity']) ? intval($booking_metas['room_quantity']) : 1;
                        $booking_start_time = isset($booking_metas['booking_start_time']) ? intval($booking_metas['booking_start_time']) : '';
                        $booking_end_time = isset($booking_metas['booking_end_time']) ? intval($booking_metas['booking_end_time']) : '';

                        $checked_in_out_dates['checked_in'][] = $booking_start_date;
                        $checked_in_out_dates['checked_out'][] = $booking_end_date;

                       
                        if($booking_start_date !== $booking_end_date) {
                            $actual_end_date = (clone $end_date)->modify('-1 day');
                        }else{
                            $actual_end_date = (clone $end_date)->modify('+1 day');
                        }

                        
                        $period = new DatePeriod($start_date, new DateInterval('P1D'), $actual_end_date->modify('+1 day'));

                        foreach ($period as $date) {
                            $formatted_date = $date->format('Y-m-d');

                            if (!isset($total_room_bookings_per_date[$formatted_date])) {
                                $total_room_bookings_per_date[$formatted_date] = 0;
                            }

                            $total_room_bookings_per_date[$formatted_date] += $booked_room_quantity;
                        }

                        if($booking_start_date === $booking_end_date) {
                            array_pop($total_room_bookings_per_date);
                        }

                    }
                }
            }
        }

        
        $total_booked_rooms_in_date_ranges = 0;
        $dates = [];

      
        foreach ($total_room_bookings_per_date as $date => $total_booked_rooms) {
        
            
            $available_slots = apply_filters(
                'zamhb_available_slots_in_booked_dates_loop',
                false,
                $date,
                $total_booked_rooms,
                $accomodation_id
            );

    
            if($available_slots) {
                $total_booked_rooms = 0;
            }
            
            if ($allowed_total_rooms <= $total_booked_rooms) {
                $date = new DateTime($date);
                $booked_dates[] = $date->format('Y, m, d');
                array_push($dates, array('dates' => $date, 'total_booked_rooms_in_date_ranges' => $total_booked_rooms));
            }
            
        }


        // Apply filter hook to allow external modifications
		$booked_dates = apply_filters('zamhb_modify_booked_dates', $booked_dates, $accomodation_id);

		$checked_in_out_dates = apply_filters('zamhb_modify_checked_in_out_dates', $checked_in_out_dates, $accomodation_id);

        $all_dates = [
            'checked_in_out_dates'  => $checked_in_out_dates,
            'booked_dates'  => $booked_dates,
            'holiday_dates' => $finally_holidays,
            'allowed_check_in_day' => '',
            'single_day' => false,
            'min_nights' => $min_max_nights_settings['required_min_nights'],
            'max_nights' => $min_max_nights_settings['required_max_nights'],
            
            'session_min_nights_rules' => $session_min_nights_rules,
            'total_room_bookings_per_date' => $total_room_bookings_per_date,
        ];

        $all_dates = apply_filters('zamhb_get_disabled_dates_in_search', $all_dates, $accomodation_id, $accomodation_metas);


        if(isset($_POST['action']) && $_POST['action'] == 'zamhb_get_disabled_dates_by_accomodation_id'){
            wp_send_json_success($all_dates);
            wp_die();
        }else{
            return $all_dates;
        }
        
    }
    
    public function zamhb_generate_dates_from_date_ranges($start_date, $end_date){
       

        $start = DateTime::createFromFormat('Y, m, d', $start_date);
        $end = DateTime::createFromFormat('Y, m, d', $end_date);
        $end->modify('+1 day'); // Include the end date in the range

        $interval = new DateInterval('P1D'); // 1-day interval
        $daterange = new DatePeriod($start, $interval, $end);

        $dates_array = [];

        foreach ($daterange as $date) {
            $dates_array[] = $date->format('Y, m, d');
        }
        return $dates_array;
    }

    /**
     * Booking Blocked Dates ("holidays") from the settings, normalised once.
     *
     * The calendar expands these per accommodation on every request; the search
     * loops over every accommodation, so it reads the option once and keeps the
     * rules as [ accomodation_ids, dates ] pairs instead of re-expanding the
     * same ranges for each room.
     *
     * An empty accomodation_ids list means the rule closes every accommodation,
     * which is the same reading used in zamhb_get_disabled_dates_by_accomodation_id().
     */
    private function zamhb_get_blocked_date_rules() {

        $zamhb_settings = get_option('zamhb_settings', []);
        $holidays      = isset($zamhb_settings['holidays']) ? $zamhb_settings['holidays'] : [];
        $rules         = [];

        if (empty($holidays) || !is_array($holidays)) {
            return $rules;
        }

        foreach ($holidays as $holiday) {
            $accommodation_ids = $holiday['accomodation-ids'] ?? [];
            $holiday_date      = $holiday['holiday-date'] ?? null;

            if (empty($holiday_date)) {
                continue;
            }

            $dates = [];

            if (is_array($holiday_date) && isset($holiday_date['from'], $holiday_date['to'])) {
                $start = DateTime::createFromFormat('Y-m-d', $holiday_date['from']);
                $end   = DateTime::createFromFormat('Y-m-d', $holiday_date['to']);

                if ($start && $end) {
                    $end->modify('+1 day'); // Include end date
                    $dateRange = new DatePeriod($start, new DateInterval('P1D'), $end);

                    foreach ($dateRange as $date) {
                        $dates[] = $date->format('Y-m-d');
                    }
                }
            } else {
                $dates[] = $holiday_date;
            }

            if (empty($dates)) {
                continue;
            }

            $rules[] = [
                'accomodation_ids' => is_array($accommodation_ids) ? $accommodation_ids : [],
                'dates'            => $dates,
            ];
        }

        return $rules;
    }

    /**
     * Every date of a stay, checkout day included.
     *
     * Inclusive on purpose: get_holiday_dates_in_date_ranges() — the check that
     * rejects the booking on submit — builds its range the same way, so search
     * hides exactly what booking would refuse.
     */
    private function zamhb_get_dates_in_range($start_date, $end_date) {

        $dates = [];

        if (empty($start_date) || empty($end_date) || !strtotime($start_date) || !strtotime($end_date)) {
            return $dates;
        }

        $current_date = new DateTime($start_date);
        $end_date_obj = new DateTime($end_date);

        while ($current_date <= $end_date_obj) {
            $dates[] = $current_date->format('Y-m-d');
            $current_date->modify('+1 day');
        }

        return $dates;
    }

    /**
     * Does any Booking Blocked Date rule close this accommodation inside the stay?
     */
    private function zamhb_is_blocked_in_date_range($accomodation_id, $range_dates, $rules) {

        if (empty($range_dates)) {
            return false;
        }

        foreach ($rules as $rule) {

            // Empty list = the rule applies to all accommodations.
            if (!empty($rule['accomodation_ids']) && !in_array($accomodation_id, $rule['accomodation_ids'])) {
                continue;
            }

            if (array_intersect($range_dates, $rule['dates'])) {
                return true;
            }
        }

        return false;
    }

    public function zamhb_get_available_accomodation_ids($start_date, $end_date, $adult_quantity = 0, $children_quantity = 0, $rooms_quantity = 0) {
        $available_accomodation_ids = [];
    
        if ($start_date && $end_date) {
    
            // Step 1: Get all accommodation IDs
            $accomodations_args = array(
                'post_type'      => 'zamhb_accomodation',
                'posts_per_page' => -1,
                'fields'         => 'ids',
            );

           
            $accomodations_args = apply_filters('zamhb_search_accomodations_query_args', $accomodations_args, $start_date, $end_date);

            $accomodations = new WP_Query($accomodations_args);
    
            if ($accomodations->have_posts()) {
                $accomodation_ids = $accomodations->posts;
    
                
                $bookings_args = array(
                    'post_type'      => 'zamhb_booking',
                    'posts_per_page' => -1,
                    'post_status'    => ['publish', 'deposit-payment', 'pending', 'processing', 'on-hold', 'completed'],
                    'fields' => 'ids',
                    'no_found_rows'  => true,
                    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Date-overlap lookup on the booking end date.
                    'meta_query'     => ZAMHB_Booking_Index::ending_on_or_after_query( $start_date ),
                );
    
                $bookings = new WP_Query($bookings_args);
                update_meta_cache( 'post', $bookings->posts );
                $accommodation_bookings = array(); // [accommodation_id => total_booked_rooms]
                $booked_accomodation_ids = array();
    
                if ($bookings->have_posts()) {
                    while ($bookings->have_posts()) {
                        $bookings->the_post();
    
                        $meta_values = get_post_meta(get_the_ID(), 'zamhb_booking_metaboxes', true);
                        if (!is_array($meta_values)) continue;
    
                        $booking_accomodation_id = intval($meta_values['booking_accomodation_id']);
                        $booking_start_date = $meta_values['booking_start_date'];
                        $booking_end_date = $meta_values['booking_end_date'];
                        $booking_room_quantity = isset($meta_values['room_quantity']) ? intval($meta_values['room_quantity']) : 1;
                        $booking_status = isset($meta_values['booking_status']) ? $meta_values['booking_status'] : '';
                        $valid_statuses = array('deposit-payment', 'pending', 'processing', 'on-hold', 'completed');
    
                        // Only count if booking status is valid and dates overlap
                        // (checkout day is available for the next guest's check-in).
                        if (
                            in_array($booking_status, $valid_statuses) &&
                            $start_date < $booking_end_date &&
                            $end_date > $booking_start_date
                        ) {
                            if (!isset($accommodation_bookings[$booking_accomodation_id])) {
                                $accommodation_bookings[$booking_accomodation_id] = 0;
                            }
    
                            $accommodation_bookings[$booking_accomodation_id] += $booking_room_quantity;
                        }
                    }
                    wp_reset_postdata();
    
                    // Step 3: Mark accommodations as fully booked
                    foreach ($accommodation_bookings as $accommodation_id => $booked_rooms) {
                        $accomodation_metaboxes = get_post_meta($accommodation_id, 'zamhb_accomodation_metaboxes', true);
                        $total_rooms = !empty($accomodation_metaboxes['total_rooms']) ? intval($accomodation_metaboxes['total_rooms']) : 1;
    
                        if ($booked_rooms >= $total_rooms) {
                            $booked_accomodation_ids[] = $accommodation_id;
                        }
                    }
    
                    
                    $available_accomodation_ids = array_diff($accomodation_ids, $booked_accomodation_ids);
                } else {
                   
                    $available_accomodation_ids = $accomodation_ids;
                }
    
                
                if (!empty($available_accomodation_ids)) {
                    foreach ($available_accomodation_ids as $key => $available_accomodation_id) {
                        $accomodation_metaboxes = get_post_meta($available_accomodation_id, 'zamhb_accomodation_metaboxes', true);
    
                        $total_capacity = !empty($accomodation_metaboxes['total_capacity']) ? intval($accomodation_metaboxes['total_capacity']) : 1;
                        $adult_capacity = !empty($accomodation_metaboxes['adult_capacity']) ? intval($accomodation_metaboxes['adult_capacity']) : 0;
                        $children_capacity = !empty($accomodation_metaboxes['children_capacity']) ? intval($accomodation_metaboxes['children_capacity']) : 0;
                        $total_rooms = !empty($accomodation_metaboxes['total_rooms']) ? intval($accomodation_metaboxes['total_rooms']) : 1;
                        if(empty($adult_capacity)) {
                            $adult_capacity = $total_capacity;
                        }
                        if(empty($children_capacity)) {
                            $children_capacity = $total_capacity;
                        }
                        
                        if (
                            $adult_quantity > $adult_capacity ||
                            $children_quantity > $children_capacity ||
                            $rooms_quantity > $total_rooms
                        ) {
                            unset($available_accomodation_ids[$key]);
                        }
                    }
                }

               
                if (!empty($available_accomodation_ids)) {

                    $blocked_rules = $this->zamhb_get_blocked_date_rules();

                    if (!empty($blocked_rules)) {

                        $range_dates = $this->zamhb_get_dates_in_range($start_date, $end_date);

                        foreach ($available_accomodation_ids as $key => $available_accomodation_id) {
                            if ($this->zamhb_is_blocked_in_date_range($available_accomodation_id, $range_dates, $blocked_rules)) {
                                unset($available_accomodation_ids[$key]);
                            }
                        }
                    }
                }
            }
        }

       
        return apply_filters('zamhb_available_accomodation_ids', $available_accomodation_ids, $start_date, $end_date, $adult_quantity, $children_quantity, $rooms_quantity);
    }
    
    public function zamhb_register_page_template($templates) {
        $templates['zamzam-hotel-booking-search.php'] = 'Zamzam Hotel Booking Search';
        $templates['zamzam-hotel-booking-search-result.php'] = 'Zamzam Hotel Booking Search Result';
        return $templates;
    }

    public function zamhb_load_template($template) {
        
        global $post;
    
        if (is_page() && $post->post_type == 'page') {
            $template_meta = get_post_meta($post->ID, '_wp_page_template', true);
            

            if ($template_meta == 'zamzam-hotel-booking-search.php') {
    
                $plugin_template = ZAMHB_PATH . '/public/templates/zamzam-hotel-booking-search.php';
                $theme_template = get_stylesheet_directory() . '/zamzam-hotel-booking-booking/zamzam-hotel-booking-search.php';
                $child_theme_template = get_template_directory() . '/zamzam-hotel-booking-booking/zamzam-hotel-booking-search.php';
    
                if (file_exists($theme_template)) {
                    $template = $theme_template;
                } elseif (file_exists($child_theme_template)) {
                    $template = $child_theme_template;
                } else {
                    $template = $plugin_template;
                }
    
            }

            if ($template_meta == 'zamzam-hotel-booking-search-result.php') {
    
                $plugin_template = ZAMHB_PATH . '/public/templates/zamzam-hotel-booking-search-result.php';
                $theme_template = get_stylesheet_directory() . '/zamzam-hotel-booking-booking/zamzam-hotel-booking-search-result.php';
                $child_theme_template = get_template_directory() . '/zamzam-hotel-booking-booking/zamzam-hotel-booking-search-result.php';
    
                if (file_exists($theme_template)) {
                    $template = $theme_template;
                } elseif (file_exists($child_theme_template)) {
                    $template = $child_theme_template;
                } else {
                    $template = $plugin_template;
                }
    
            }

        
        }
        return $template;
    }

}


ZAMHB_Search::instance();