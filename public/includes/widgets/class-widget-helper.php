<?php
namespace Zamhb\Public\Widgets;

/**
 * Shared helper for Elementor and Bricks widgets.
 *
 * Centralizes accommodation queries, room card data extraction,
 * Swiper configuration, and reusable markup fragments.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Widget_Helper
 */
class Widget_Helper {

    /**
     * Build a WP_Query for published accommodations.
     */
    public static function get_accomodations_query( array $opts ): WP_Query {
        $per_page = isset( $opts['per_page'] ) && $opts['per_page'] !== '' && $opts['per_page'] !== null
            ? (int) $opts['per_page']
            : -1;

        $args = array(
            'post_type'      => 'zamhb_accomodation',
            'post_status'    => 'publish',
            'posts_per_page' => $per_page,
            'orderby'        => ! empty( $opts['orderby'] ) ? sanitize_key( $opts['orderby'] ) : 'date',
            'order'          => ! empty( $opts['order'] ) ? sanitize_key( $opts['order'] ) : 'DESC',
        );

        if ( ! empty( $opts['show_pagination'] ) && $per_page > 0 ) {
            $paged         = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : get_query_var( 'page' );
            $args['paged'] = max( 1, (int) $paged );
        } elseif ( ! empty( $opts['offset'] ) && (int) $opts['offset'] > 0 ) {
            $args['offset'] = (int) $opts['offset'];
        }

        if ( ! empty( $opts['category'] ) ) {
            $args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- limited widget taxonomy filter
                array(
                    'taxonomy'         => 'zamhb_category',
                    'field'            => 'slug',
                    'terms'            => $opts['category'],
                    'operator'         => 'IN',
                    'include_children' => (bool) apply_filters( 'zamhb_accomodation_grid_include_children', false, $opts['category'] ),
                ),
            );
        }

        return new WP_Query( $args );
    }

    /**
     * Extract normalized room data for grid, slider, and info widgets.
     */
    public static function get_room_card_data( int $accomodation_id, string $thumbnail_size = 'zamhb_thumbnail', int $excerpt_words = 25 ): array {
        static $hotel_core = null;
        static $hotel_view = null;
        static $settings   = null;

        if ( null === $hotel_core ) {
            $hotel_core = new ZAMHB_Core();
            $hotel_view = new ZAMHB_View();
            $settings   = get_option( 'zamhb_settings', array() );
            $settings   = is_array( $settings ) ? $settings : array();
        }

        $meta = get_post_meta( $accomodation_id, 'zamhb_accomodation_metaboxes', true );
        $meta = is_array( $meta ) ? $meta : array();

        $string_night      = ! empty( $settings['string_night'] ) ? $settings['string_night'] : 'night';
        $perodicity_string = apply_filters( 'zamhb_perodicity_string_in_loop', $string_night, $accomodation_id, $settings );

        $thumbnail_url = has_post_thumbnail( $accomodation_id )
            ? get_the_post_thumbnail_url( $accomodation_id, $thumbnail_size )
            : ZAMHB_URL . 'public/assets/img/placeholder.png';

        $info_items = ( ! empty( $meta['accomodation_info_group'] ) && is_array( $meta['accomodation_info_group'] ) )
            ? $meta['accomodation_info_group']
            : array();

        return array(
            'id'               => $accomodation_id,
            'title'            => get_the_title( $accomodation_id ),
            'url'              => get_the_permalink( $accomodation_id ),
            'thumbnail'        => $thumbnail_url,
            'price_html'       => $hotel_core->get_zamhb_min_price_html( $accomodation_id ),
            'numeric_price'    => $hotel_core->get_zamhb_min_price( $accomodation_id ),
            'periodicity_html' => ZAMHB_Helper::zamhb_price_periodicity_label_html( $accomodation_id, $perodicity_string ),
            'info_items'       => $info_items,
            'total_capacity'   => $meta['total_capacity'] ?? '',
            'excerpt'          => $hotel_view->zamhb_custom_excerpt( $excerpt_words, $accomodation_id ),
            'settings'         => $settings,
        );
    }

    /**
     * Build a unified Swiper configuration array for slider and gallery widgets.
     */
    public static function build_swiper_options( array $cfg, string $selector ): array {
        $autoplay_on = ( $cfg['autoplay'] ?? 'false' ) === 'true';
        $autoplay    = $autoplay_on
            ? array(
                'delay'                => (int) ( $cfg['interval'] ?? 3000 ),
                'pauseOnMouseEnter'    => ( $cfg['pause_on_hover'] ?? 'false' ) === 'true',
                'disableOnInteraction' => ( $cfg['pause_on_interaction'] ?? 'false' ) === 'true',
            )
            : false;

        $effect  = $cfg['effect'] ?? 'slide';
        $seffect = array();
        if ( 'fade' === $effect ) {
            $seffect = array( 'effect' => 'fade', 'fadeEffect' => array( 'crossFade' => true ) );
        } elseif ( 'creative' === $effect ) {
            $seffect = array(
                'effect'         => 'creative',
                'creativeEffect' => array(
                    'prev' => array( 'translate' => array( 0, 0, -400 ) ),
                    'next' => array( 'translate' => array( '100%', 0, 0 ) ),
                ),
            );
        } elseif ( in_array( $effect, array( 'cube', 'flip', 'coverflow', 'cards' ), true ) ) {
            $seffect = array( 'effect' => $effect );
        }

        $breakpoints = array();
        $map         = array(
            575  => $cfg['col_xs'] ?? '',
            767  => $cfg['col_sm'] ?? '',
            991  => $cfg['col_md'] ?? '',
            1199 => $cfg['col_lg'] ?? '',
        );
        foreach ( $map as $width => $cols ) {
            if ( ! empty( $cols ) ) {
                $breakpoints[ $width ] = array( 'slidesPerView' => (float) $cols );
            }
        }
        $gap                = (int) ( $cfg['item_gap'] ?? 24 );
        $col_xl             = ! empty( $cfg['col_xl'] ) ? (float) $cfg['col_xl'] : 3;
        $breakpoints[1399]  = array(
            'slidesPerView' => $col_xl,
            'spaceBetween'  => $gap,
        );

        $options = array_merge(
            array( 'slidesPerView' => 1 ),
            $seffect,
            array(
                'speed'          => (int) ( $cfg['speed'] ?? 800 ),
                'slidesPerGroup' => 1,
                'loop'           => ( $cfg['loop'] ?? 'false' ) === 'true',
                'autoplay'       => $autoplay,
                'spaceBetween'   => $gap,
                'centeredSlides' => ( $cfg['center_mode'] ?? 'false' ) === 'true',
                'breakpoints'    => $breakpoints,
            )
        );

        if ( ( $cfg['nav'] ?? 'false' ) === 'true' ) {
            $options['navigation'] = array(
                'nextEl' => $selector . ' .swiper-button-next',
                'prevEl' => $selector . ' .swiper-button-prev',
            );
        }

        if ( ( $cfg['dots'] ?? 'false' ) === 'true' ) {
            $options['pagination'] = array(
                'el'        => $selector . ' .swiper-pagination',
                'clickable' => true,
            );
        }

        return $options;
    }

    /**
     * Render accommodation info items as clean pill badges.
     */
    public static function render_info_pills( array $info_items, int $limit = 3, bool $with_icons = false ): string {
        if ( empty( $info_items ) ) {
            return '';
        }

        $html  = '';
        $count = 0;
        foreach ( $info_items as $item ) {
            if ( $limit > 0 && $count >= $limit ) {
                break;
            }
            $title = isset( $item['info_title'] ) ? trim( (string) $item['info_title'] ) : '';
            if ( '' === $title ) {
                continue;
            }
            $count++;

            $icon_html = '';
            if ( $with_icons ) {
                if ( ! empty( $item['info_icon'] ) ) {
                    $icon_html = '<i class="info-icon ' . esc_attr( $item['info_icon'] ) . '" aria-hidden="true"></i>';
                } elseif ( ! empty( $item['info_icon_img']['url'] ) ) {
                    $icon_html = '<img src="' . esc_url( $item['info_icon_img']['url'] ) . '" class="info-icon" alt="" />';
                }
            }

            $html .= '<span class="capacity zamhb-w-pill">' . $icon_html . '<span class="info-title">' . esc_html( $title ) . '</span></span>';
        }

        return $html;
    }
}

// Backward compatibility class alias.
if ( ! class_exists( 'ZAMHB_Widget_Helper' ) ) {
    class_alias( 'Zamhb\Public\Widgets\Widget_Helper', 'ZAMHB_Widget_Helper' );
}
