
<?php
    if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
    $zamhb_hotel_core = new ZAMHB_Core();
    $zamhb_hotel_view = new ZAMHB_View();
    $zamhb_nonce_action = ZAMHB_Helper::generate_secure_nonce_action('zamhb_global_nonce_action');
    $zamhb_nonce = wp_create_nonce($zamhb_nonce_action);

    $zamhb_settings = get_option('zamhb_settings');
    $zamhb_string_from = isset($zamhb_settings['string_from']) && !empty($zamhb_settings['string_from']) ? $zamhb_settings['string_from'] : '';
    $zamhb_btn_text = isset($zamhb_settings['view_details']) && !empty($zamhb_settings['view_details']) ? $zamhb_settings['view_details'] : '';
    $zamhb_btn_text = ($zamhb_btn_text) ? $zamhb_btn_text : __('View Details', 'zamzam-hotel-booking') ;
    $zamhb_string_night = isset($zamhb_settings['string_night']) && !empty($zamhb_settings['string_night']) ? $zamhb_settings['string_night'] : 'night';

    if ($query->have_posts()) {

        ?>
        <div class="zamhb-item-grid style-one zamhb-cols-<?php echo esc_attr( $column ); ?>">
        <?php

        $zamhb_animation_delay = 0.2;

        while ($query->have_posts()) {
            
            $zamhb_animation_delay+=0.1;
            $query->the_post();
            $zamhb_accomodation_id = get_the_ID();
            $zamhb_metaboxes = get_post_meta($zamhb_accomodation_id, 'zamhb_accomodation_metaboxes', true);
            $zamhb_adult_capacity = isset($zamhb_metaboxes['adult_capacity']) ? intval($zamhb_metaboxes['adult_capacity']) : 1;
            $zamhb_children_capacity = isset($zamhb_metaboxes['children_capacity']) ? intval($zamhb_metaboxes['children_capacity']) : 0;
            $zamhb_total_capacity = !empty($zamhb_metaboxes['total_capacity']) ? $zamhb_metaboxes['total_capacity'] : $zamhb_adult_capacity + $zamhb_children_capacity;
            $zamhb_accomodation_info_group = !empty($zamhb_metaboxes['accomodation_info_group']) ? $zamhb_metaboxes['accomodation_info_group'] : array();
            $zamhb_price = $zamhb_hotel_core->get_zamhb_price_html($start_date, $end_date, $zamhb_accomodation_id);
            $zamhb_numeric_price = $zamhb_hotel_core->get_zamhb_min_price($zamhb_accomodation_id);
            $title = get_the_title($zamhb_accomodation_id);
            $zamhb_perodicity_string = apply_filters( 'zamhb_perodicity_string_in_loop', $zamhb_string_night, $zamhb_accomodation_id, $zamhb_settings);
            
            $zamhb_booking_url = add_query_arg( 
                array( 
                    'nonce' => $zamhb_nonce, 
                    'start_date' => $start_date, 
                    'end_date' => $end_date, 
                    'adult_quantity' => $adult_quantity, 
                    'children_quantity' => $children_quantity,
                ), 
                get_the_permalink($zamhb_accomodation_id) 
            );

            ?>

            <?php
            $zamhb_excerpt = get_the_excerpt();
            $zamhb_thumbnail_url = has_post_thumbnail( $zamhb_accomodation_id )
                ? get_the_post_thumbnail_url( $zamhb_accomodation_id, 'zamhb_thumbnail' )
                : ZAMHB_URL . 'public/assets/img/placeholder.png';
            ?>
            <div class="grid-item zamhb-lux-card wow fadeInUp animated" data-wow-delay="<?php echo esc_attr( $zamhb_animation_delay ); ?>s">
                <a class="zamhb-lux-card__link" href="<?php echo esc_url( $zamhb_booking_url ); ?>">

                    <div class="zamhb-lux-card__img-wrap">
                        <img src="<?php echo esc_url( $zamhb_thumbnail_url ); ?>"
                             alt="<?php echo esc_attr( $title ); ?>"
                             class="zamhb-lux-card__img">
                        <?php if ( ! empty( $zamhb_numeric_price ) ) : ?>
                        <div class="zamhb-lux-card__price-tag">
                            <?php echo wp_kses_post( $zamhb_price ); ?>
                            <span class="zamhb-lux-card__per"> / <?php echo esc_html( $zamhb_perodicity_string ); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="zamhb-lux-card__body">
                        <?php do_action( 'zamhb_before_details_info_html', $zamhb_accomodation_id, $zamhb_settings ); ?>

                        <h3 class="zamhb-lux-card__title"><?php echo esc_html( $title ); ?></h3>

                        <?php if ( ! empty( $zamhb_accomodation_info_group ) ) :
                            $zamhb_sub_parts = array(); $zamhb_si = 0;
                            foreach ( $zamhb_accomodation_info_group as $zamhb_g ) {
                                if ( ++$zamhb_si > 3 ) break;
                                $zamhb_sub_parts[] = esc_html( $zamhb_g['info_title'] );
                            }
                        ?>
                        <p class="zamhb-lux-card__subtitle"><?php echo wp_kses_post( implode( ' &nbsp;/&nbsp; ', $zamhb_sub_parts ) ); ?></p>
                        <?php endif; ?>

                        <?php if ( ! empty( $zamhb_accomodation_info_group ) ) : ?>
                        <ul class="zamhb-lux-card__amenities">
                            <?php $zamhb_ai = 0; foreach ( $zamhb_accomodation_info_group as $zamhb_g ) :
                                if ( ++$zamhb_ai > 4 ) break;
                                $zamhb_icon_val = isset( $zamhb_g['info_icon'] ) ? trim( $zamhb_g['info_icon'] ) : '';
                            ?>
                            <li class="zamhb-lux-card__amenity">
                                <?php if ( $zamhb_icon_val ) : ?>
                                    <i class="<?php echo esc_attr( $zamhb_icon_val ); ?>" aria-hidden="true"></i>
                                <?php else : ?>
                                    <svg width="13" height="13" viewBox="0 0 14 14" fill="none" aria-hidden="true"><circle cx="7" cy="7" r="6" stroke="currentColor" stroke-width="1.4"/><circle cx="7" cy="7" r="2" fill="currentColor"/></svg>
                                <?php endif; ?>
                                <span><?php echo esc_html( $zamhb_g['info_title'] ); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>

                        <?php if ( $zamhb_excerpt ) : ?>
                        <p class="zamhb-lux-card__excerpt"><?php echo esc_html( wp_trim_words( $zamhb_excerpt, 18, '…' ) ); ?></p>
                        <?php endif; ?>

                        <span class="zamhb-lux-card__cta"><?php echo esc_html( $zamhb_btn_text ); ?> &rsaquo;</span>
                    </div>

                </a>
            </div>
            
            <?php
            
        }

        ?>

        </div>

        <?php

        $zamhb_hotel_view->zamhb_get_pagination($query);
        

    } else {
        echo '<p class="zamhb-search-error">No available accommodations found for the selected dates.</p>';
    }
    
    wp_reset_postdata();

