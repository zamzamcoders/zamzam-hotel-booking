<?php
namespace Zamhb\Admin\Classes;

use DateInterval;
use DatePeriod;
use DateTime;
use SureCart\Support\Currency;
use WP_Query;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Class CoreEngine
 *
 * Core price, currency, session, and booking calculation engine.
 *
 * @package Zamhb\Admin\Classes
 */
class CoreEngine {

    private static $_instance = null;

    /** Sessions (seasons) are read once per request - see get_zamhb_all_sessions(). */
    private static $sessions_cache = null;

	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

    public function __construct() {}

    public function zamhb_send_html_email($to, $subject, $message, $from_name = '', $from_email = '') {

        if (!function_exists('wp_mail')) {
            return false;
        }

       
        if ( ! function_exists( 'zamhb_html_email_filter_calback' ) ) {
            function zamhb_html_email_filter_calback(){
                return 'text/html';
            }
        }

        
        add_filter('wp_mail_content_type', 'zamhb_html_email_filter_calback');
    
        
        $headers = array();
        $headers[] = "From: {$from_name} <{$from_email}>";
        $headers[] = "Reply-To: {$from_email}";
    
       
        $sent = wp_mail($to, $subject, $message, $headers);
    
        
        remove_filter('wp_mail_content_type', 'zamhb_html_email_filter_calback');
        
       
        return $sent;
    }

    public function get_zamhb_currency_symbol(){

        $zamhb_settings = get_option( 'zamhb_settings' ,[]);
        $booking_type = isset($zamhb_settings['booking-type']) ? $zamhb_settings['booking-type'] : '';

        if( !empty($zamhb_settings['currency_symbol']) ){
            $currency_symbol = $zamhb_settings['currency_symbol'];
        }else if($booking_type == 'woocommerce' && class_exists('woocommerce')){
            $currency_symbol = get_woocommerce_currency_symbol();
        }else {
            $currency_symbol = '$';
        }

        $currency_symbol = apply_filters('zamhb_currency_symbol', $currency_symbol, $booking_type);

        return $currency_symbol;
    }

    public function get_zamhb_currency_position(){

        $currency_position = 'left';
        
        $zamhb_settings = get_option( 'zamhb_settings' ,[]);
        if(isset($zamhb_settings['currency_position']) && !empty($zamhb_settings['currency_position'])){
            $currency_position = $zamhb_settings['currency_position'];
        }

        return $currency_position;
    }

    public function get_zamhb_default_start_end_date(){
        $today_date = gmdate('Y-m-d'); // Get today's date

      
        $date = new DateTime($today_date);

       
        $date->modify('+1 day');

       
        $tomorrow_date = $date->format('Y-m-d');

        return array(
            'start_date' => $today_date,
            'end_date' => $tomorrow_date
        );
    }


    public function has_upcoming_or_current_session_price($accomodation_id, $start_date, $end_date, $night = 1, $adult = 1, $children = '') {
        $metaboxes = get_post_meta($accomodation_id, 'zamhb_accomodation_metaboxes', true);
        $regular_price = !empty($metaboxes['regular_price']) ? $metaboxes['regular_price'] : 0;

        // Get all sessions
        $qargs = array(
            'post_type'      => 'zamhb_session',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
        );
        $query = new WP_Query($qargs);

        $sessions = [];
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                $metaboxes = maybe_unserialize(get_post_meta($post_id, 'zamhb_session_metaboxes', true));

                if (empty($metaboxes['start_date']) || empty($metaboxes['end_date'])) continue;

                $sessions[] = [
                    'id'                 => $post_id,
                    'start_date'         => $metaboxes['start_date'],
                    'end_date'           => $metaboxes['end_date'],
                    'price'              => $metaboxes['session_price'] ?? $regular_price,
                    'accomodation_ids'   => $metaboxes['accomodation_ids'] ?? [],
                ];
            }
            wp_reset_postdata();
        }

      
        $period = new DatePeriod(
            new DateTime($start_date),
            new DateInterval('P1D'),
            (new DateTime($start_date) == new DateTime($end_date))
                ? (new DateTime($end_date))->modify('+1 day')
                : new DateTime($end_date)
        );

        $total_nights = iterator_count($period);

        foreach ($period as $day) {
            $current_date = $day->format('Y-m-d');
            $current_day_name = strtolower($day->format('l'));
            foreach ($sessions as $session) {

                if(empty($session['accomodation_ids'])){
                    continue;
                }

                if (!empty($session['accomodation_ids']) && !in_array($accomodation_id, $session['accomodation_ids'])) {
                    continue;
                }

                if ($current_date >= $session['start_date'] && $current_date <= $session['end_date'] && $this->zamhb_session_applies_on_day($session, $current_day_name)) {

                    $has_special_price = !empty($session['price']) && $session['price'] != $regular_price;

                    /**
                     * Whether this season changes the price of the stay.
                     *
                     * @param bool  $has_special_price Season price differs from the regular price.
                     * @param array $session           Season data (id, start_date, end_date, price, accomodation_ids).
                     * @param array $context           accomodation_id, date, total_nights, adult, children.
                     */
                    $has_special_price = apply_filters( 'zamhb_session_has_special_price', $has_special_price, $session, array(
                        'accomodation_id' => $accomodation_id,
                        'date'            => $current_date,
                        'total_nights'    => $total_nights,
                        'adult'           => $adult,
                        'children'        => $children,
                    ) );

                    if ($has_special_price) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    /**
     * Whether a season covers the given weekday. Seasons apply on every day
     * unless an extension narrows them down.
     */
    public function zamhb_session_applies_on_day( $session, $day_name ) {
        return (bool) apply_filters( 'zamhb_session_applies_on_day', true, $session, $day_name );
    }

    public function get_zamhb_price_by_session($accomodation_id, $start_date, $end_date, $night = '', $adult = '', $children = '') {
    
        $metaboxes = get_post_meta($accomodation_id, 'zamhb_accomodation_metaboxes', true);
        $regular_price = !empty($metaboxes['regular_price']) ? $metaboxes['regular_price'] : 0;

       
        $accomodation_day_wise = ( is_array( $metaboxes ) && ! empty( $metaboxes['day_wise_price'][0] ) && is_array( $metaboxes['day_wise_price'][0] ) )
            ? $metaboxes['day_wise_price'][0]
            : [];
        $non_season_night_price = (float) $this->get_zamhb_price( $start_date, $end_date, $accomodation_id, false, $night, $adult, $children );

        // Get all sessions
        $qargs = array(
            'post_type'      => 'zamhb_session',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
        );
        $query = new WP_Query($qargs);

        $sessions = [];
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                $metaboxes = maybe_unserialize(get_post_meta($post_id, 'zamhb_session_metaboxes', true));

                if (empty($metaboxes['start_date']) || empty($metaboxes['end_date'])) continue;

                $sessions[] = [
                    'id'                 => $post_id,
                    'start_date'         => $metaboxes['start_date'],
                    'end_date'           => $metaboxes['end_date'],
                    'price'              => $metaboxes['session_price'] ?? $regular_price,
                    'accomodation_ids'   => $metaboxes['accomodation_ids'] ?? [],
                ];
            }
            wp_reset_postdata();
        }

       
        $period = new DatePeriod(
            new DateTime($start_date),
            new DateInterval('P1D'),
            (new DateTime($start_date) == new DateTime($end_date))
                ? (new DateTime($end_date))->modify('+1 day') // same-day booking
                : new DateTime($end_date) // exclude checkout
        );

        $total_nights = iterator_count($period);
        $per_day_prices = [];


        foreach ($period as $day) {
            $current_date = $day->format('Y-m-d');
            $current_day_name = strtolower($day->format('l'));
            $matched_price = ! empty( $accomodation_day_wise[ $current_day_name ] )
                ? (float) $accomodation_day_wise[ $current_day_name ]
                : $non_season_night_price;

            foreach ($sessions as $session) {


                if(empty($session['accomodation_ids'])){
                    continue;
                }

                if (!empty($session['accomodation_ids']) && !in_array($accomodation_id, $session['accomodation_ids'])) {
                    continue;
                }

                if ($current_date >= $session['start_date'] && $current_date <= $session['end_date'] && $this->zamhb_session_applies_on_day($session, $current_day_name)) {

                    /**
                     * Nightly rate a season charges for one night of the stay.
                     *
                     * @param float $price   Season price.
                     * @param array $session Season data (id, start_date, end_date, price, accomodation_ids).
                     * @param array $context accomodation_id, date, total_nights, adult, children.
                     */
                    $matched_price = floatval( apply_filters( 'zamhb_session_night_price', floatval($session['price']), $session, array(
                        'accomodation_id' => $accomodation_id,
                        'date'            => $current_date,
                        'total_nights'    => $total_nights,
                        'adult'           => $adult,
                        'children'        => $children,
                    ) ) );
                    break;
                }
            }

            
            

            $per_day_prices[] = $matched_price;
        }

       
        if ( ZAMHB_Helper::zamhb_is_per_stay_pricing( $accomodation_id ) ) {
            $total_price = ! empty( $per_day_prices ) ? (float) reset( $per_day_prices ) : 0;
        } else {
            $total_price = array_sum($per_day_prices);
        }

        $total_price = apply_filters('zamhb_session_price', $total_price);
        return $total_price;
    }

    public function get_zamhb_price($start_date = null, $end_date = null, $accomodation_id = null, $session_price = true, $night = '', $adult = '', $children = '', $sale = true, $single_day = true) {

        if($start_date == null || empty($start_date) || $end_date == null || empty($end_date)){
            $dates = $this->get_zamhb_default_start_end_date();
            $start_date = $dates['start_date'];
            $end_date = $dates['end_date'];
        }

    
        if( $accomodation_id == null || empty($accomodation_id) ){
            global $post;
            $accomodation_id = $post->ID;
        }
        $price = '';
        $metaboxes = get_post_meta($accomodation_id, 'zamhb_accomodation_metaboxes', true);

        $regular_price = !empty($metaboxes['regular_price']) ? $metaboxes['regular_price'] : 0;
        $sale_price = !empty($metaboxes['sale_price']) ? $metaboxes['sale_price'] : 0;

        if($single_day){
            $single_day_price = apply_filters( 'zamhb_single_day_price', 0, $accomodation_id);
            $zamhb_single_day_sale_price = apply_filters( 'zamhb_single_day_sale_price', 0, $accomodation_id);
            $regular_price = !empty($single_day_price) ? $single_day_price : $regular_price;
            $sale_price = !empty($zamhb_single_day_sale_price) ? $zamhb_single_day_sale_price : $sale_price;
        }
        
        $price = $regular_price;

        if($sale == true){
            $price = !empty($sale_price) ? $sale_price : $regular_price;
        }
      
        if($session_price == true){
            $session_price = $this->get_zamhb_price_by_session($accomodation_id, $start_date, $end_date, $night, $adult, $children);
            $price = !empty($session_price) ? $session_price : $price;
        }

        $price = apply_filters('zamhb_price', $price);

        return $price;
    }

    public function zamhb_price ($price, $currency_symbol = NULL){

        if( empty($currency_symbol) ) {
            // Get the currency symbol
            $currency_symbol = $this->get_zamhb_currency_symbol();
        }
       
        
        $currency_position = $this->get_zamhb_currency_position();

        $zamhb_settings = get_option('zamhb_settings');
        $booking_type = isset($zamhb_settings['booking-type']) ? $zamhb_settings['booking-type'] : 'woocommerce';
        
        
        if($booking_type == 'woocommerce' && class_exists('WooCommerce')){
            $price = wc_price($price, []);
            return $price;
        }else{
            if(!empty($price)){
                $price = number_format($price,2);
            }
            $price_html = $currency_symbol . $price;
            if($currency_position == 'right') {
                $price_html = $price . $currency_symbol;
            }
        }
        return $price_html;
    }
    
    public function get_zamhb_price_html($start_date = null, $end_date = null, $accomodation_id = null, $show_currency = true, $include_single_day_price = true, $include_day_wise_price = true, $include_session_price = true, $format = 'sale') {
        
        if($start_date == null || empty($start_date) || $end_date == null || empty($end_date)){
            $dates = $this->get_zamhb_default_start_end_date();
            $start_date = $dates['start_date'];
            $end_date = $dates['end_date'];
        }

        $zamhb_settings = get_option('zamhb_settings');
        $booking_type = isset($zamhb_settings['booking-type']) ? $zamhb_settings['booking-type'] : 'woocommerce';
        
        $is_wc_price = false;
        if($booking_type == 'woocommerce' && class_exists('WooCommerce')){
            $is_wc_price = true;
        }
    
       
        $currency_symbol = $this->get_zamhb_currency_symbol();
    
       
        $regular_price = $this->get_zamhb_price($start_date, $end_date, $accomodation_id, false, '', '', '', false);
        $sale_price = $this->get_zamhb_price($start_date, $end_date, $accomodation_id, false, '', '', '', true);

        $prices = [
                'regular_price' => $regular_price,
                'sale_price' => $sale_price
            ];

        $day_wise_price = $this->get_zamhb_day_wise_price($start_date, $end_date, $accomodation_id, false, 1, 1, 0);

        $has_session_price = $this->has_upcoming_or_current_session_price($accomodation_id, $start_date, $end_date, 1, 1, 0);
        
        if ($has_session_price && $include_session_price) {
            $include_session_price = true;
        } else {
            $include_session_price = false;
        }

        
        $session_price = $this->get_zamhb_price_by_session($accomodation_id, $start_date, $end_date);
        $single_day_price = apply_filters( 'zamhb_single_day_price', 0, $accomodation_id );
    
        // Determine the price to use
        if ($include_session_price === true && !empty($session_price) && ($session_price !== $regular_price && $session_price !== $sale_price)) {
            $price = $session_price;
        } elseif ($include_day_wise_price === true && !empty($day_wise_price) && ($day_wise_price !== $regular_price && $day_wise_price !== $sale_price)) {
            $price = $day_wise_price;
        } elseif ($include_single_day_price === true && !empty($single_day_price) && ($single_day_price !== $regular_price && $single_day_price !== $sale_price)) {
            $price = $single_day_price;
        } else {
            if(!empty($sale_price ) && $sale_price !== $regular_price){
                if($format == 'sale'){
                    $price = $prices;
                }else{
                    $price = $sale_price;
                }
            }else{
                $price = $regular_price;
            }
        }

        
        
        if (empty($price)) {
            return '';
        }

        return $this->zamhb_render_price_html( $price, $show_currency, $currency_symbol, $is_wc_price );
    }

    /**
     * Turns a price value into the plugin's price markup.
     *
     * $price is either a single amount or a ['regular_price' => .., 'sale_price' => ..]
     * pair, which renders as a struck through regular price next to the sale one.
     */
    public function zamhb_render_price_html( $price, $show_currency = true, $currency_symbol = null, $is_wc_price = null ) {

        if ( $currency_symbol === null ) {
            $currency_symbol = $this->get_zamhb_currency_symbol();
        }

        if ( $is_wc_price === null ) {
            $zamhb_settings = get_option('zamhb_settings');
            $booking_type = isset($zamhb_settings['booking-type']) ? $zamhb_settings['booking-type'] : 'woocommerce';
            $is_wc_price = ( $booking_type == 'woocommerce' && class_exists('WooCommerce') );
        }

       
        $currency_position = $this->get_zamhb_currency_position();
        $price_html = '';
        $price = apply_filters('zamhb_price_html_price', $price);

        if ( is_array( $price ) ) {
            // Regular & Sale Price
            $regular_price = $price['regular_price'];
            $sale_price    = $price['sale_price'];

            if ( $show_currency && !$is_wc_price ) {
                if ( $currency_position == 'right' ) {
                    $regular_price = $regular_price . $currency_symbol;
                    $sale_price    = $sale_price . $currency_symbol;
                } else {
                    $regular_price = $currency_symbol . $regular_price;
                    $sale_price    = $currency_symbol . $sale_price;
                }
            }

            if($is_wc_price){
                $regular_price = wc_price($regular_price, []);
                $sale_price = wc_price($sale_price, []);
            }

            $price_html  = '<span class="zamhb-price">';
            $price_html .= '<del aria-hidden="true"><span class="zamhb-price-amount amount"><bdi>' . $regular_price . '</bdi></span></del>';
            $price_html .= '<span class="screen-reader-text">Original price was: ' . $regular_price . '.</span>';
            $price_html .= '<ins aria-hidden="true"><span class="zamhb-price-amount amount"><bdi>' . $sale_price . '</bdi></span></ins>';
            $price_html .= '<span class="screen-reader-text">Current price is: ' . $sale_price . '.</span>';
            $price_html .= '</span>';

        } else {
            
            $single_price = $price;

            if ( $show_currency && !$is_wc_price) {
                if ( $currency_position == 'right' ) {
                    $single_price = $single_price . $currency_symbol;
                } else {
                    $single_price = $currency_symbol . $single_price;
                }
            }

            if($is_wc_price){
                $single_price = wc_price($single_price, []);
            }
            $price_html  = '<span class="zamhb-price">';
            $price_html .= '<span class="zamhb-price-amount amount"><bdi>' . $single_price . '</bdi></span>';
            $price_html .= '</span>';
        }

        $price_html = apply_filters('zamhb_price_html', $price_html, $price);
        return $price_html;
    }
    
    /**
     * Every published session (season), read once per request.
     */
    public function get_zamhb_all_sessions() {

        if ( self::$sessions_cache !== null ) {
            return self::$sessions_cache;
        }

        $sessions = array();

        $query = new WP_Query( array(
            'post_type'      => 'zamhb_session',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
        ) );

        foreach ( $query->posts as $session_post ) {

            $metaboxes = maybe_unserialize( get_post_meta( $session_post->ID, 'zamhb_session_metaboxes', true ) );

            if ( empty( $metaboxes['start_date'] ) || empty( $metaboxes['end_date'] ) ) continue;

            $sessions[] = array(
                'id'               => $session_post->ID,
                'start_date'       => $metaboxes['start_date'],
                'end_date'         => $metaboxes['end_date'],
                'price'            => isset( $metaboxes['session_price'] ) ? $metaboxes['session_price'] : '',
                'accomodation_ids' => isset( $metaboxes['accomodation_ids'] ) ? $metaboxes['accomodation_ids'] : array(),
            );
        }

        self::$sessions_cache = $sessions;

        return $sessions;
    }

    /**
     * Drops the session cache, so a season saved mid request is picked up.
     */
    public static function flush_zamhb_sessions_cache() {
        self::$sessions_cache = null;
    }

    /**
     * Lowest per night price a room can be booked at.
     *
     * The "From" price on room grids, sliders and the single room page carries
     * no date, so it has to be the cheapest rate the room offers across every
     * current and upcoming season - not whichever season happens to cover
     * today, which is what a plain get_zamhb_price() call with no dates returns.
     */
    public function get_zamhb_min_price( $accomodation_id = null, $sale = true, $single_day = true ) {

        if ( empty( $accomodation_id ) ) {
            global $post;
            $accomodation_id = ! empty( $post->ID ) ? $post->ID : 0;
        }

        if ( empty( $accomodation_id ) ) return 0;

        $metaboxes = get_post_meta( $accomodation_id, 'zamhb_accomodation_metaboxes', true );

        
        $regular_price = ! empty( $metaboxes['regular_price'] ) ? $metaboxes['regular_price'] : 0;
        $sale_price    = ! empty( $metaboxes['sale_price'] ) ? $metaboxes['sale_price'] : 0;

        if ( $single_day ) {
            $single_day_price      = apply_filters( 'zamhb_single_day_price', 0, $accomodation_id );
            $single_day_sale_price = apply_filters( 'zamhb_single_day_sale_price', 0, $accomodation_id );
            $regular_price = ! empty( $single_day_price ) ? $single_day_price : $regular_price;
            $sale_price    = ! empty( $single_day_sale_price ) ? $single_day_sale_price : $sale_price;
        }

        $base_price = ( $sale && ! empty( $sale_price ) ) ? $sale_price : $regular_price;

        $candidates = array();

        if ( floatval( $base_price ) > 0 ) {
            $candidates[] = $base_price;
        }

       
        $day_wise_price = ! empty( $metaboxes['day_wise_price'][0] ) ? $metaboxes['day_wise_price'][0] : array();

        if ( is_array( $day_wise_price ) ) {
            foreach ( $day_wise_price as $day_price ) {
                if ( floatval( $day_price ) > 0 ) {
                    $candidates[] = $day_price;
                }
            }
        }

        
        $today = ZAMHB_Helper::zamhb_today();

        foreach ( $this->get_zamhb_all_sessions() as $session ) {

            if ( empty( $session['accomodation_ids'] ) ) continue;
            if ( ! in_array( $accomodation_id, $session['accomodation_ids'] ) ) continue;
            if ( $session['end_date'] < $today ) continue;

            if ( floatval( $session['price'] ) > 0 ) {
                $candidates[] = $session['price'];
            }

            // Extensions add the other rates a season can charge.
            $candidates = (array) apply_filters( 'zamhb_min_price_session_candidates', $candidates, $session, $accomodation_id );
        }

        $min_price = 0;

        foreach ( $candidates as $candidate ) {
            if ( empty( $min_price ) || floatval( $candidate ) < floatval( $min_price ) ) {
                $min_price = $candidate;
            }
        }

        return apply_filters( 'zamhb_min_price', $min_price, $accomodation_id, $candidates );
    }

    /**
     * Price markup for the dateless "From" label - see get_zamhb_min_price().
     */
    public function get_zamhb_min_price_html( $accomodation_id = null, $show_currency = true, $format = 'sale' ) {

        $min_price = $this->get_zamhb_min_price( $accomodation_id );

        if ( empty( $min_price ) ) {
            return '';
        }

        $price = $min_price;

       
        if ( $format == 'sale' ) {
            $regular_min = $this->get_zamhb_min_price( $accomodation_id, false );
            if ( floatval( $regular_min ) > floatval( $min_price ) ) {
                $price = array(
                    'regular_price' => $regular_min,
                    'sale_price'    => $min_price,
                );
            }
        }

        return $this->zamhb_render_price_html( $price, $show_currency );
    }

    public function get_zamhb_day_names_from_date_ranges($start_date, $end_date){
        $period = new DatePeriod(
            new DateTime($start_date),
            new DateInterval('P1D'),
            new DateTime($end_date) // Stop before the end date
        );
    
        $dayNames = [];
        foreach ($period as $date) {
            $dayNames[] = strtolower($date->format('l')); // Convert to lowercase
        }
    
        return $dayNames;
    }

    public function get_zamhb_day_wise_price($start_date, $end_date, $accomodation_id, $fallback_regular_price = true, $night = '', $adult = '', $children = ''){

        if($start_date == null || empty($start_date)  || $end_date == null || empty($end_date) || $accomodation_id == null || empty($accomodation_id)) return 0;
        

        $regular_price = $fallback_regular_price == true ? $this->get_zamhb_price($start_date, $end_date, $accomodation_id, false, $night, $adult, $children,) : 0;

        if ($start_date === $end_date) {
          
            $end_date = gmdate('Y-m-d', strtotime($end_date . ' +1 day'));
        }

        $period = new DatePeriod(
            new DateTime($start_date),
            new DateInterval('P1D'),
            new DateTime($end_date) // Stop before the end date
        );
        
        $dayNames = [];
        $days_count = 0;
        foreach ($period as $date) {
            $dayNames[] = strtolower($date->format('l')); // Convert to lowercase
            $days_count++;
        }

       
        
        $metaboxes = get_post_meta($accomodation_id, 'zamhb_accomodation_metaboxes', true);
        $day_wise_price = isset($metaboxes['day_wise_price']) && !empty($metaboxes['day_wise_price']) ? $metaboxes['day_wise_price'] : '';

       
        $is_per_stay = ZAMHB_Helper::zamhb_is_per_stay_pricing($accomodation_id, $metaboxes);

        $price_by_day = 0;
    
        if(!empty($day_wise_price) && isset($day_wise_price[0]) && !empty($day_wise_price[0])){
            $day_wise_price = $day_wise_price[0];
            $dayNames = $is_per_stay ? array_slice($dayNames, 0, 1) : $dayNames;

            foreach ($dayNames as $key => $day) {
                if( !empty($day_wise_price[$day]) ){
                    $price_by_day += $day_wise_price[$day];
                }else{
                    $price_by_day += $regular_price;
                }
                
            }
        }else{
            
            $price_by_day = $is_per_stay ? $regular_price : $regular_price * $days_count;
            
        }
        $price_by_day = apply_filters('zamhb_day_wise_price', $price_by_day);
        return $price_by_day;
    }
}
CoreEngine::instance();

// Backward compatibility class alias.
if ( ! class_exists( 'ZAMHB_Core' ) ) {
    class_alias( 'Zamhb\Admin\Classes\CoreEngine', 'ZAMHB_Core' );
}






















