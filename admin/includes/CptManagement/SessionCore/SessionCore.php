<?php
namespace Zamhb\Admin\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SessionCore {

    private $post_type = 'zamhb_session';

    public function __construct() {
        $this->init_hooks();
    }

    private function init_hooks() {
        add_action( 'init', [ $this, 'register_post_type' ] );
        add_action( 'admin_init', [ $this, 'include_metaboxes' ] );
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Seasons', 'Post type general name', 'zamzam-hotel-booking' ),
            'singular_name'         => _x( 'Season', 'Post type singular name', 'zamzam-hotel-booking' ),
            'menu_name'             => _x( 'Seasons', 'Admin Menu text', 'zamzam-hotel-booking' ),
            'name_admin_bar'        => _x( 'Season', 'Add New on Toolbar', 'zamzam-hotel-booking' ),
            'add_new'               => __( 'Add New', 'zamzam-hotel-booking' ),
            'add_new_item'          => __( 'Add New Season', 'zamzam-hotel-booking' ),
            'new_item'              => __( 'New Season', 'zamzam-hotel-booking' ),
            'edit_item'             => __( 'Edit Season', 'zamzam-hotel-booking' ),
            'view_item'             => __( 'View Season', 'zamzam-hotel-booking' ),
            'all_items'             => __( 'All Seasons', 'zamzam-hotel-booking' ),
            'search_items'          => __( 'Search Seasons', 'zamzam-hotel-booking' ),
            'parent_item_colon'     => __( 'Parent Seasons:', 'zamzam-hotel-booking' ),
            'not_found'             => __( 'No Seasons found.', 'zamzam-hotel-booking' ),
            'not_found_in_trash'    => __( 'No Seasons found in Trash.', 'zamzam-hotel-booking' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => false,
            'menu_icon'          => 'dashicons-building',
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'zamhb_session' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'show_in_rest'       => true,
            'supports'           => array( 'title' ),
        );

        if ( function_exists( 'zamhb_admin_post_type_capabilities' ) ) {
            $args['capabilities'] = zamhb_admin_post_type_capabilities( $this->post_type );
            $args['map_meta_cap'] = true;
        }

        register_post_type( $this->post_type, $args );
    }

    public function include_metaboxes() {
        $file = __DIR__ . '/metaboxes.php';
        if ( file_exists( $file ) ) {
            include_once $file;
        }
    }
}
