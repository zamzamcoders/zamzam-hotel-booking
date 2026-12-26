<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * Template Name: Zamzam Hotel Booking Search Result
 * Description: A Page template for accoodation sarch.
 */
get_header();

    // Check if the custom template exists in your plugin directory
    $zamhb_plugin_template = ZAMHB_PATH . 'public/templates/template-parts/zamhb-search-results.php';
    $zamhb_theme_template = get_stylesheet_directory() . '/zamhb/templates/template-parts/zamhb-search-results.php';
    $zamhb_child_theme_template = get_template_directory() . '/zamhb/templates/template-parts/zamhb-search-results.php';

    if (file_exists($zamhb_child_theme_template)) {
        $zamhb_template = $zamhb_child_theme_template;
    } elseif (file_exists($zamhb_theme_template)) {
        $zamhb_template = $zamhb_theme_template;
    } else {
        $zamhb_template = $zamhb_plugin_template;
    }

    
include $zamhb_template;

get_footer();