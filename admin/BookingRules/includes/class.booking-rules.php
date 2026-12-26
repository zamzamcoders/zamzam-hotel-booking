<?php
namespace Zamhb\Admin\BookingRules;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.


class Booking_Rules {

   
    const LEGACY_OPTION      = 'zamhb_min_max_settings';
    const WEEK_LEGACY_OPTION = 'zamhb_week_settings';

    /** Add-on that owns each feature while it is active. */
    const MIN_MAX_ADDON = '';
    const WEEK_ADDON    = '';

   
    const FIELDS = array(
        'calendar_start_date_buffer',
    );

   
    const MIN_RULES_FIELD = 'min_nights_rules';
    const MAX_RULES_FIELD = 'max_nights_rules';

   
    const CHECK_IN_DAY_RULES_FIELD = 'check_in_day_rules';

   
    const WEEK_FIELDS = array(
        'string_check_in_day_error_msg',
    );

   
    const TARGET_ALL = 'all';

    
    const MIGRATED_OPTION = 'zamhb_booking_rules_nights_migrated';

    
    const CHECK_IN_DAY_MIGRATED_OPTION = 'zamhb_booking_rules_check_in_day_migrated';

    public function __construct() {
        add_action( 'zamhb_zamhb_settings_saved', array( $this, 'sync_legacy_option' ) );
    }

    /**
     * Is a standalone add-on still active?
     *
     * @param  string $plugin Plugin basename.
     * @return bool
     */
    public static function is_addon_active( $plugin ) {

        if ( in_array( $plugin, (array) get_option( 'active_plugins', array() ), true ) ) {
            return true;
        }

        return is_multisite() && array_key_exists( $plugin, (array) get_site_option( 'active_sitewide_plugins', array() ) );
    }

   
    public static function owns_nights() {
        return ! self::is_addon_active( self::MIN_MAX_ADDON );
    }

   
    public static function owns_check_in_day() {
        return ! self::is_addon_active( self::WEEK_ADDON );
    }

    /**
     * The effective global booking rules.
     *
     * Reads the core settings first and falls back to the legacy option, so the
     * values stay correct before the settings page is ever saved.
     *
     * @return array
     */
    public static function get_settings() {

        $settings = get_option( 'zamhb_settings', array() );
        $settings = is_array( $settings ) ? $settings : array();

        $legacy = get_option( self::LEGACY_OPTION, array() );
        $legacy = is_array( $legacy ) ? $legacy : array();

        $rules = array();

        foreach ( self::FIELDS as $field ) {
            if ( array_key_exists( $field, $settings ) ) {
                $rules[ $field ] = $settings[ $field ];
            } elseif ( array_key_exists( $field, $legacy ) ) {
                $rules[ $field ] = $legacy[ $field ];
            }
        }

        return $rules;
    }

    
    public static function get_field_default( $field, $fallback = '' ) {

        $settings = self::get_settings();

        return ( isset( $settings[ $field ] ) && $settings[ $field ] !== '' ) ? $settings[ $field ] : $fallback;
    }

   
    public static function get_week_settings() {

        $settings = get_option( 'zamhb_settings', array() );
        $settings = is_array( $settings ) ? $settings : array();

        $legacy = get_option( self::WEEK_LEGACY_OPTION, array() );
        $legacy = is_array( $legacy ) ? $legacy : array();

        $week = array();

        foreach ( self::WEEK_FIELDS as $field ) {
            if ( array_key_exists( $field, $settings ) ) {
                $week[ $field ] = $settings[ $field ];
            } elseif ( array_key_exists( $field, $legacy ) ) {
                $week[ $field ] = $legacy[ $field ];
            }
        }

        return $week;
    }

    /**
     * Default value for a week field, taken from whatever the site already has stored.
     *
     * @param  string $field    Field id.
     * @param  mixed  $fallback Value for a site that never configured the add-on.
     * @return mixed
     */
    public static function get_week_field_default( $field, $fallback = '' ) {

        $settings = self::get_week_settings();

        return ( isset( $settings[ $field ] ) && $settings[ $field ] !== '' ) ? $settings[ $field ] : $fallback;
    }

   
    public static function get_rules( $rules_field ) {

        $settings = get_option( 'zamhb_settings', array() );

        if ( ! is_array( $settings ) || empty( $settings[ $rules_field ] ) || ! is_array( $settings[ $rules_field ] ) ) {
            return array();
        }

        return $settings[ $rules_field ];
    }

    
    public static function get_check_in_day_options() {

        return array(
            self::TARGET_ALL => __( 'All Days', 'zamzam-hotel-booking' ),
            'monday'         => __( 'Monday', 'zamzam-hotel-booking' ),
            'tuesday'        => __( 'Tuesday', 'zamzam-hotel-booking' ),
            'wednesday'      => __( 'Wednesday', 'zamzam-hotel-booking' ),
            'thursday'       => __( 'Thursday', 'zamzam-hotel-booking' ),
            'friday'         => __( 'Friday', 'zamzam-hotel-booking' ),
            'saturday'       => __( 'Saturday', 'zamzam-hotel-booking' ),
            'sunday'         => __( 'Sunday', 'zamzam-hotel-booking' ),
        );
    }

    
    protected static function sanitize_check_in_days( $value ) {

        $valid = self::get_check_in_day_options();
        $days  = array();

        foreach ( (array) $value as $day ) {

            $day = strtolower( trim( (string) $day ) );

            if ( isset( $valid[ $day ] ) && ! in_array( $day, $days, true ) ) {
                $days[] = $day;
            }
        }

        return $days;
    }

   
    public static function get_check_in_days_for_accomodation( $accomodation_id = 0 ) {

        $accomodation_id = absint( $accomodation_id );

        $specific = null;
        $for_all  = null;

        foreach ( self::get_rules( self::CHECK_IN_DAY_RULES_FIELD ) as $rule ) {

            $days = self::sanitize_check_in_days( isset( $rule['check_in_day'] ) ? $rule['check_in_day'] : array() );

            if ( empty( $days ) ) {
                continue;
            }

            $targets = isset( $rule['accomodations'] ) ? array_map( 'strval', (array) $rule['accomodations'] ) : array();

            if ( in_array( self::TARGET_ALL, $targets, true ) ) {
               
                $for_all = ( $for_all === null ) ? $days : $for_all;
                continue;
            }

            if ( $accomodation_id && in_array( (string) $accomodation_id, $targets, true ) ) {
                $specific = ( $specific === null ) ? $days : $specific;
            }
        }

        $days = ( $specific !== null ) ? $specific : $for_all;

        if ( $days === null ) {
            return array();
        }

      
        return in_array( self::TARGET_ALL, $days, true ) ? array() : $days;
    }

   
    public static function migrate_check_in_day_meta() {

        if ( get_option( self::CHECK_IN_DAY_MIGRATED_OPTION ) ) {
            return;
        }

        update_option( self::CHECK_IN_DAY_MIGRATED_OPTION, 1, false );

        $settings = get_option( 'zamhb_settings', array() );
        $settings = is_array( $settings ) ? $settings : array();

        
        if ( ! empty( $settings[ self::CHECK_IN_DAY_RULES_FIELD ] ) ) {
            return;
        }

        $accomodations = get_posts( array(
            'post_type'              => 'zamhb_accomodation',
            'post_status'            => 'any',
            'posts_per_page'         => -1,
            'fields'                 => 'ids',
            'no_found_rows'          => true,
            'update_post_term_cache' => false,
        ) );

        $valid = self::get_check_in_day_options();
        $by_day = array();

        foreach ( $accomodations as $accomodation_id ) {

            $meta = get_post_meta( $accomodation_id, 'zamhb_accomodation_metaboxes', true );

            if ( ! is_array( $meta ) || empty( $meta['allowed_check_in_day'] ) ) {
                continue;
            }

           
            $day = is_array( $meta['allowed_check_in_day'] ) ? reset( $meta['allowed_check_in_day'] ) : $meta['allowed_check_in_day'];
            $day = strtolower( (string) $day );

            
            if ( $day === self::TARGET_ALL || ! isset( $valid[ $day ] ) ) {
                continue;
            }

            $by_day[ $day ][] = (string) $accomodation_id;
        }

        if ( empty( $by_day ) ) {
            return;
        }

        $rules = array();

        foreach ( $by_day as $day => $ids ) {
            $rules[] = array(
                'check_in_day'  => array( $day ),
                'accomodations' => $ids,
            );
        }

        $settings[ self::CHECK_IN_DAY_RULES_FIELD ] = $rules;

        update_option( 'zamhb_settings', $settings );
    }

   
    public static function migrate_global_nights() {

        if ( get_option( self::MIGRATED_OPTION ) ) {
            return;
        }

        update_option( self::MIGRATED_OPTION, 1, false );

        $settings = get_option( 'zamhb_settings', array() );
        $settings = is_array( $settings ) ? $settings : array();

        $legacy = get_option( self::LEGACY_OPTION, array() );
        $legacy = is_array( $legacy ) ? $legacy : array();

        $changed = false;

      
        $limits = array(
            array( 'required_min_nights', self::MIN_RULES_FIELD, 'min_nights', 1 ),
            array( 'required_max_nights', self::MAX_RULES_FIELD, 'max_nights', 999 ),
        );

        foreach ( $limits as list( $legacy_key, $rules_field, $nights_key, $no_op ) ) {

           
            if ( ! empty( $settings[ $rules_field ] ) ) {
                continue;
            }

            $previous = 0;

            foreach ( array( $settings, $legacy ) as $source ) {
                if ( ! empty( $source[ $legacy_key ] ) ) {
                    $previous = absint( $source[ $legacy_key ] );
                    break;
                }
            }

            if ( $previous < 1 || $previous === $no_op ) {
                continue;
            }

            $settings[ $rules_field ] = array(
                array(
                    $nights_key     => $previous,
                    'accomodations' => array( self::TARGET_ALL ),
                ),
            );

            $changed = true;
        }

        if ( $changed ) {
            update_option( 'zamhb_settings', $settings );
        }
    }

   
    public static function get_min_nights_for_accomodation( $accomodation_id = 0 ) {
        
        return self::resolve_nights_rule( self::MIN_RULES_FIELD, 'min_nights', $accomodation_id, 'max' );
    }

   
    public static function get_max_nights_for_accomodation( $accomodation_id = 0 ) {
      
        return self::resolve_nights_rule( self::MAX_RULES_FIELD, 'max_nights', $accomodation_id, 'min' );
    }

   
    protected static function resolve_nights_rule( $rules_field, $nights_key, $accomodation_id, $strictest ) {

        $accomodation_id = absint( $accomodation_id );

        $specific = null;
        $for_all  = null;

        foreach ( self::get_rules( $rules_field ) as $rule ) {

            $nights = isset( $rule[ $nights_key ] ) ? absint( $rule[ $nights_key ] ) : 0;

            if ( $nights < 1 ) {
                continue;
            }

          
            $targets = isset( $rule['accomodations'] ) ? array_map( 'strval', (array) $rule['accomodations'] ) : array();

            if ( in_array( self::TARGET_ALL, $targets, true ) ) {
              
                $for_all = ( $for_all === null ) ? $nights : $strictest( $for_all, $nights );
                continue;
            }

            if ( $accomodation_id && in_array( (string) $accomodation_id, $targets, true ) ) {
                $specific = ( $specific === null ) ? $nights : $strictest( $specific, $nights );
            }
        }

        return ( $specific !== null ) ? $specific : $for_all;
    }

   
    public static function get_accomodation_options() {

        static $options = null;

        if ( $options !== null ) {
            return $options;
        }

        $options = array( self::TARGET_ALL => __( 'All', 'zamzam-hotel-booking' ) );

        $accomodations = get_posts( array(
            'post_type'              => 'zamhb_accomodation',
            'post_status'            => 'publish',
            'posts_per_page'         => -1,
            'orderby'                => 'title',
            'order'                  => 'ASC',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ) );

        foreach ( $accomodations as $accomodation ) {
            $options[ $accomodation->ID ] = ( $accomodation->post_title !== '' ) ? $accomodation->post_title : sprintf( '#%d', $accomodation->ID );
        }

        return $options;
    }

   
    public function sync_legacy_option( $data ) {

        if ( ! is_array( $data ) ) {
            return;
        }

        $map = array(
            self::LEGACY_OPTION      => self::FIELDS,
            self::WEEK_LEGACY_OPTION => self::WEEK_FIELDS,
        );

        foreach ( $map as $option => $fields ) {

            $legacy = get_option( $option, array() );
            $legacy = is_array( $legacy ) ? $legacy : array();

            $changed = false;

            foreach ( $fields as $field ) {
                if ( array_key_exists( $field, $data ) ) {
                    $legacy[ $field ] = $data[ $field ];
                    $changed = true;
                }
            }

            if ( $changed ) {
                update_option( $option, $legacy );
            }
        }
    }
}

new Booking_Rules();

/**
 * Checkbox `options` resolver for the minimum nights rules repeater.
 *
 * The settings framework accepts any callable as an options source and calls it
 * while rendering the field, which keeps the accomodation query off every other
 * admin request. Signature matches ZAMHB_Fields::field_data().
 *
 * @param  string|false $term       Search term, unused — the list is always complete.
 * @param  array        $query_args Unused.
 * @return array
 */
if ( ! function_exists( 'zamhb_booking_rules_accomodation_options' ) ) {
    function zamhb_booking_rules_accomodation_options( $term = false, $query_args = array() ) {
        return Booking_Rules::get_accomodation_options();
    }
}
