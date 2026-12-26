<?php 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
?>
<div class="zamzam-hotel-booking alignwide">
    <div class="zamhb-archive-wrapper zamhb-search-result-wrapper zamhb-container">
        <?php
            $search = new ZAMHB_Search();
            $zamhb_default_start_end_date = ZAMHB_Helper::get_zamhb_default_start_end_date();
            $zamhb_start_date = $zamhb_default_start_end_date['start_date'];
            $zamhb_end_date = $zamhb_default_start_end_date['end_date'];
            $zamhb_adult_quantity = 1;
            $zamhb_children_quantity = 0;
            $zamhb_room_quantity = 1;

            // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public availability search GET params.
            if ( isset( $_GET['start_date'] ) || isset( $_GET['end_date'] ) ) {
                $zamhb_start_date = ! empty( $_GET['start_date'] ) ? sanitize_text_field( wp_unslash( $_GET['start_date'] ) ) : $zamhb_start_date;
                $zamhb_end_date   = ! empty( $_GET['end_date'] ) ? sanitize_text_field( wp_unslash( $_GET['end_date'] ) ) : $zamhb_end_date;
                $zamhb_adult_quantity = ! empty( $_GET['adult_quantity'] ) ? max( 1, absint( wp_unslash( $_GET['adult_quantity'] ) ) ) : 1;
                $zamhb_children_quantity = isset( $_GET['children_quantity'] ) ? absint( wp_unslash( $_GET['children_quantity'] ) ) : 0;
                $zamhb_room_quantity = ! empty( $_GET['room_quantity'] ) ? max( 1, absint( wp_unslash( $_GET['room_quantity'] ) ) ) : 1;
            }
            // phpcs:enable WordPress.Security.NonceVerification.Recommended

            $zamhb_view = new ZAMHB_View();
            echo '<div class="archive-search-warpper">';
            echo $zamhb_view->zamhb_get_search_form_html( $zamhb_start_date, $zamhb_end_date ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            echo '</div>';

            $zamhb_available_accomodation_ids = $search->zamhb_get_available_accomodation_ids($zamhb_start_date, $zamhb_end_date, $zamhb_adult_quantity, $zamhb_children_quantity, $zamhb_room_quantity);

            if(is_array($zamhb_available_accomodation_ids) && count($zamhb_available_accomodation_ids) > 0){

                $zamhb_settings = get_option( 'zamhb_settings', [] );
                $zamhb_posts_per_page = isset($zamhb_settings['accomodation_posts_per_page']) && !empty($zamhb_settings['accomodation_posts_per_page']) ? (int) $zamhb_settings['accomodation_posts_per_page'] : 6;
                $zamhb_posts_per_row = isset($zamhb_settings['accomodation_posts_per_row']) && !empty($zamhb_settings['accomodation_posts_per_row']) ? (int) $zamhb_settings['accomodation_posts_per_row'] : 3;
                $zamhb_posts_order_by = isset($zamhb_settings['accomodation_posts_order_by']) && !empty($zamhb_settings['accomodation_posts_order_by']) ? $zamhb_settings['accomodation_posts_order_by'] : 'ID';
                if ( strtolower( $zamhb_posts_order_by ) === 'id' ) {
                    $zamhb_posts_order_by = 'ID';
                }
                $zamhb_posts_order = isset($zamhb_settings['accomodation_posts_order']) && !empty($zamhb_settings['accomodation_posts_order']) ? $zamhb_settings['accomodation_posts_order'] : 'DESC';
                $paged = max( 1, (int) get_query_var('paged') );
                $zamhb_style = isset($zamhb_settings['archive-page-template-style']) && !empty($zamhb_settings['archive-page-template-style']) ? $zamhb_settings['archive-page-template-style'] : 'style-one';
                $zamhb_available_accomodations_args = array(
                    'post_type'      => 'zamhb_accomodation',
                    'post_status'    => 'publish',
                    'post__in'       => array_values( $zamhb_available_accomodation_ids ),
                    'paged'          => $paged,
                    'posts_per_page' => $zamhb_posts_per_page,
                    'orderby'        => $zamhb_posts_order_by,
                    'order'          => $zamhb_posts_order
                );

                $zamhb_available_accomodations = new WP_Query($zamhb_available_accomodations_args);

                $zamhb_template = $zamhb_view->zamhb_get_accomodation_grid($zamhb_available_accomodations, $zamhb_adult_quantity, $zamhb_children_quantity, $zamhb_posts_per_row, 'zamhb_thumbnail', $zamhb_style, $zamhb_start_date, $zamhb_end_date );
                echo $zamhb_template; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML template output.

            }else {
                ?>
                    <p class="zamhb-search-error"><?php echo esc_html__( 'No available accommodations found for the selected dates.', 'zamzam-hotel-booking' ) ?></p>
                <?php
            }
        ?>
    </div>
</div>