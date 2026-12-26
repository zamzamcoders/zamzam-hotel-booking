<?php
namespace Zamhb\Admin\Calendar;

if ( ! defined( 'ABSPATH' ) ) exit;

class CalendarPage {
    const HOOK = 'zamhb_accomodation_page_zamhb_bookings_calendar';

    public function register(): void {
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
    }

    public function enqueue( string $hook ): void {
        if ( $hook !== self::HOOK ) {
            return;
        }

        $asset = ZAMHB_PATH . 'build/calendar.asset.php';
        $deps  = file_exists( $asset ) ? ( require $asset )['dependencies'] : [];
        $ver   = file_exists( $asset ) ? ( require $asset )['version'] : ZAMHB_VERSION;

        wp_enqueue_script( 'zamhb-calendar', ZAMHB_URL . 'build/calendar.js', $deps, $ver, true );
        wp_enqueue_style( 'zamhb-calendar', ZAMHB_URL . 'build/calendar.css', [], $ver );

        wp_localize_script( 'zamhb-calendar', 'zamhbCalendar', [
            'restUrl' => rest_url( 'zamhb/v1' ),
            'nonce'   => wp_create_nonce( 'wp_rest' ),
            'initial' => ( new CalendarData() )->get_month(),
        ] );
    }
}
