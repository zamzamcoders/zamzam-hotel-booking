<?php
/**
 * Logged-in account wrapper: sidebar navigation + active tab content.
 *
 * @var ZAMHB_Native_Account          $account
 * @var ZAMHB_Native_Account_Bookings $bookings
 * @var string                       $active_tab  dashboard|bookings|account
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$current_user = wp_get_current_user();

$zamhb_nav = [
    'dashboard' => [ 'label' => __( 'Dashboard', 'zamzam-hotel-booking' ), 'icon' => 'dashicons-dashboard' ],
    'bookings'  => [ 'label' => __( 'Bookings', 'zamzam-hotel-booking' ),  'icon' => 'dashicons-calendar-alt' ],
    'account'   => [ 'label' => __( 'Account', 'zamzam-hotel-booking' ),   'icon' => 'dashicons-admin-users' ],
];
?>
<div class="zamhb-account alignwide" id="zamhbAccount">
    <div class="zamhb-container">

        <div class="zamhb-account-layout">

            <aside class="zamhb-account-nav">
                <div class="zamhb-account-user">
                    <span class="zamhb-account-avatar"><?php echo get_avatar( $current_user->ID, 64 ); ?></span>
                    <span class="zamhb-account-username"><?php echo esc_html( $current_user->display_name ); ?></span>
                </div>
                <ul class="zamhb-account-menu">
                    <?php foreach ( $zamhb_nav as $zamhb_key => $zamhb_item ) : ?>
                        <li>
                            <a href="<?php echo esc_url( $account->get_tab_url( $zamhb_key ) ); ?>"
                               class="zamhb-account-menu-item<?php echo $active_tab === $zamhb_key ? ' is-active' : ''; ?>">
                                <span class="dashicons <?php echo esc_attr( $zamhb_item['icon'] ); ?>"></span>
                                <span><?php echo esc_html( $zamhb_item['label'] ); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="<?php echo esc_url( $account->get_logout_url() ); ?>" class="zamhb-account-menu-item zamhb-account-logout">
                            <span class="dashicons dashicons-exit"></span>
                            <span><?php esc_html_e( 'Logout', 'zamzam-hotel-booking' ); ?></span>
                        </a>
                    </li>
                </ul>
            </aside>

            <section class="zamhb-account-content">
                <?php
                switch ( $active_tab ) {
                    case 'bookings':
                        $account->render_template( 'bookings.php' );
                        break;
                    case 'account':
                        $account->render_template( 'account-settings.php' );
                        break;
                    case 'dashboard':
                    default:
                        $account->render_template( 'dashboard.php' );
                        break;
                }
                ?>
            </section>

        </div>
    </div>

    <?php // Shared modal shell used by the bookings tab (view + cancel). ?>
    <div class="zamhb-account-modal" id="zamhbAccountModal" hidden>
        <div class="zamhb-account-modal-overlay" data-zamhb-modal-close></div>
        <div class="zamhb-account-modal-dialog" role="dialog" aria-modal="true">
            <button type="button" class="zamhb-account-modal-x" data-zamhb-modal-close aria-label="<?php esc_attr_e( 'Close', 'zamzam-hotel-booking' ); ?>">&times;</button>
            <div class="zamhb-account-modal-body" id="zamhbAccountModalBody"></div>
        </div>
    </div>
</div>
