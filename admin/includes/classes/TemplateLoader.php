<?php
namespace Zamhb\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class_alias( __NAMESPACE__ . '\ZAMHB_Templates', 'ZAMHB_Templates' );

class ZAMHB_Templates {


    private static $_instance = null;
	
	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

    public function __construct() {

        if ( did_action( 'plugins_loaded' ) ) {
            $this->init();
        } else {
            add_action( 'plugins_loaded', [ $this, 'init' ] );
        }

	}

    public function init() {
        add_filter('template_include', [$this, 'zamhb_accomodation_templates']);
        add_filter('the_content', [$this, 'zamhb_page_contents']);
        add_filter('the_content', [$this, 'zamhb_search_result_page_contents']);
	}

    function zamhb_is_block_theme() {
        return function_exists( 'wp_is_block_theme' ) && wp_is_block_theme();
    }

    
    public function zamhb_accomodation_templates($template) {
        
        if (is_singular('zamhb_accomodation')) {
            $zamhb_settings = get_option('zamhb_settings', []);
            $template_style = 'style-one';

           
            if (isset($zamhb_settings['single-page-template-style']) && !empty($zamhb_settings['single-page-template-style'])) {
                $template_style = $zamhb_settings['single-page-template-style']; // Return original content if settings are not properly set
            }

            // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
            if (!empty($_GET['template-style'])) {
                // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
                $template_style = sanitize_text_field( wp_unslash( $_GET['template-style'] ) );
            }

            
            $template_style = ZAMHB_Helper::zamhb_allowed_style( $template_style, [ 'style-one', 'style-two' ], 'style-one' );

           
            $plugin_template = ZAMHB_PATH . 'public/templates/single/single-zamhb_accomodation-' . $template_style . '.php';
            $theme_template = get_stylesheet_directory() . '/zamhb/templates/single/single-zamhb_accomodation-' . $template_style . '.php';
            $child_theme_template = get_template_directory() . '/zamhb/templates/single/single-zamhb_accomodation-' . $template_style . '.php';
    
            if (file_exists($child_theme_template)) {
                $template = $child_theme_template;
            } elseif (file_exists($theme_template)) {
                $template = $theme_template;
            } else {
                $template = $plugin_template;
            }

    
            if (file_exists($template)) {
                // Use the custom template
                return $template;
            }
        }

        if (is_post_type_archive('zamhb_accomodation') || is_tax( 'zamhb_category' )) {
            if ( $this->zamhb_is_block_theme() ) {
                return $template;
            }
            // Check if the custom template exists in your plugin directory
            $plugin_template = ZAMHB_PATH . 'public/templates/archive-zamhb_accomodation.php';
            $theme_template = get_stylesheet_directory() . '/zamhb/templates/archive-zamhb_accomodation.php';
            $child_theme_template = get_template_directory() . '/zamhb/templates/archive-zamhb_accomodation.php';
    
            if (file_exists($child_theme_template)) {
                $template = $child_theme_template;
            } elseif (file_exists($theme_template)) {
                $template = $theme_template;
            } else {
                $template = $plugin_template;
            }
    
    
            if (file_exists($template)) {
                // Use the custom template
                return $template;
            }
        }
        
       
        return $template;
    }

    public function zamhb_page_contents($content) {
       
        static $rendering = false;
        if ($rendering) {
            return $content;
        }

        // Retrieve the plugin settings
        $zamhb_settings = get_option('zamhb_settings');

      
        if (empty($zamhb_settings) || empty($zamhb_settings['archive-page'])) {
            return $content; // Return original content if settings are not properly set
        }
    
       
        $page_id = $zamhb_settings['archive-page'];

    
        // Get the current page ID
        $selected_page_id = get_queried_object_id();

        
       
        if ($selected_page_id == $page_id) {
            $rendering = true;
            $output = do_shortcode('[zamhb_accomodation_grid]');
            $rendering = false;
            return $output;
        }

        // If IDs don't match, return the original content
        return $content;
    }

    public function zamhb_search_result_page_contents($content) {
       
        static $rendering = false;
        if ($rendering) {
            return $content;
        }

       
        $zamhb_settings = get_option('zamhb_settings');

       
        if (empty($zamhb_settings) || empty($zamhb_settings['search-result-page'])) {
            return $content;
        }
    
        
        $search_result_page_id = $zamhb_settings['search-result-page'];
    
       
        $selected_page_id = get_queried_object_id();

        
        
        if($selected_page_id == $search_result_page_id){
            $rendering = true;
            $output = do_shortcode('[zamhb_accomodation_search_result]');
            $rendering = false;
            return $output;
        }

      
        return $content;
    }

}
ZAMHB_Templates::instance();