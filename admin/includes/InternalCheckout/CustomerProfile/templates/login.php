<?php
/**
 * Logged-out view for the account page: a built-in login form.
 *
 * @var ZAMHB_Native_Account $account
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$zamhb_redirect = $account->get_account_url();
?>
<div class="zamhb-account zamhb-account--login alignwide">
    <div class="zamhb-container zamhb-account-login-box">
        <div class="zamhb-card">
            <h2><?php esc_html_e( 'Sign in to your account', 'zamzam-hotel-booking' ); ?></h2>

            <?php
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            if ( isset( $_GET['password-set'] ) ) : ?>
                <div class="zamhb-account-notice zamhb-account-notice--success">
                    <?php esc_html_e( 'Your password has been set. Please log in to continue.', 'zamzam-hotel-booking' ); ?>
                </div>
            <?php endif; ?>

            <p class="zamhb-account-login-intro">
                <?php esc_html_e( 'Log in to view and manage your bookings.', 'zamzam-hotel-booking' ); ?>
            </p>

            <?php
            wp_login_form( [
                'echo'           => true,
                'redirect'       => $zamhb_redirect,
                'label_username' => __( 'Email or Username', 'zamzam-hotel-booking' ),
                'label_password' => __( 'Password', 'zamzam-hotel-booking' ),
                'label_remember' => __( 'Remember me', 'zamzam-hotel-booking' ),
                'label_log_in'   => __( 'Log In', 'zamzam-hotel-booking' ),
                'remember'       => true,
            ] );
            ?>

            <p class="zamhb-account-login-links">
                <a href="<?php echo esc_url( wp_lostpassword_url( $zamhb_redirect ) ); ?>"><?php esc_html_e( 'Lost your password?', 'zamzam-hotel-booking' ); ?></a>
                <?php if ( get_option( 'users_can_register' ) ) : ?>
                    <span class="zamhb-sep">·</span>
                    <a href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( 'Create an account', 'zamzam-hotel-booking' ); ?></a>
                <?php endif; ?>
            </p>
        </div>
    </div>
</div>
