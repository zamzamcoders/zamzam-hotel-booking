<?php
namespace Zamhb\Public\Scripts;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Dynamic CSS injector.
 *
 * Generates theme, calendar, and layout CSS from plugin options and attaches
 * it to the front-end stylesheet.
 */
class Zamhb_Dynamic_Css {

    /**
     * Enqueue dynamic CSS on the front end.
     */
    public static function register() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'zamhb_dynamic_css' ) );
    }

    /**
     * Output the dynamic CSS block.
     */
    public static function zamhb_dynamic_css() {

        $zamhb_settings = get_option( 'zamhb_settings', [] );
        $zamhb_settings = is_array($zamhb_settings) ? $zamhb_settings : [];
        $theme_colors = !empty($zamhb_settings['theme-colors']) && is_array($zamhb_settings['theme-colors']) && count($zamhb_settings['theme-colors']) > 0 ? $zamhb_settings['theme-colors'] : '';
        $primary_color = !empty($theme_colors['primary-color']) ? $theme_colors['primary-color'] : '';
        $secondary_color = !empty($theme_colors['secondary-color']) ? $theme_colors['secondary-color'] : '';
        $territory_color = !empty($theme_colors['territory-color']) ? $theme_colors['territory-color'] : '';
        $success_color = !empty($theme_colors['success-color']) ? $theme_colors['success-color'] : '';
        $danger_color = !empty($theme_colors['danger-color']) ? $theme_colors['danger-color'] : '';
        $dark_color = !empty($theme_colors['dark-color']) ? $theme_colors['dark-color'] : '';
        $text_color = !empty($theme_colors['text-color']) ? $theme_colors['text-color'] : '';
        $white_color = !empty($theme_colors['white-color']) ? $theme_colors['white-color'] : '';
        $border_color = !empty($theme_colors['border-color']) ? $theme_colors['border-color'] : '';

        $calendar_colors = !empty($zamhb_settings['calendar-colors']) && is_array($zamhb_settings['calendar-colors']) && count($zamhb_settings['calendar-colors']) > 0 ? $zamhb_settings['calendar-colors'] : '';
        $booked_bg_color = !empty($calendar_colors['booked-bg-color']) ? $calendar_colors['booked-bg-color'] : '#bebcbb';
        $active_bg_color = !empty($calendar_colors['active-bg-color']) ? $calendar_colors['active-bg-color'] : '#ab8965';
        $inrange_bg_color = !empty($calendar_colors['inrange-bg-color']) ? $calendar_colors['inrange-bg-color'] : '#181818';

        $booked_color = !empty($calendar_colors['booked-color']) ? $calendar_colors['booked-color'] : '#181818';
        $active_color = !empty($calendar_colors['active-color']) ? $calendar_colors['active-color'] : '#fff';
        $inrange_color = !empty($calendar_colors['inrange-color']) ? $calendar_colors['inrange-color'] : '#fff';

        $reserved_bg_color = !empty($calendar_colors['reserved-bg-color']) ? $calendar_colors['reserved-bg-color'] : '#70533a';
        $reserved_color = !empty($calendar_colors['reserved-color']) ? $calendar_colors['reserved-color'] : '#fff';

        $page_padding = !empty($zamhb_settings['page-spacing']) ? $zamhb_settings['page-spacing'] : '';
        $page_container_size = !empty($zamhb_settings['page-container-size']) ? $zamhb_settings['page-container-size'] : '';

        $custom_css = "";

        if (!empty($theme_colors)) {
            $custom_css .= "
            :root {
                --zamhb-primary-color: " . esc_attr($primary_color) . ";
                --zamhb-secondary-color: " . esc_attr($secondary_color) . ";
                --zamhb-territory-color: " . esc_attr($territory_color) . ";
                --zamhb-success-color: " . esc_attr($success_color) . ";
                --zamhb-danger-color: " . esc_attr($danger_color) . ";
                --zamhb-dark-color: " . esc_attr($dark_color) . ";
                --zamhb-text-color: " . esc_attr($text_color) . ";
                --zamhb-white-color: " . esc_attr($white_color) . ";
                --zamhb-border-color: " . esc_attr($border_color) . ";
            }
            ";
        }

        if (!empty($calendar_colors)) {
            $custom_css .= "
            :root {
                --zamhb-booked-bg-color: " . esc_attr($booked_bg_color) . ";
                --zamhb-active-bg-color: " . esc_attr($active_bg_color) . ";
                --zamhb-inrange-bg-color: " . esc_attr($inrange_bg_color) . ";
                --zamhb-booked-color: " . esc_attr($booked_color) . ";
                --zamhb-active-color: " . esc_attr($active_color) . ";
                --zamhb-inrange-color: " . esc_attr($inrange_color) . ";
                --zamhb-reserved-bg-color: " . esc_attr($reserved_bg_color) . ";
                --zamhb-reserved-color: " . esc_attr($reserved_color) . ";
            }
            ";
        }

        if(!empty($page_padding)) {
            $custom_css .= "
            .zamhb-archive-wrapper.zamhb-container, .zamhb-details-page .zamhb-container {";
            
            if(!empty($page_padding['top'])) {
                $custom_css .= "padding-top: " . esc_attr($page_padding['top']) . "px;";
            }
            if(!empty($page_padding['bottom'])) {
                $custom_css .= "padding-bottom: " . esc_attr($page_padding['bottom']) . "px;";
            }

            $custom_css .= "
            }
            ";
        }

        if(!empty($page_container_size)) {
            $custom_css .= "
            .zamhb-container {";
            
            if(!empty($page_container_size['width'])) {
                $custom_css .= "max-width: " . esc_attr($page_container_size['width']) . "px;";
            }

            $custom_css .= "
            }
            ";
        }

        if(defined('ELEMENTOR_VERSION')) {
            $custom_css .= "
            body.single .accomodation-gallery .swiper-button-prev svg {
                rotate: 180deg;
            }
            ";
        }

            wp_add_inline_style('zamhb-style', $custom_css);
        }
    }


    if ( ! function_exists( 'zamhb_dynamic_css' ) ) {
        function zamhb_dynamic_css() {
            \Zamhb\Public\Scripts\Zamhb_Dynamic_Css::zamhb_dynamic_css();
        }
    }


    \Zamhb\Public\Scripts\Zamhb_Dynamic_Css::register();

    add_action( 'elementor/editor/after_enqueue_styles', function() {
        $icon_url = esc_url( ZAMHB_URL . 'public/assets/img/zamzam-hotel-booking-icon.png' );

        wp_register_style( 'zamhb-elementor-editor', false, array(), ZAMHB_VERSION );
        wp_enqueue_style( 'zamhb-elementor-editor' );
        wp_add_inline_style( 'zamhb-elementor-editor', "
            .elementor-panel .zamzam-hotel-booking-widget-icon {
                background-image: url('{$icon_url}');
                background-size: cover;
                background-position: center;
                width: 20px;
                height: 20px;
                display: inline-block;
            }

            .elementor-panel .zamzam-hotel-booking-widget-icon:before {
                content: \"\";
                display: none;
            }
        " );
    });