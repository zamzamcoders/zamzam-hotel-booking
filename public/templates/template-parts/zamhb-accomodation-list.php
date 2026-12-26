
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
        <div class="zamhb-item-grid style-two">
        <?php
        $zamhb_animation_delay = 0.2;

        while ($query->have_posts()) {

            $zamhb_animation_delay += 0.1;
            $query->the_post();
            $zamhb_accomodation_id = get_the_ID();
            $zamhb_metaboxes = get_post_meta($zamhb_accomodation_id, 'zamhb_accomodation_metaboxes', true);
            $zamhb_adult_capacity = isset($zamhb_metaboxes['adult_capacity']) ? intval($zamhb_metaboxes['adult_capacity']) : 1;
            $zamhb_children_capacity = isset($zamhb_metaboxes['children_capacity']) ? intval($zamhb_metaboxes['children_capacity']) : 0;
            $zamhb_total_capacity = !empty($zamhb_metaboxes['total_capacity']) ? $zamhb_metaboxes['total_capacity'] : $zamhb_adult_capacity + $zamhb_children_capacity;
            $zamhb_accomodation_info_group = !empty($zamhb_metaboxes['accomodation_info_group']) ? $zamhb_metaboxes['accomodation_info_group'] : array();
            $zamhb_price = $zamhb_hotel_core->get_zamhb_price_html($start_date, $end_date, $zamhb_accomodation_id);
            $zamhb_numeric_price = $zamhb_hotel_core->get_zamhb_min_price($zamhb_accomodation_id);
            $zamhb_title = get_the_title($zamhb_accomodation_id);
            $zamhb_excerpt = $zamhb_hotel_view->zamhb_custom_excerpt(60, $zamhb_accomodation_id);
            $zamhb_perodicity_string = apply_filters( 'zamhb_perodicity_string_in_loop', $zamhb_string_night, $zamhb_accomodation_id, $zamhb_settings);

            $zamhb_booking_url = add_query_arg(
                array(
                    'nonce'             => $zamhb_nonce,
                    'start_date'        => $start_date,
                    'end_date'          => $end_date,
                    'adult_quantity'    => $adult_quantity,
                    'children_quantity' => $children_quantity,
                ),
                get_the_permalink($zamhb_accomodation_id)
            );

            $zamhb_thumbnail_url = has_post_thumbnail($zamhb_accomodation_id)
                ? get_the_post_thumbnail_url($zamhb_accomodation_id, 'zamhb_thumbnail')
                : ZAMHB_URL . 'public/assets/img/placeholder.png';

            ?>

            <div class="grid-item zamhb-list-item wow fadeInUp animated" data-wow-delay="<?php echo esc_attr( $zamhb_animation_delay ); ?>s">
                <div class="zamhb-list-inner">

                    <div class="zamhb-list-thumb col-lg-6 col-sm-12 col-12">
                        <img src="<?php echo esc_url( $zamhb_thumbnail_url ); ?>" alt="<?php echo esc_attr( $zamhb_title ); ?>" class="thumbnail">
                        <?php if ( ! empty( $zamhb_numeric_price ) ) : ?>
                        <div class="zamhb-list-pricing">
                            <h3 class="zamhb-list-pricing__price">
                                <?php echo wp_kses_post( $zamhb_price ); ?>
                                <?php echo wp_kses_post( ZAMHB_Helper::zamhb_price_periodicity_label_html( $zamhb_accomodation_id, $zamhb_perodicity_string ) ); ?>
                            </h3>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="zamhb-list-content col-lg-6 col-sm-12 col-12">
                        <h3 class="zamhb-list-heading">
                            <a href="<?php echo esc_url( get_permalink( $zamhb_accomodation_id ) ); ?>">
                                <?php echo wp_kses_post( $zamhb_title ); ?>
                            </a>
                        </h3>

                        <?php if ( ! empty( $zamhb_accomodation_info_group ) && is_array( $zamhb_accomodation_info_group ) ) : ?>
                        <div class="zamhb-list-caps">
                            <?php
                            $zamhb_x = 0;
                            foreach ( $zamhb_accomodation_info_group as $zamhb_group ) {
                                $zamhb_x++;
                                if ( $zamhb_x >= 3 ) break;
                                ?>
                                <span class="zamhb-list-cap"><?php echo esc_html( $zamhb_group['info_title'] ); ?></span>
                            <?php } ?>
                        </div>
                        <?php endif; ?>

                        <?php if ( $zamhb_excerpt ) : ?>
                        <p class="zamhb-list-desc"><?php echo esc_html( $zamhb_excerpt ); ?></p>
                        <?php endif; ?>

                        <a class="zamhb-list-cta" href="<?php echo esc_url( $zamhb_booking_url ); ?>">
                            <?php echo esc_html( $zamhb_btn_text ); ?>
                        </a>
                    </div>

                </div>
            </div>

            <?php
        }
        ?>
        </div>
        <?php
        $zamhb_hotel_view->zamhb_get_pagination($query);

    } else {
        echo '<p class="zamhb-search-error">' . esc_html__( 'No available accommodations found for the selected dates.', 'zamzam-hotel-booking' ) . '</p>';
    }

    wp_reset_postdata();
