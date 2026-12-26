<?php
/**
 * Account tab: edit profile details and change password.
 *
 * @var ZAMHB_Native_Account $account
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$zamhb_user = wp_get_current_user();

// Email change awaiting confirmation (see ZAMHB_Native_Account_Customer::request_email_change()).
$zamhb_pending       = get_user_meta( $zamhb_user->ID, ZAMHB_Native_Account_Customer::META_PENDING_EMAIL, true );
$zamhb_pending_email = ( is_array( $zamhb_pending ) && ! empty( $zamhb_pending['email'] ) && (int) ( $zamhb_pending['expires'] ?? 0 ) >= time() )
    ? (string) $zamhb_pending['email']
    : '';

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only flag set by the confirmation redirect.
$zamhb_email_change = isset( $_GET['email-change'] ) ? sanitize_key( wp_unslash( $_GET['email-change'] ) ) : '';
?>
<div class="zamhb-account-panel">
    <div class="zamhb-account-section-head">
        <h2><?php esc_html_e( 'Account Details', 'zamzam-hotel-booking' ); ?></h2>
    </div>

    <form class="zamhb-account-form" id="zamhbAccountProfileForm">
        <div class="zamhb-account-grid-2">
            <div class="zamhb-account-field">
                <label for="zamhbFirstName"><?php esc_html_e( 'First Name', 'zamzam-hotel-booking' ); ?></label>
                <input type="text" id="zamhbFirstName" name="first_name" value="<?php echo esc_attr( $zamhb_user->first_name ); ?>">
            </div>
            <div class="zamhb-account-field">
                <label for="zamhbLastName"><?php esc_html_e( 'Last Name', 'zamzam-hotel-booking' ); ?></label>
                <input type="text" id="zamhbLastName" name="last_name" value="<?php echo esc_attr( $zamhb_user->last_name ); ?>">
            </div>
        </div>
        <div class="zamhb-account-field">
            <label for="zamhbDisplayName"><?php esc_html_e( 'Display Name', 'zamzam-hotel-booking' ); ?></label>
            <input type="text" id="zamhbDisplayName" name="display_name" value="<?php echo esc_attr( $zamhb_user->display_name ); ?>">
        </div>
        <div class="zamhb-account-field">
            <label for="zamhbEmail"><?php esc_html_e( 'Email Address', 'zamzam-hotel-booking' ); ?></label>
            <input type="email" id="zamhbEmail" name="email" value="<?php echo esc_attr( $zamhb_user->user_email ); ?>" required>
        </div>

        <?php if ( 'changed' === $zamhb_email_change ) : ?>
            <div class="zamhb-account-notice zamhb-account-notice--success">
                <?php esc_html_e( 'Your email address has been updated.', 'zamzam-hotel-booking' ); ?>
            </div>
        <?php elseif ( 'taken' === $zamhb_email_change ) : ?>
            <div class="zamhb-account-notice">
                <?php esc_html_e( 'That email address is already in use, so your email was not changed.', 'zamzam-hotel-booking' ); ?>
            </div>
        <?php elseif ( 'invalid' === $zamhb_email_change ) : ?>
            <div class="zamhb-account-notice">
                <?php esc_html_e( 'This confirmation link is invalid or has expired. Please request the change again.', 'zamzam-hotel-booking' ); ?>
            </div>
        <?php elseif ( '' !== $zamhb_pending_email ) : ?>
            <div class="zamhb-account-notice zamhb-account-notice--info">
                <?php
                printf(
                    /* translators: %s: email address awaiting confirmation */
                    esc_html__( 'Waiting for confirmation of %s. Open the link we emailed to that address to finish the change.', 'zamzam-hotel-booking' ),
                    '<strong>' . esc_html( $zamhb_pending_email ) . '</strong>'
                );
                ?>
            </div>
        <?php endif; ?>

        <p class="zamhb-account-form-msg" data-zamhb-profile-msg></p>

        <div class="zamhb-account-form-actions">
            <button type="submit" class="zamhb-btn-submit"><?php esc_html_e( 'Save Changes', 'zamzam-hotel-booking' ); ?></button>
        </div>
    </form>

    <div class="zamhb-account-section-head zamhb-account-section-head--spaced">
        <h2><?php esc_html_e( 'Change Password', 'zamzam-hotel-booking' ); ?></h2>
    </div>

    <form class="zamhb-account-form" id="zamhbAccountPasswordForm">
        <div class="zamhb-account-field">
            <label for="zamhbCurrentPassword"><?php esc_html_e( 'Current Password', 'zamzam-hotel-booking' ); ?></label>
            <input type="password" id="zamhbCurrentPassword" name="current_password" autocomplete="current-password">
        </div>
        <div class="zamhb-account-grid-2">
            <div class="zamhb-account-field">
                <label for="zamhbNewPassword"><?php esc_html_e( 'New Password', 'zamzam-hotel-booking' ); ?></label>
                <input type="password" id="zamhbNewPassword" name="new_password" autocomplete="new-password">
            </div>
            <div class="zamhb-account-field">
                <label for="zamhbConfirmPassword"><?php esc_html_e( 'Confirm New Password', 'zamzam-hotel-booking' ); ?></label>
                <input type="password" id="zamhbConfirmPassword" name="confirm_password" autocomplete="new-password">
            </div>
        </div>

        <p class="zamhb-account-form-msg" data-zamhb-password-msg></p>

        <div class="zamhb-account-form-actions">
            <button type="submit" class="zamhb-btn-submit"><?php esc_html_e( 'Update Password', 'zamzam-hotel-booking' ); ?></button>
        </div>
    </form>
</div>
