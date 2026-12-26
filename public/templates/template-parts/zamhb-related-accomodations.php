<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

$zamhb_col_xl          = 3;
$zamhb_slides_to_show  = $zamhb_col_xl;
$zamhb_autoplay_speed  = '1000';
$zamhb_interval        = '3000';
$zamhb_room_slider_autoplay = 'false';
$zamhb_room_slider_dots     = 'false';
$zamhb_room_slider_nav      = 'true';
$zamhb_infinite        = 'false';
$zamhb_center_mode     = 'false';
$zamhb_col_lg          = 3;
$zamhb_col_md          = 3;
$zamhb_col_sm          = 1;
$zamhb_col_xs          = 1;
$zamhb_item_gap        = 30;
$zamhb_unique          = wp_rand(2012, 35120);
$zamhb_seffect = '';
$zamhb_sstyle = 'style1';
$zamhb_blank = "";
$per_page = -1;
$cat = '';
$zamhb_nonce_action = ZAMHB_Helper::generate_secure_nonce_action('zamhb_global_nonce_action');
$zamhb_nonce = wp_create_nonce($zamhb_nonce_action);
$zamhb_settings = get_option( 'zamhb_settings' );
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Slider partial contract.
$pricing_prefix = isset($zamhb_settings['string_from']) && !empty($zamhb_settings['string_from']) ? $zamhb_settings['string_from'] : '';
$btn_text = isset($zamhb_settings['view_details']) && !empty($zamhb_settings['view_details']) ? $zamhb_settings['view_details'] : '';
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$zamhb_posts_per_page = isset($zamhb_settings['accomodation_posts_per_page']) && !empty($zamhb_settings['accomodation_posts_per_page']) ? $zamhb_settings['accomodation_posts_per_page'] : 6;
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Slider partial contract.
$pricing_prefix = ($pricing_prefix) ? $pricing_prefix : __('From', 'zamzam-hotel-booking') ;
$btn_text = ($btn_text) ? $btn_text : __('View Details', 'zamzam-hotel-booking') ;
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$zamhb_default_start_end_date = ZAMHB_Helper::get_zamhb_default_start_end_date();
$zamhb_start_date = $zamhb_default_start_end_date['start_date'];
$zamhb_end_date = $zamhb_default_start_end_date['end_date'];


$zamhb_hotel_core = new ZAMHB_Core();
$hotel_view = new ZAMHB_View(); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Slider partial contract.

$zamhb_settings = get_option('zamhb_settings');
$zamhb_string_night = isset($zamhb_settings['string_night']) && !empty($zamhb_settings['string_night']) ? $zamhb_settings['string_night'] : 'night';
$zamhb_current_post_id = get_the_ID();

$cat = wp_get_post_terms( $zamhb_current_post_id, 'zamhb_category', array( 'fields' => 'slugs' ) ); // Get categories of the current post

$zamhb_args = array(
    'post_type'      => 'zamhb_accomodation',
    'posts_per_page' => $zamhb_posts_per_page,
);

if(!empty($cat)){
    $zamhb_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- necessary taxonomy filter, limited query
        array(
            'taxonomy' => 'zamhb_category',
            'field'    => 'slug',
            'terms'    => $cat
        ),
    );
}

$zamhb_best_wp = new WP_Query($zamhb_args);

if($zamhb_best_wp->have_posts() && $zamhb_best_wp->found_posts > 1){

    ?>
    <div class="zamhb-archive-wrapper related-accomodations related-accomodations-style-one">
        <div class="zamzam-hotel-booking-heading">
            <?php if (!empty($zamhb_string_related_sub_title)) { ?>
                <div class="easy-related-subtitle"><?php echo esc_html($zamhb_string_related_sub_title); ?></div>
            <?php } else { ?>
                <div class="easy-related-subtitle"><?php esc_html_e( 'DISCOVER', 'zamzam-hotel-booking' ); ?></div>
            <?php } ?>

            <?php if (!empty($zamhb_string_related__title)) { ?>
                <h2 class="easy-related-title"><?php echo esc_html($zamhb_string_related__title); ?></h2>
            <?php } else { ?>
                <h2 class="easy-related-title"><?php esc_html_e( 'More Rooms', 'zamzam-hotel-booking' ); ?></h2>
            <?php } ?>
        </div>

        <div class=" room_slider-inner-wrapper room_slider-inner-wrapper-<?php echo esc_attr($zamhb_unique); ?> section-dark zamhb-text-light no-top no-bottom position-relative overflow-hidden z-1000">
            <div class="swiper zamzam-room-slider-<?php echo esc_attr($zamhb_unique); ?> zamzam-room-slider <?php echo esc_attr( $zamhb_sstyle )?> zamhb-item-grid">
                <div class="swiper-wrapper">
                    <?php
                        // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Slider partial contract.
                        $zamhb_x = 0;
                        $animation_delay = 0.2;
                        while($zamhb_best_wp->have_posts()): $zamhb_best_wp->the_post();
                            $animation_delay+=0.1;
                            $zamhb_x++;

                            $accomodation_id = get_the_ID();
                            $price = $zamhb_hotel_core->get_zamhb_min_price_html($accomodation_id);
                            $zamhb_accomodation_metaboxes = get_post_meta($accomodation_id, 'zamhb_accomodation_metaboxes', true);
                            $zamhb_adult_quantity = isset($zamhb_accomodation_metaboxes['adult_capacity']) ? intval($zamhb_accomodation_metaboxes['adult_capacity']) : 1;
                            $zamhb_children_quantity = isset($zamhb_accomodation_metaboxes['children_capacity']) ? intval($zamhb_accomodation_metaboxes['children_capacity']) : 0;
                            $zamhb_total_capacity = !empty($zamhb_accomodation_metaboxes['total_capacity']) ? $zamhb_accomodation_metaboxes['total_capacity'] : $zamhb_adult_quantity + $zamhb_children_quantity;
                            $accomodation_info_group = !empty($zamhb_accomodation_metaboxes['accomodation_info_group']) ? $zamhb_accomodation_metaboxes['accomodation_info_group'] : array();


                            $price = $zamhb_hotel_core->get_zamhb_min_price_html($accomodation_id);
                            $numeric_price = $zamhb_hotel_core->get_zamhb_min_price($accomodation_id);
                            $perodicity_string = apply_filters( 'zamhb_perodicity_string_in_loop', $zamhb_string_night, $accomodation_id, $zamhb_settings);

                            $booking_url = add_query_arg(
                                array(
                                    'nonce' => $zamhb_nonce,
                                    'start_date' => $zamhb_start_date,
                                    'end_date' => $zamhb_end_date,
                                    'adult_quantity' => $zamhb_adult_quantity,
                                    'children_quantity' => $zamhb_children_quantity,
                                ),
                                get_the_permalink($accomodation_id)
                            );

                        if($accomodation_id !== $zamhb_current_post_id) {
                            require ZAMHB_PATH . 'public/includes/widgets/zamhb-accomodation-slider/' . $zamhb_sstyle . '.php';
                        }

                        endwhile;
                        // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
                    ?>
                </div>
            </div>
        </div>
        <?php if( !empty($zamhb_room_slider_dots == 'true' || $zamhb_room_slider_nav == 'true') ) : ?>
                <div class="zamzam-room-slider-btn-wrapper zamzam-room-slider-btn-wrapper-<?php echo esc_attr($zamhb_unique); ?>">
                    <div class="swiper-pagination"></div>
                    <!-- If we need navigation buttons -->
                    <div class="nav-btn swiper-button-prev"></div>
                    <div class="nav-btn swiper-button-next"></div>
                    <!-- If we need scrollbar -->
                    <div class="swiper-scrollbar"></div>
                </div>
        <?php endif; ?>

    </div>

    <?php
    $zamhb_breakpoints = array(
        0   => array( 'slidesPerView' => 1 ),
        375 => array( 'slidesPerView' => 1 ),
        480 => array( 'slidesPerView' => 1 ),
        575 => array( 'slidesPerView' => 1 ),
    );
    foreach ( array( 575 => $zamhb_col_xs, 767 => $zamhb_col_sm, 991 => $zamhb_col_md, 1199 => $zamhb_col_lg ) as $zamhb_width => $zamhb_cols ) {
        if ( ! empty( $zamhb_cols ) ) {
            $zamhb_breakpoints[ $zamhb_width ] = array( 'slidesPerView' => (float) $zamhb_cols );
        }
    }
    $zamhb_breakpoints[1399] = array(
        'slidesPerView' => 3,
        'spaceBetween'  => (int) $zamhb_item_gap,
    );

    zamhb_print_swiper_config( '.zamzam-room-slider-' . $zamhb_unique, array(
        'slidesPerView'  => 3,
        'speed'          => (int) $zamhb_autoplay_speed,
        'slidesPerGroup' => 1,
        'loop'           => 'true' === $zamhb_infinite,
        'spaceBetween'   => (int) $zamhb_item_gap,
        'centeredSlides' => 'true' === $zamhb_center_mode,
        'navigation'     => array(
            'nextEl' => '.zamzam-room-slider-btn-wrapper-' . $zamhb_unique . ' .swiper-button-next',
            'prevEl' => '.zamzam-room-slider-btn-wrapper-' . $zamhb_unique . ' .swiper-button-prev',
        ),
        'breakpoints'    => $zamhb_breakpoints,
    ) );
}

