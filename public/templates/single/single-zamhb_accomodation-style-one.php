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

$ZAMHB_View = new ZAMHB_View(); 
$zamhb_accomodation_id = get_the_ID();
$zamhb_accomodation_metaboxes = get_post_meta($zamhb_accomodation_id, 'zamhb_accomodation_metaboxes', true);

$zamhb_accomodation_info_group = !empty($zamhb_accomodation_metaboxes['accomodation_info_group']) ? $zamhb_accomodation_metaboxes['accomodation_info_group'] : array();
$zamhb_settings = get_option('zamhb_settings');
$zamhb_booking_form_style = isset($zamhb_settings['booking-form-style']) && !empty($zamhb_settings['booking-form-style']) ? $zamhb_settings['booking-form-style'] : 'style-two';

if (isset($_GET['nonce']) && wp_verify_nonce( sanitize_text_field(wp_unslash($_GET['nonce'])), ZAMHB_Helper::generate_secure_nonce_action('zamhb_global_nonce_action'))) {
    $zamhb_booking_form_style = !empty($_GET['booking-form-style']) ? sanitize_text_field(wp_unslash($_GET['booking-form-style'])) : $zamhb_booking_form_style;
}

$zamhb_booking_type = isset($zamhb_settings['booking-type']) && !empty($zamhb_settings['booking-type']) ? $zamhb_settings['booking-type'] : 'woocommerce';
$zamhb_hotel_core = new ZAMHB_Core();
$zamhb_price = $zamhb_hotel_core->get_zamhb_min_price_html($zamhb_accomodation_id);
$zamhb_numeric_price = $zamhb_hotel_core->get_zamhb_min_price($zamhb_accomodation_id);
$zamhb_booking_form = $zamhb_settings['booking-form'] ?? true;
$zamhb_post_class = 'zamhb-details-page';
$zamhb_post_class = !$zamhb_booking_form || $zamhb_booking_type == 'disable' || empty($zamhb_numeric_price) ? $zamhb_post_class . ' zamhb-disabled-booking' : $zamhb_post_class;
$zamhb_related_accomodations = isset($zamhb_settings['related-accomodation-switcher-in-single']) && !empty($zamhb_settings['related-accomodation-switcher-in-single']) ? $zamhb_settings['related-accomodation-switcher-in-single'] : '';

$zamhb_string_related_sub_title = isset($zamhb_settings['string_related_sub_title']) && !empty($zamhb_settings['string_related_sub_title']) ? $zamhb_settings['string_related_sub_title'] : '';
$zamhb_string_related__title = isset($zamhb_settings['string_related__title']) && !empty($zamhb_settings['string_related__title']) ? $zamhb_settings['string_related__title'] : '';

$zamhb_show_day_wise_pricing = $zamhb_settings['day-wise-pricing'] ?? true;
$zamhb_show_check_in_out_time = $zamhb_settings['check-in-out-time'] ?? true;
$zamhb_show_availability_calendar = $zamhb_settings['availability-calendar'] ?? true;
$zamhb_show_gallery = $zamhb_settings['accomodation-gallery'] ?? true;


?>
    <div <?php post_class( $zamhb_post_class ); ?>>
        <div class="zamhb-accomodation-gallery-section">
                <?php
            if($zamhb_show_gallery) {
                $ZAMHB_View->zamhb_get_gallery_html($zamhb_accomodation_id, '', 'full', false);
            }
            ?>
        </div>
        <div class="zamhb-container">
            <?php 
                while ( have_posts() ) : the_post(); ?>
                    <div class="zamhb-row">

                        <div id="zamhb-contents">
                            <h1 class="zamhb-single-title"> <?php  the_title(); ?> </h1>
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
                                
                                if($zamhb_show_day_wise_pricing){
                                    $ZAMHB_View->zamhb_day_wise_pricing_table_html($zamhb_accomodation_id, true); 
                                }
                                
                                ?>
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

                        <div id="zamhb-aside">
                            <?php
                                if($zamhb_booking_form && $zamhb_booking_type != 'disable' && !empty($zamhb_numeric_price)){
                                    $ZAMHB_View->zamhb_get_booking_form_html($zamhb_accomodation_id, $zamhb_booking_form_style);
                                }
                            ?>
                        </div>
                    </div>
                
                <?php 

                
                
                endwhile; wp_reset_postdata();
            ?>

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
                
                    include $zamhb_related_room_slider_template;
                }
            ?>
        </div>        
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
?>