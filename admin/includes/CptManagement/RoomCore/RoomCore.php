<?php
namespace Zamhb\Admin\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RoomCore {

    private $post_type = 'zamhb_accomodation';

    public function __construct() {
        $this->init_hooks();
        $this->include_dependencies();
    }

    private function init_hooks() {
        add_action( 'init', [ $this, 'register_post_type' ] );
        add_filter( 'register_post_type_args', [ $this, 'change_archive_base' ], 10, 2 );
    }

    private function include_dependencies() {
        $dir = __DIR__ . '/';
        if ( file_exists( $dir . 'metaboxes-native.php' ) ) {
            include_once $dir . 'metaboxes-native.php';
        }
        if ( file_exists( $dir . 'taxonomies.php' ) ) {
            include_once $dir . 'taxonomies.php';
        }
        if ( file_exists( $dir . 'taxonomies-metaboxes.php' ) ) {
            include_once $dir . 'taxonomies-metaboxes.php';
        }
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Accomodations', 'Post type general name', 'zamzam-hotel-booking' ),
            'singular_name'         => _x( 'Accomodation', 'Post type singular name', 'zamzam-hotel-booking' ),
            'menu_name'             => _x( 'Zamzam Hotel Booking', 'Admin Menu text', 'zamzam-hotel-booking' ),
            'name_admin_bar'        => _x( 'Accomodation', 'Add New on Toolbar', 'zamzam-hotel-booking' ),
            'add_new'               => __( 'Add Accomodation', 'zamzam-hotel-booking' ),
            'add_new_item'          => __( 'Add New Accomodation', 'zamzam-hotel-booking' ),
            'new_item'              => __( 'New Accomodation', 'zamzam-hotel-booking' ),
            'edit_item'             => __( 'Edit Accomodation', 'zamzam-hotel-booking' ),
            'view_item'             => __( 'View Accomodation', 'zamzam-hotel-booking' ),
            'all_items'             => __( 'All Accomodations', 'zamzam-hotel-booking' ),
            'search_items'          => __( 'Search Accomodations', 'zamzam-hotel-booking' ),
            'parent_item_colon'     => __( 'Parent Accomodations:', 'zamzam-hotel-booking' ),
            'not_found'             => __( 'No accomodations found.', 'zamzam-hotel-booking' ),
            'not_found_in_trash'    => __( 'No accomodations found in Trash.', 'zamzam-hotel-booking' ),
            'featured_image'        => _x( 'Accomodation Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'archives'              => _x( 'Accomodation archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'zamzam-hotel-booking' ),
            'insert_into_item'      => _x( 'Insert into accomodation', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'zamzam-hotel-booking' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this accomodation', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'zamzam-hotel-booking' ),
            'filter_items_list'     => _x( 'Filter accomodations list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'zamzam-hotel-booking' ),
            'items_list_navigation' => _x( 'Accomodations list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'zamzam-hotel-booking' ),
            'items_list'            => _x( 'Accomodations list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'zamzam-hotel-booking' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'menu_icon'          => plugins_url( 'img/fav.svg', __FILE__ ),
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'zamhb_accomodation' ),
            'capability_type'    => 'post',
            'taxonomies'         => array( 'zamhb_category' ),
            'map_meta_cap'       => true,
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'comments' ),
            'show_in_rest'       => true,
        );

        if ( class_exists( 'WooCommerce' ) ) {
            $args['capability_type'] = 'product';
        }

        register_post_type( $this->post_type, $args );
    }

    public function change_archive_base( $args, $post_type ) {
        $settings = get_option( 'zamhb_settings', [] );
        $base_name = isset( $settings['accomodation_base_name'] ) ? trim( $settings['accomodation_base_name'] ) : '';

        if ( ! empty( $base_name ) && $this->post_type === $post_type ) {
            $args['rewrite']['slug'] = function_exists( 'zamhb_get_translated_string' ) ? zamhb_get_translated_string( $base_name ) : sanitize_title( $base_name );
            $args['has_archive'] = true;
        }

        return $args;
    }
}
