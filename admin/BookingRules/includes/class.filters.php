<?php
namespace Zamhb\Admin\BookingRules;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

/**
 * Feed the Booking Rules tab's tables into the filters core already asks.
 *
 * Each group of filters is only registered for a feature the bundled module owns; while
 * the matching standalone add-on is active it answers these same filters itself and this
 * class stays out of the way.
 */
class Booking_Rules_Filters {

    public function __construct() {

        if ( Booking_Rules::owns_nights() ) {
            add_filter('zamhb_is_global_source_for_min_max', [$this, 'add_source_type'], 10, 3);
            add_filter('zamhb_min_max_settings', [$this, 'add_min_max_settings'], 10, 3);
            add_filter('zamhb_min_max_nights_settings_before_search', [$this, 'add_min_max_settings'], 10, 3);
            add_filter('zamhb_min_max_global_settings_localize', [$this, 'add_min_max_global_settings'], 10, 3);
            add_filter('zamhb_min_max_global_settings_in_searach', [$this, 'add_min_max_global_settings'], 10, 3);
        }

        if ( Booking_Rules::owns_check_in_day() ) {
            add_filter('zamhb_booking_allowed_check_in_day', [$this, 'add_allowed_check_in_day'], 10, 3);
            add_filter('zamhb_get_disabled_dates_in_search', [$this, 'add_allowed_check_in_day_in_search'], 15, 3);
            add_filter('zamhb_week_settings', [$this, 'add_week_settings']);
        }
    }

    public function add_source_type($is_global_source_for_min_max, $accomodation_id, $accomodation_metaboxes) {
        
         return true;
    }

    public function add_min_max_global_settings($min_max_settings) {

         $min_max_settings = array_merge( (array) $min_max_settings, Booking_Rules::get_settings() );

        
         $rule_min_nights = Booking_Rules::get_min_nights_for_accomodation( 0 );
         $rule_max_nights = Booking_Rules::get_max_nights_for_accomodation( 0 );

         if ( $rule_min_nights !== null ) {
             $min_max_settings['required_min_nights'] = $rule_min_nights;
         }

         if ( $rule_max_nights !== null ) {
             $min_max_settings['required_max_nights'] = $rule_max_nights;
         }

         return $min_max_settings;
    }

    public function add_min_max_settings($min_max_settings, $accomodation_id, $accomodation_metaboxes) {

        $rule_min_nights = Booking_Rules::get_min_nights_for_accomodation( $accomodation_id );
        $rule_max_nights = Booking_Rules::get_max_nights_for_accomodation( $accomodation_id );

        $min_max_settings['required_min_nights'] = ( $rule_min_nights !== null ) ? $rule_min_nights : 1;
        $min_max_settings['required_max_nights'] = ( $rule_max_nights !== null ) ? $rule_max_nights : 999;

        return $min_max_settings;
    }

   
    public function add_allowed_check_in_day($allowed_check_in_day, $accomodation_id, $accomodation_metaboxes) {

        $days = Booking_Rules::get_check_in_days_for_accomodation( $accomodation_id );

        return ! empty( $days ) ? implode( ',', $days ) : 'all';
    }

   
    public function add_allowed_check_in_day_in_search($all_dates, $accomodation_id, $accomodation_metas) {

        $all_dates['allowed_check_in_day'] = Booking_Rules::get_check_in_days_for_accomodation( $accomodation_id );

        return $all_dates;
    }

    public function add_week_settings($week_settings) {
        return array_merge( (array) $week_settings, Booking_Rules::get_week_settings() );
    }
}

new Booking_Rules_Filters();
