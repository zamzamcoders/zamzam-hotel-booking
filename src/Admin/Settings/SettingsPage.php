<?php
namespace Zamhb\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) exit;

class SettingsPage {
    const PARENT = 'edit.php?post_type=zamhb_accomodation';
    const SLUG   = 'zamhb-settings';

    private string $hook = '';

    public function register(): void {
        $this->hook = add_submenu_page(
            self::PARENT,
            __( 'Settings', 'zamzam-hotel-booking' ),
            __( 'Settings', 'zamzam-hotel-booking' ),
            'manage_options',
            self::SLUG,
            [ $this, 'render' ]
        );
        add_action( 'admin_menu',            [ $this, 'pin_bottom' ], 1002 );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
    }

    /**
     * Keep Settings as the last item in the Zamzam Hotel Booking submenu.
     */
    public function pin_bottom(): void {
        global $submenu;
        if ( empty( $submenu[ self::PARENT ] ) ) {
            return;
        }
        $settings = null;
        $rest     = [];
        foreach ( $submenu[ self::PARENT ] as $item ) {
            if ( isset( $item[2] ) && self::SLUG === $item[2] ) {
                $settings = $item;
            } else {
                $rest[] = $item;
            }
        }
        if ( $settings ) {
            $rest[]                  = $settings;
            $submenu[ self::PARENT ] = array_values( $rest );
        }
    }

    public function enqueue( string $hook ): void {
        if ( $hook !== $this->hook ) {
            return;
        }
        $asset = ZAMHB_PATH . 'build/settings.asset.php';
        $deps  = file_exists( $asset ) ? ( require $asset )['dependencies'] : [];
        $ver   = file_exists( $asset ) ? ( require $asset )['version'] : ZAMHB_VERSION;

        wp_enqueue_script( 'zamhb-settings', ZAMHB_URL . 'build/settings.js', $deps, $ver, true );
        wp_enqueue_style( 'zamhb-settings', ZAMHB_URL . 'build/settings.css', [], $ver );
        wp_enqueue_media();

        $sort_code_label = 'Sort code';
        if ( class_exists( 'ZAMHB_Native_BACS_Gateway' ) ) {
            $sort_code_label = \ZAMHB_Native_BACS_Gateway::sortcode_label(
                \ZAMHB_Native_BACS_Gateway::base_country()
            );
        }

        wp_localize_script( 'zamhb-settings', 'zamhbSettings', [
            'restUrl'        => rest_url( 'zamhb/v1/settings' ),
            'nonce'          => wp_create_nonce( 'wp_rest' ),
            'version'        => ZAMHB_VERSION,
            'current'        => SettingsRest::normalize_settings( get_option( 'zamhb_settings', [] ) ),
            'defaults'       => SettingsRest::get_defaults(),
            'pages'          => $this->get_pages(),
            'accommodations' => $this->get_accommodations(),
            'adminEmail'     => get_option( 'admin_email', '' ),
            'sortCodeLabel'  => $sort_code_label,
            'env'            => [
                'hasWooCommerce' => class_exists( 'WooCommerce' ),
                'hasSureCart'    => class_exists( 'SureCart' ),
            ],
            'i18n'           => [
                'saved'  => __( 'Settings saved.', 'zamzam-hotel-booking' ),
                'saving' => __( 'Saving...', 'zamzam-hotel-booking' ),
                'error'  => __( 'Save failed.', 'zamzam-hotel-booking' ),
            ],
        ] );
    }

    private function get_pages(): array {
        $out = [ [ 'value' => '', 'label' => __( 'Default', 'zamzam-hotel-booking' ) ] ];
        foreach ( get_pages( [ 'post_status' => 'publish' ] ) as $pg ) {
            $out[] = [ 'value' => (string) $pg->ID, 'label' => $pg->post_title ];
        }
        return $out;
    }

    private function get_accommodations(): array {
        $posts = get_posts( [
            'post_type'              => 'zamhb_accomodation',
            'post_status'            => 'publish',
            'posts_per_page'         => -1,
            'orderby'                => 'title',
            'order'                  => 'ASC',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ] );
        $out = [];
        foreach ( $posts as $post ) {
            $out[] = [
                'value' => (string) $post->ID,
                'label' => $post->post_title !== '' ? $post->post_title : sprintf( '#%d', $post->ID ),
            ];
        }
        return $out;
    }

    public function render(): void {
        echo '<div id="zamhb-settings-root"></div>';
    }
}
