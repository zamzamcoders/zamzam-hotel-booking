<?php
namespace Zamhb\Admin\Dashboard;

if ( ! defined( 'ABSPATH' ) ) exit;

class DashboardPage {

    const PARENT = 'edit.php?post_type=zamhb_accomodation';
    const SLUG   = 'zamhb-dashboard';

    private string $hook = '';

    public function register(): void {
        $this->hook = add_submenu_page(
            self::PARENT,
            __( 'Dashboard', 'zamzam-hotel-booking' ),
            __( 'Dashboard', 'zamzam-hotel-booking' ),
            'manage_options',
            self::SLUG,
            [ $this, 'render' ]
        );
        add_action( 'admin_menu',            [ $this, 'pin_top' ], 1001 );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
    }

    public function pin_top(): void {
        global $submenu;
        if ( empty( $submenu[ self::PARENT ] ) ) return;
        $dash = null; $rest = [];
        foreach ( $submenu[ self::PARENT ] as $item ) {
            if ( isset( $item[2] ) && self::SLUG === $item[2] ) $dash = $item;
            else $rest[] = $item;
        }
        if ( $dash ) {
            array_unshift( $rest, $dash );
            $submenu[ self::PARENT ] = array_values( $rest );
        }
    }

    public function enqueue( string $hook ): void {
        if ( $hook !== $this->hook ) return;
        $asset = ZAMHB_PATH . 'build/dashboard.asset.php';
        $deps  = file_exists( $asset ) ? ( require $asset )['dependencies'] : [];
        $ver   = file_exists( $asset ) ? ( require $asset )['version'] : ZAMHB_VERSION;
        wp_enqueue_script( 'zamhb-dashboard', ZAMHB_URL . 'build/dashboard.js', $deps, $ver, true );
        wp_enqueue_style(  'zamhb-dashboard', ZAMHB_URL . 'build/dashboard.css', [], $ver );
        $data = new DashboardData();
        wp_localize_script( 'zamhb-dashboard', 'zamhbDashboard', [
            'restUrl' => rest_url( 'zamhb/v1' ),
            'nonce'   => wp_create_nonce( 'wp_rest' ),
            'initial' => $data->get_all(),
            'links'   => $this->nav_links(),
            'i18n'    => [
                'loading'       => __( 'Loadingâ¦', 'zamzam-hotel-booking' ),
                'noData'        => __( 'No bookings found.', 'zamzam-hotel-booking' ),
                'error'         => __( 'Could not load data.', 'zamzam-hotel-booking' ),
                'totalBookings' => __( 'Total Bookings', 'zamzam-hotel-booking' ),
                'pending'       => __( 'Pending', 'zamzam-hotel-booking' ),
                'checkinsToday' => __( 'Check-ins Today', 'zamzam-hotel-booking' ),
                'checkoutsToday'=> __( 'Check-outs Today', 'zamzam-hotel-booking' ),
                'available'     => __( 'Available Rooms', 'zamzam-hotel-booking' ),
            ],
        ] );
    }

    private function nav_links(): array {
        return [
            'dashboard'    => admin_url( self::PARENT . '&page=' . self::SLUG ),
            'bookings'     => admin_url( 'edit.php?post_type=zamhb_booking' ),
            'rooms'        => admin_url( 'edit.php?post_type=zamhb_accomodation' ),
            'addRoom'      => admin_url( 'post-new.php?post_type=zamhb_accomodation' ),
            'addBooking'   => admin_url( 'post-new.php?post_type=zamhb_booking' ),
            'availability' => admin_url( 'edit.php?post_type=zamhb_accomodation&page=zamhb_bookings_calendar' ),
            'pricing'      => admin_url( 'edit.php?post_type=zamhb_session' ),
            'coupons'      => admin_url( 'edit.php?post_type=zamhb_coupon' ),
            'services'     => admin_url( 'edit.php?post_type=zamhb_service' ),
            'settings'     => admin_url( 'edit.php?post_type=zamhb_accomodation&page=zamhb-settings' ),
        ];
    }

    public function render(): void {
        echo '<div id="zamhb-dashboard-root"></div>';
    }
}
