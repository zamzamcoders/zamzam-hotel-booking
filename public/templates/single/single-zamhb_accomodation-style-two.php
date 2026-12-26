<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
$zamhb_is_block_theme = function_exists( 'wp_is_block_theme' ) && wp_is_block_theme();
if ( $zamhb_is_block_theme ) {
    $zamhb_block_header = do_blocks( '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->' );
    $zamhb_block_footer = do_blocks( '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' );
    ?><!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div class="wp-site-blocks">
    <?php echo $zamhb_block_header; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered block template part. ?>
    <?php
} else {
    get_header();
}
$zamhb_hotel_core = new ZAMHB_Core();
$zamhb_accomodation_id = get_the_ID();
$zamhb_accomodation_metaboxes = get_post_meta($zamhb_accomodation_id, 'zamhb_accomodation_metaboxes', true);
$zamhb_accomodation_metaboxes_side = get_post_meta($zamhb_accomodation_id, 'zamhb_accomodation_metaboxes_side', true);

$zamhb_accomodation_gallery = is_array($zamhb_accomodation_metaboxes_side) && !empty($zamhb_accomodation_metaboxes_side['accomodation_gallery']) ? $zamhb_accomodation_metaboxes_side['accomodation_gallery'] : '';
$zamhb_accomodation_video = !empty($zamhb_accomodation_metaboxes_side['accomodation_video']) ? $zamhb_accomodation_metaboxes_side['accomodation_video'] : '';
$zamhb_accomodation_video_source = !empty($zamhb_accomodation_metaboxes_side['accomodation_video_source']) ? $zamhb_accomodation_metaboxes_side['accomodation_video_source'] : '';
$zamhb_accomodation_gallery_ids = explode( ',', $zamhb_accomodation_gallery );
$zamhb_accomodation_gallery_slides_per_view = !empty($zamhb_accomodation_metaboxes_side['slides_per_view']) ? $zamhb_accomodation_metaboxes_side['slides_per_view'] : '2.1';
$zamhb_accomodation_video_height = !empty($zamhb_accomodation_metaboxes_side['accomodation_video_height']) ? $zamhb_accomodation_metaboxes_side['accomodation_video_height'] : 0;

$zamhb_accomodation_info_group = !empty($zamhb_accomodation_metaboxes['accomodation_info_group']) ? $zamhb_accomodation_metaboxes['accomodation_info_group'] : array();
$zamhb_settings = get_option('zamhb_settings');
$zamhb_booking_type = isset($zamhb_settings['booking-type']) && !empty($zamhb_settings['booking-type']) ? $zamhb_settings['booking-type'] : 'woocommerce';
$zamhb_external_booking_link = isset($zamhb_settings['external-booking-link']) && !empty($zamhb_settings['external-booking-link']) ? $zamhb_settings['external-booking-link'] : false;
$zamhb_booking_form_style = isset($zamhb_settings['booking-form-style']) && !empty($zamhb_settings['booking-form-style']) ? $zamhb_settings['booking-form-style'] : 'style-one';

if (isset($_GET['nonce']) && wp_verify_nonce( sanitize_text_field(wp_unslash($_GET['nonce'])), ZAMHB_Helper::generate_secure_nonce_action('zamhb_global_nonce_action'))) {
    $zamhb_booking_form_style = !empty($_GET['booking-form-style']) ? sanitize_text_field(wp_unslash($_GET['booking-form-style'])) : $zamhb_booking_form_style;
}

$zamhb_price = $zamhb_hotel_core->get_zamhb_min_price_html($zamhb_accomodation_id);
$zamhb_numeric_price = $zamhb_hotel_core->get_zamhb_min_price($zamhb_accomodation_id);


$zamhb_string_night = isset($zamhb_settings['string_night']) && !empty($zamhb_settings['string_night']) ? $zamhb_settings['string_night'] : 'night';
$zamhb_string_book_now = isset($zamhb_settings['string_book_now']) && !empty($zamhb_settings['string_book_now']) ? $zamhb_settings['string_book_now'] : 'Book Now';
$zamhb_post_class = 'zamhb-details-page style-two';
$zamhb_post_class = $zamhb_booking_type == 'disable' ? $zamhb_post_class . ' zamhb-disabled-booking' : $zamhb_post_class;
$zamhb_related_accomodations = isset($zamhb_settings['related-accomodation-switcher-in-single']) && !empty($zamhb_settings['related-accomodation-switcher-in-single']) ? $zamhb_settings['related-accomodation-switcher-in-single'] : '';

$zamhb_show_day_wise_pricing = $zamhb_settings['day-wise-pricing'] ?? true;
$zamhb_show_check_in_out_time = $zamhb_settings['check-in-out-time'] ?? true;
$zamhb_show_availability_calendar = $zamhb_settings['availability-calendar'] ?? true;
$zamhb_show_gallery = $zamhb_settings['accomodation-gallery'] ?? true;

$ZAMHB_View = new ZAMHB_View(); 

?>
    <div <?php post_class( $zamhb_post_class ); ?>>

        <div class="zamhb-container">
            <?php 
                if($zamhb_booking_type != 'disable' && !empty($zamhb_numeric_price)){
                    ?>
                        <div class="minimal-booking">
                            <div class="zamhb-row justify-content-center">
                                <div class="zamhb-col-lg-8">
                                    <div class="zamhb-row g-0">
                                        <div class="zamhb-col-md-6 zamhb-text-center">
                                            <div class="left-col zamhb-text-light zamhb-p-4 zamhb-h-100 fadeInRight">
                                                <div class="de_count fs-15 fadeInRight animated">
                                                    <h2 class="zamhb-mb-0"><?php echo wp_kses_post($zamhb_price); ?></h2>
                                                    <?php if ( ! ZAMHB_Helper::zamhb_is_per_stay_pricing( $zamhb_accomodation_id ) ) { ?>
                                                        <span><?php echo esc_html( $zamhb_string_night ) ?></span>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="zamhb-col-md-6 zamhb-text-center">
                                            <div class="right-col zamhb-text-light zamhb-p-4 zamhb-h-100 fadeInRight bgcustom animated">
                                                <div class="de_count fs-15 fadeInRight">
                                                    <?php 
                                                        if($zamhb_booking_type != 'woocommerce'){ ?>
                                                            <a class="btn-main btn-line no-bg mt-lg-4" href="<?php echo esc_url( $zamhb_external_booking_link ); ?>" target="_blank"><?php echo esc_html( $zamhb_string_book_now ) ?></a>
                                                    <?php }else{ ?>
                                                            <a class="zamzam-hotel-booking-toggler-booking-form-modal btn-main btn-line no-bg mt-lg-4" href="#"><?php echo esc_html( $zamhb_string_book_now ) ?></a>
                                                        <?php }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="zamzam-hotel-booking-booking-modal">
                                <div class="zamzam-hotel-booking-booking-overlay"></div>
                                <div class="zamzam-hotel-booking-booking-modal-body">
                                    <button type="button" class="zamzam-hotel-booking-booking-modal-closer"><span class="dashicons dashicons-no"></span></button>
                                    <div class="zamzam-hotel-booking-booking-modal-content">
                                        <?php
                                            $ZAMHB_View->zamhb_get_booking_form_html($zamhb_accomodation_id, $zamhb_booking_form_style);
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                }
                
            ?>
            
           
            
            <div class="zamhb-row justify-content-center">
                <div class="col-lg-7 zamhb-text-center">
                    <h3 class="fadeInUp animated excerpt">
                        <?php echo esc_html( get_the_excerpt() ); ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="zamhb-accomodation-gallery-section">
            <?php
            if($zamhb_show_gallery) {
                $ZAMHB_View->zamhb_get_gallery_html($zamhb_accomodation_id, '', 'full', false);
            }
            ?>
        </div>
            
                        
        <div class="zamhb-container contents-container">

            <?php 
                while ( have_posts() ) : the_post(); ?>
                    <div class="zamhb-row">

                        <div id="zamhb-contents" class="full-width">
                           
                            <div class="zamhb-contnents-inner">
                                <div class="basic-information-list">
                                <?php 
                                    if ( ! empty( $zamhb_accomodation_info_group ) ) {
                                        foreach ( $zamhb_accomodation_info_group as $zamhb_group ) { ?>
                                            <p class="info">
                                                <?php 
                                                    if(!empty($zamhb_group['info_icon'])){ ?>
                                                        <i class="info-icon <?php echo esc_html($zamhb_group['info_icon']); ?>"></i>
                                                   <?php }

                                                    if(!empty($zamhb_group['info_icon_img']['url'])){ 
                                                        $zamhb_icon_img_url = $zamhb_group['info_icon_img']['url'];
                                                        ?>
                                                        <img src="<?php echo esc_url($zamhb_icon_img_url); ?>" alt="info Icon" class="info-icon">
                                                    <?php }
                                                ?>
                                                
                                                <span class="info-title"><?php echo esc_html($zamhb_group['info_title']); ?></span>
                                            </p>
                                        <?php }
                                    }
                                ?>
                                </div>
                                <?php 
                                 // Bricks content render
                                 $zamhb_bricks_data = false;
                                 if(class_exists('Bricks\Helpers')){
                                    $zamhb_bricks_data = Bricks\Helpers::get_bricks_data( get_the_ID(), 'content' );
                                 }
                                 

                                if ( $zamhb_bricks_data ) {
                                    Bricks\Frontend::render_content( $zamhb_bricks_data );
                                }else{
                                    the_content();
                                }
                                ?>
                                <?php  
                                    if($zamhb_show_day_wise_pricing){
                                        $ZAMHB_View->zamhb_day_wise_pricing_table_html($zamhb_accomodation_id, true); 
                                    }
                                ?>
                                <?php 
                                if($zamhb_show_check_in_out_time){
                                    $ZAMHB_View->zamhb_get_zamhb_check_in_out_times_html(true);
                                }
                                ?>
                                <?php 
                                if($zamhb_show_availability_calendar){
                                    $ZAMHB_View->zamhb_get_availability_calendar_html(); 
                                }
                                ?>
                            </div>
                            <?php do_action('zamhb_after_single_accomodation_content'); ?>
                        </div>
                    </div>
                <?php 
               

               endwhile; wp_reset_postdata();
            ?>
        </div>
        <?php 
            if($zamhb_related_accomodations){             
                // Check if the custom template exists in your plugin directory
                $zamhb_related_room_slider_plugin_template = ZAMHB_PATH . 'public/templates/template-parts/zamhb-related-accomodations.php';
                $zamhb_related_room_slider_theme_template = get_stylesheet_directory() . '/zamhb/templates/template-parts/zamhb-related-accomodations.php';
                $zamhb_related_room_slider_child_theme_template = get_template_directory() . '/zamhb/templates/template-parts/zamhb-related-accomodations.php';

                if (file_exists($zamhb_related_room_slider_child_theme_template)) {
                    $zamhb_related_room_slider_template = $zamhb_related_room_slider_child_theme_template;
                }else if (file_exists($zamhb_related_room_slider_theme_template)) {
                    $zamhb_related_room_slider_template = $zamhb_related_room_slider_theme_template;
                } else {
                    $zamhb_related_room_slider_template = $zamhb_related_room_slider_plugin_template;
                }
            
                require $zamhb_related_room_slider_template;
            }
        ?>
        

    </div>
<?php

if ( $zamhb_is_block_theme ) {
    echo $zamhb_block_footer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered block template part.
    ?>
    </div>
    <?php wp_footer(); ?>
    </body>
    </html>
    <?php
} else {
    get_footer();
}

