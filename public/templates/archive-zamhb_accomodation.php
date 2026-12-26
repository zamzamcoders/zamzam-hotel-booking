<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
get_header();


$zamhb_plugin_template = ZAMHB_PATH . 'public/templates/zamzam-hotel-booking-archive.php';
$zamhb_theme_template = get_stylesheet_directory() . '/zamhb/templates/zamzam-hotel-booking-archive.php';
$zamhb_child_theme_template = get_template_directory() . '/zamhb/templates/zamzam-hotel-booking-archive.php';

if (file_exists($zamhb_child_theme_template)) {
    $zamhb_template = $zamhb_child_theme_template;
} elseif (file_exists($zamhb_theme_template)) {
    $zamhb_template = $zamhb_theme_template;
} else {
    $zamhb_template = $zamhb_plugin_template;
}

include $zamhb_template;

get_footer();
