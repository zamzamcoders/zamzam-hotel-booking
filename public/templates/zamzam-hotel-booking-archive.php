<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
$zamhb_settings = get_option( 'zamhb_settings' );
$zamhb_search_form_archive_visibility = isset($zamhb_settings['search-form-archive']) ? $zamhb_settings['search-form-archive'] : true ;

?>

<div class="zamzam-hotel-booking alignwide">
    <div class="zamhb-archive-wrapper zamhb-container">

        <?php
                        
            if($zamhb_search_form_archive_visibility == true){
                echo '<div class="archive-search-warpper">';
                require_once __DIR__ . '/zamzam-hotel-booking-search.php';
                echo '</div>';
            }

            $zamhb_settings = get_option( 'zamhb_settings' );
            $zamhb_posts_per_page = isset($zamhb_settings['accomodation_posts_per_page']) && !empty($zamhb_settings['accomodation_posts_per_page']) ? $zamhb_settings['accomodation_posts_per_page'] : 6;
            $zamhb_posts_per_row = isset($zamhb_settings['accomodation_posts_per_row']) && !empty($zamhb_settings['accomodation_posts_per_row']) ? $zamhb_settings['accomodation_posts_per_row'] : 3;
            $zamhb_posts_order_by = isset($zamhb_settings['accomodation_posts_order_by']) && !empty($zamhb_settings['accomodation_posts_order_by']) ? $zamhb_settings['accomodation_posts_order_by'] : 'ID';
            $zamhb_posts_order = isset($zamhb_settings['accomodation_posts_order']) && !empty($zamhb_settings['accomodation_posts_order']) ? $zamhb_settings['accomodation_posts_order'] : 'DESC';
        
            $paged = max( 1, get_query_var('paged') );

            $zamhb_available_accomodations_args = array(
                'post_type'      => 'zamhb_accomodation',
                'post_status'    => 'publish',
                'posts_per_page' => $zamhb_posts_per_page,
                'paged'          => $paged,
                'orderby'        => $zamhb_posts_order_by,
                'order'          => $zamhb_posts_order,
            );

           
            if ( is_tax( 'zamhb_category' ) ) {

                $term = get_queried_object();

                $zamhb_available_accomodations_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- necessary taxonomy filter, limited query
                    array(
                        'taxonomy' => 'zamhb_category',
                        'field'    => 'term_id',
                        'terms'    => $term->term_id,
                    ),
                );
            }

            // Add taxonomy filter if category is set
            if ( ! empty( $category_id ) ) {
                $zamhb_available_accomodations_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- necessary taxonomy filter, limited query
                    array(
                        'taxonomy' => 'zamhb_category',
                        'field'    => 'term_id',
                        'terms'    => $category_id,
                    ),
                );
            }

            $zamhb_query = new WP_Query($zamhb_available_accomodations_args);

            $zamhb_view = new ZAMHB_View();

            $zamhb_style = isset($zamhb_settings['archive-page-template-style']) && !empty($zamhb_settings['archive-page-template-style']) ? $zamhb_settings['archive-page-template-style'] : 'style-one';
            $zamhb_template = $zamhb_view->zamhb_get_accomodation_grid($zamhb_query, '', '', $zamhb_posts_per_row, 'zamhb_thumbnail', $zamhb_style);
echo $zamhb_template; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the accommodation grid template part.


        ?>

    </div>
</div>
