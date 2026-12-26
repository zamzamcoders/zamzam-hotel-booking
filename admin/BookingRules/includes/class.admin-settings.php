<?php
namespace Zamhb\Admin\BookingRules;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( class_exists( 'Zamhb\Admin\BookingRules\Booking_Rules' ) ) {

   
    add_filter( 'zamhb_zamhb_settings_sections', function( $sections ){

        if ( ! is_array( $sections ) ) {
            return $sections;
        }

        $owns_nights       = Booking_Rules::owns_nights();
        $owns_check_in_day = Booking_Rules::owns_check_in_day();

       
        if ( $owns_nights ) {
            Booking_Rules::migrate_global_nights();
        }

        if ( $owns_check_in_day ) {
            Booking_Rules::migrate_check_in_day_meta();
        }

        $accomodations_field = array(
            'id'            => 'accomodations',
            'type'          => 'checkbox',
            'title'         => 'Accomodations',
            'class'         => 'zamhb-nights-rule-accomodations',
            'options'       => 'zamhb_booking_rules_accomodation_options',
            'default'       => array( Booking_Rules::TARGET_ALL ),
            'empty_message' => 'No accomodation found. Publish an accomodation first.',
        );

        $fields = array();

        if ( $owns_nights ) {

            $fields[] = array(
                'type'    => 'subheading',
                'content' => 'Minimum Nights',
            );
            $fields[] = array(
                'id'           => Booking_Rules::MIN_RULES_FIELD,
                'type'         => 'repeater',
                'title'        => 'Minimum Nights Rules',
                'help'         => 'Counted in nights, not calendar days — 3 nights means check-out 3 days after check-in. Tick "All" for a site wide minimum, or pick accomodations to set one for them only. A rule that picks accomodations beats an "All" rule; if several still apply, the highest wins. A season can require a longer stay for its own dates — whichever is stricter applies.',
                'button_title' => 'Add Rule',
                'fields'       => array(
                    array(
                        'id'      => 'min_nights',
                        'type'    => 'number',
                        'title'   => 'Minimum Nights',
                        'default' => 1,
                        'min'     => 1,
                    ),
                    $accomodations_field,
                ),
            );

            $fields[] = array(
                'type'    => 'subheading',
                'content' => 'Maximum Nights',
            );
            $fields[] = array(
                'id'           => Booking_Rules::MAX_RULES_FIELD,
                'type'         => 'repeater',
                'title'        => 'Maximum Nights Rules',
                'help'         => 'The longest stay a guest can book. Tick "All" for a site wide cap, or pick accomodations to cap only those. A rule that picks accomodations beats an "All" rule; if several still apply, the lowest wins. Leave the table empty for no limit.',
                'button_title' => 'Add Rule',
                'fields'       => array(
                    array(
                        'id'      => 'max_nights',
                        'type'    => 'number',
                        'title'   => 'Maximum Nights',
                        'default' => 1,
                        'min'     => 1,
                    ),
                    $accomodations_field,
                ),
            );
        }

        if ( $owns_check_in_day ) {

            $fields[] = array(
                'type'    => 'subheading',
                'content' => 'Check-in Day',
            );
            $fields[] = array(
                'id'           => Booking_Rules::CHECK_IN_DAY_RULES_FIELD,
                'type'         => 'repeater',
                'title'        => 'Check-in Day Rules',
                'help'         => 'Restrict which weekdays a stay may start on. Tick as many days as you like — a guest can then check in on any of them. "All Days" ticks every day at once, which means no restriction; use "Uncheck all" to clear them and pick your own. Tick "All" under Accomodations to apply the rule site wide, or pick accomodations to restrict only those; a rule that picks accomodations beats an "All" rule. Unlike nights there is no stricter of two, so if several rules still apply the first one in the table wins, with all of its days.',
                'button_title' => 'Add Rule',
                'fields'       => array(
                    array(
                        'id'      => 'check_in_day',
                        'type'    => 'checkbox',
                        'title'   => 'Allowed Check-in Days',
                        'class'   => 'zamhb-check-in-day-choices',
                        'inline'  => true,
                        'options' => Booking_Rules::get_check_in_day_options(),
                        'default' => array( Booking_Rules::TARGET_ALL ),
                    ),
                    $accomodations_field,
                ),
            );
            $fields[] = array(
                'id'      => 'string_check_in_day_error_msg',
                'type'    => 'text',
                'title'   => 'Check-in Day Error Message',
                'desc'    => 'Shown when a guest picks a check-in date on a day that is not allowed. The allowed day is appended to it.',
                'default' => Booking_Rules::get_week_field_default( 'string_check_in_day_error_msg', 'Only allowed check in day is :' ),
            );
        }

        
        $fields[] = array(
            'type'    => 'subheading',
            'content' => 'Booking Blocked Dates',
        );
        $fields[] = array(
            'id'        => 'holidays',
            'type'      => 'repeater',
            'title'     => 'Booking Blocked Dates',
            'desc'      => 'Dates added here cannot be booked by guests. Use it for holidays, maintenance or any day you want to keep closed.',
            'fields'    => array(

                array(
                    'id'    => 'holiday-date',
                    'type'  => 'date',
                    'title' => 'Blocked Date',
                    'desc'  => 'Pick a single date, or a from–to range, to block from booking.',
                    'from_to'  => true,
                    'settings' => array(
                        'dateFormat'      => 'yy-mm-dd',
                        'changeMonth'     => true,
                        'changeYear'      => true,
                        'showButtonPanel' => true,
                        'weekHeader'      => 'Week',
                        'monthNamesShort' => array( 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' ),
                        'dayNamesMin'     => array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
                    ),
                ),
                array(
                    'id'    => 'holiday-title',
                    'type'  => 'text',
                    'title' => 'Reason / Title',
                    'desc'  => 'Why these dates are blocked, e.g. "Eid Holiday" or "Maintenance".',
                ),
                array(
                    'id'          => 'accomodation-ids',
                    'type'        => 'select',
                    'title'       => 'Accomodations',
                    'placeholder' => 'Select Accomodations',
                    'desc'  => 'Block these dates only for the selected accomodations. Leave it empty to block for all.',
                    'options'     => 'posts',
                    'multiple'     => true,
                    'chosen'      => false,
                    'query_args'  => array(
                                        'post_type' => 'zamhb_accomodation',
                                        'posts_per_page' => -1,
                                    ),
                ),

            ),
        );

       
        if ( $owns_nights ) {
            $fields[] = array(
                'type'    => 'subheading',
                'content' => 'Global Settings',
            );
            $fields[] = array(
                'id'      => 'calendar_start_date_buffer',
                'type'    => 'number',
                'title'   => 'Calenader Start Date Buffer (+Night)',
                'default' => Booking_Rules::get_field_default( 'calendar_start_date_buffer', 0 ),
            );
        }

        $booking_rules_section = array(
            'title'  => 'Booking Rules',
            'class'  => 'zamzam-hotel-booking-booking-rules-settings',
            'fields' => $fields,
        );

        
        $position = false;
        foreach ( $sections as $index => $section ) {
            if ( isset( $section['title'] ) && $section['title'] === 'Booking' ) {
                $position = $index + 1;
                break;
            }
        }

        if ( $position === false ) {
            $sections[] = $booking_rules_section;
        } else {
            array_splice( $sections, $position, 0, array( $booking_rules_section ) );
        }

        return $sections;

    } );

    
    add_action( 'admin_enqueue_scripts', function(){

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read only page check.
        if ( ! isset( $_GET['page'] ) || sanitize_key( wp_unslash( $_GET['page'] ) ) !== 'zamzam-hotel-booking-settings' ) {
            return;
        }

        wp_enqueue_script( 'jquery-ui-datepicker' );

    } );

   
    add_action( 'admin_enqueue_scripts', function(){

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read only page check.
        if ( ! isset( $_GET['page'] ) || sanitize_key( wp_unslash( $_GET['page'] ) ) !== 'zamzam-hotel-booking-settings' ) {
            return;
        }

        wp_enqueue_style( 'zamhb-booking-rules-admin', ZAMHB_URL . 'admin/booking-rules/assets/css/booking-rules-admin.css', array(), ZAMHB_VERSION );

       
        wp_enqueue_script( 'zamhb-booking-rules-admin', ZAMHB_URL . 'admin/booking-rules/assets/js/booking-rules-admin.js', array( 'jquery', 'zamzam-hotel-booking' ), ZAMHB_VERSION, true );

        wp_localize_script( 'zamhb-booking-rules-admin', 'zamhbBookingRules', array(
            'all'      => Booking_Rules::TARGET_ALL,
            'minField' => Booking_Rules::MIN_RULES_FIELD,
            'maxField' => Booking_Rules::MAX_RULES_FIELD,
            'dayField' => Booking_Rules::CHECK_IN_DAY_RULES_FIELD,
        ) );

    } );

}
