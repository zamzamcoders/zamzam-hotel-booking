<?php
 if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
add_action( 'init', 'zamhb_accomodaiton_taxonomy_init', 0 );

  
function zamhb_accomodaiton_taxonomy_init() {

  // Accomodation Category
  $labels = array(
    'name' => _x( 'Categories', 'taxonomy general name', 'zamzam-hotel-booking' ),
    'singular_name' => _x( 'Category', 'taxonomy singular name', 'zamzam-hotel-booking' ),
    'search_items' =>  __( 'Search Categories', 'zamzam-hotel-booking' ),
    'all_items' => __( 'All Categories', 'zamzam-hotel-booking' ),
    'parent_item' => __( 'Parent Category', 'zamzam-hotel-booking' ),
    'parent_item_colon' => __( 'Parent Category:', 'zamzam-hotel-booking' ),
    'edit_item' => __( 'Edit Category', 'zamzam-hotel-booking' ), 
    'update_item' => __( 'Update Category', 'zamzam-hotel-booking' ),
    'add_new_item' => __( 'Add New Category', 'zamzam-hotel-booking' ),
    'new_item_name' => __( 'New Category Name', 'zamzam-hotel-booking' ),
    'menu_name' => __( 'Categories', 'zamzam-hotel-booking' ),
  );    
  
// Now register the taxonomy
  register_taxonomy('zamhb_category',array('zamhb_accomodation'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_in_rest' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'zamhb_category' ),
  ));
  
}



