<?php
/**
 * Dashboard tab: greeting, customer info and booking counters.
 *
 * @var ZAMHB_Native_Account          $account
 * @var ZAMHB_Native_Account_Bookings $bookings
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$zamhb_user  = wp_get_current_user();
$zamhb_stats = $bookings->get_dashboard_stats( $zamhb_user );

// Last 5 bookings for the quick list.
$zamhb_recent_ids = array_slice( $account->customer->get_user_booking_ids( $zamhb_user ), 0, 5 );

$zamhb_cards = [
    [ 'label' => __( 'Total Bookings', 'zamzam-hotel-booking' ),     'value' => $zamhb_stats['total'],     'mod' => 'total' ],
    [ 'label' => __( 'Active Bookings', 'zamzam-hotel-booking' ),    'value' => $zamhb_stats['active'],    'mod' => 'active' ],
    [ 'label' => __( 'Upcoming Bookings', 'zamzam-hotel-booking' ),  'value' => $zamhb_stats['upcoming'],  'mod' => 'upcoming' ],
    [ 'label' => __( 'Cancelled Bookings', 'zamzam-hotel-booking' ), 'value' => $zamhb_stats['cancelled'], 'mod' => 'cancelled' ],
];
?>
<div class="zamhb-account-panel">
    <div class="zamhb-account-welcome">
        <h2>
        <?php
            echo esc_html__( 'Welcome back', 'zamzam-hotel-booking' ) . ' ';
            echo esc_html( $zamhb_user->display_name );
        ?></h2>
        <p class="zamhb-account-welcome-meta">
            <span><?php echo esc_html( trim( $zamhb_user->first_name . ' ' . $zamhb_user->last_name ) ?: $zamhb_user->display_name ); ?></span>
            <span class="zamhb-sep">·</span>
            <span><?php echo esc_html( $zamhb_user->user_email ); ?></span>
        </p>
    </div>

    <div class="zamhb-account-stats">
        <?php foreach ( $zamhb_cards as $zamhb_card ) : ?>
            <div class="zamhb-account-stat zamhb-account-stat--<?php echo esc_attr( $zamhb_card['mod'] ); ?>">
                <span class="zamhb-account-stat-value"><?php echo esc_html( $zamhb_card['value'] ); ?></span>
                <span class="zamhb-account-stat-label"><?php echo esc_html( $zamhb_card['label'] ); ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="zamhb-account-recent">
        <div class="zamhb-account-section-head">
            <h3><?php esc_html_e( 'Recent Bookings', 'zamzam-hotel-booking' ); ?></h3>
            <a href="<?php echo esc_url( $account->get_tab_url( 'bookings' ) ); ?>" class="zamhb-account-viewall">
                <?php esc_html_e( 'View all', 'zamzam-hotel-booking' ); ?>
            </a>
        </div>

        <?php if ( empty( $zamhb_recent_ids ) ) : ?>
            <p class="zamhb-account-empty"><?php esc_html_e( 'You have no bookings yet.', 'zamzam-hotel-booking' ); ?></p>
        <?php else : ?>
            <div class="zamhb-account-table-wrap">
                <table class="zamhb-account-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Booking', 'zamzam-hotel-booking' ); ?></th>
                            <th><?php esc_html_e( 'Hotel', 'zamzam-hotel-booking' ); ?></th>
                            <th><?php esc_html_e( 'Check-in', 'zamzam-hotel-booking' ); ?></th>
                            <th><?php esc_html_e( 'Total', 'zamzam-hotel-booking' ); ?></th>
                            <th><?php esc_html_e( 'Status', 'zamzam-hotel-booking' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $zamhb_recent_ids as $zamhb_id ) :
                            $zamhb_row = $bookings->get_row_view( $zamhb_id );
                            if ( empty( $zamhb_row ) ) continue;
                            ?>
                            <tr>
                                <td data-label="<?php esc_attr_e( 'Booking', 'zamzam-hotel-booking' ); ?>">#<?php echo esc_html( $zamhb_row['id'] ); ?></td>
                                <td data-label="<?php esc_attr_e( 'Hotel', 'zamzam-hotel-booking' ); ?>"><?php echo esc_html( $zamhb_row['accomodation'] ); ?></td>
                                <td data-label="<?php esc_attr_e( 'Check-in', 'zamzam-hotel-booking' ); ?>"><?php echo esc_html( $zamhb_row['check_in_label'] ); ?></td>
                                <td data-label="<?php esc_attr_e( 'Total', 'zamzam-hotel-booking' ); ?>"><?php echo wp_kses_post( $zamhb_row['total_html'] ); ?></td>
                                <td data-label="<?php esc_attr_e( 'Status', 'zamzam-hotel-booking' ); ?>">
                                    <span class="zamhb-badge zamhb-badge--<?php echo esc_attr( $zamhb_row['status'] ); ?>"><?php echo esc_html( $zamhb_row['status_label'] ); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
