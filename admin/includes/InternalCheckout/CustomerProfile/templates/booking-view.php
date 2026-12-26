<?php
/**
 * Booking detail view rendered inside the account modal (via AJAX).
 *
 * @var array $b Detail view-model from ZAMHB_Native_Account_Bookings::get_detail_view().
 */
if ( ! defined( 'ABSPATH' ) ) exit;
if ( empty( $b ) || empty( $b['id'] ) ) {
    echo '<p>' . esc_html__( 'Booking not found.', 'zamzam-hotel-booking' ) . '</p>';
    return;
}
?>
<div class="zamhb-account-booking-detail">
    <div class="zamhb-account-detail-head">
        <h3><?php
            /* translators: %d: booking ID */
            printf( esc_html__( 'Booking #%d', 'zamzam-hotel-booking' ), (int) $b['id'] );
        ?></h3>
        <span class="zamhb-badge zamhb-badge--<?php echo esc_attr( $b['status'] ); ?>"><?php echo esc_html( $b['status_label'] ); ?></span>
    </div>

    <h4 class="zamhb-account-detail-title"><?php esc_html_e( 'Booking information', 'zamzam-hotel-booking' ); ?></h4>
    <table class="zamhb-account-detail-table">
        <tr><th><?php esc_html_e( 'Accomodation', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['accomodation'] ); ?></td></tr>
        <tr><th><?php esc_html_e( 'Check-in', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( trim( $b['check_in_label'] . ' ' . $b['check_in_time'] ) ); ?></td></tr>
        <tr><th><?php esc_html_e( 'Check-out', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( trim( $b['check_out_label'] . ' ' . $b['check_out_time'] ) ); ?></td></tr>
        <tr><th><?php esc_html_e( 'Rooms', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['room_quantity'] ); ?></td></tr>
    </table>

    <h4 class="zamhb-account-detail-title"><?php esc_html_e( 'Guests', 'zamzam-hotel-booking' ); ?></h4>
    <table class="zamhb-account-detail-table">
        <tr><th><?php esc_html_e( 'Adults', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['adults'] ); ?></td></tr>
        <tr><th><?php esc_html_e( 'Children', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['children'] ); ?></td></tr>
        <?php if ( $b['extra_beds'] > 0 ) : ?>
            <tr><th><?php esc_html_e( 'Extra beds', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['extra_beds'] ); ?></td></tr>
        <?php endif; ?>
    </table>

    <h4 class="zamhb-account-detail-title"><?php esc_html_e( 'Guest details', 'zamzam-hotel-booking' ); ?></h4>
    <table class="zamhb-account-detail-table">
        <tr><th><?php esc_html_e( 'Name', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['customer_name'] ); ?></td></tr>
        <tr><th><?php esc_html_e( 'Email', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['customer_email'] ); ?></td></tr>
        <?php if ( $b['customer_phone'] ) : ?>
            <tr><th><?php esc_html_e( 'Phone', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['customer_phone'] ); ?></td></tr>
        <?php endif; ?>
        <?php
        /**
         * Extra rows in the guest-details table.
         *
         * Add-ons that collect their own checkout fields print
         * `<tr><th>…</th><td>…</td></tr>` here. Output must be escaped
         * by the callback.
         *
         * @param array $b Booking detail view-model.
         */
        do_action( 'zamhb_native_account_guest_detail_rows', $b );
        ?>
    </table>

    <?php if ( $b['extra_services'] ) : ?>
        <h4 class="zamhb-account-detail-title"><?php esc_html_e( 'Additional services', 'zamzam-hotel-booking' ); ?></h4>
        <p class="zamhb-account-detail-text"><?php echo esc_html( $b['extra_services'] ); ?></p>
    <?php endif; ?>

    <h4 class="zamhb-account-detail-title"><?php esc_html_e( 'Payment', 'zamzam-hotel-booking' ); ?></h4>
    <table class="zamhb-account-detail-table">
        <tr><th><?php esc_html_e( 'Subtotal', 'zamzam-hotel-booking' ); ?></th><td><?php echo wp_kses_post( $b['subtotal_html'] ); ?></td></tr>
        <?php if ( $b['coupon_code'] ) : ?>
            <tr><th><?php esc_html_e( 'Coupon', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['coupon_code'] ); ?> (− <?php echo wp_kses_post( $b['coupon_html'] ); ?>)</td></tr>
        <?php endif; ?>
        <tr><th><?php esc_html_e( 'Tax', 'zamzam-hotel-booking' ); ?></th><td><?php echo wp_kses_post( $b['tax_html'] ); ?></td></tr>
        <tr><th><?php esc_html_e( 'Total', 'zamzam-hotel-booking' ); ?></th><td><strong><?php echo wp_kses_post( $b['total_html'] ); ?></strong></td></tr>
        <tr><th><?php esc_html_e( 'Paid', 'zamzam-hotel-booking' ); ?></th><td><?php echo wp_kses_post( $b['paid_html'] ); ?></td></tr>
        <?php if ( $b['gateway'] ) : ?>
            <tr><th><?php esc_html_e( 'Method', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( ucwords( str_replace( [ '-', '_' ], ' ', $b['gateway'] ) ) ); ?></td></tr>
        <?php endif; ?>
    </table>

    <?php if ( 'cancelled' === $b['status'] && $b['cancelled_at'] ) : ?>
        <h4 class="zamhb-account-detail-title"><?php esc_html_e( 'Cancellation', 'zamzam-hotel-booking' ); ?></h4>
        <table class="zamhb-account-detail-table">
            <tr><th><?php esc_html_e( 'Cancelled on', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( ZAMHB_Helper::zamhb_format_date( $b['cancelled_at'] ) ); ?></td></tr>
            <?php if ( $b['cancelled_by'] ) : ?>
                <tr><th><?php esc_html_e( 'Cancelled by', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( ucfirst( $b['cancelled_by'] ) ); ?></td></tr>
            <?php endif; ?>
            <?php if ( $b['cancel_reason'] ) : ?>
                <tr><th><?php esc_html_e( 'Reason', 'zamzam-hotel-booking' ); ?></th><td><?php echo esc_html( $b['cancel_reason'] ); ?></td></tr>
            <?php endif; ?>
        </table>
    <?php endif; ?>
</div>
