<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * Template Name: Zamzam Hotel Booking Search
 * Description: A Page template for accoodation sarch.
 */

$zamhb_view = new ZAMHB_View();
$zamhb_search_form = $zamhb_view->zamhb_get_search_form_html();  
echo $zamhb_search_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML template output.

