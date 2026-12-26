<?php
/**
 * Bookings tab: the customer's full booking list with View / Cancel.
 *
 * @var ZAMHB_Native_Account          $account
 * @var ZAMHB_Native_Account_Bookings $bookings
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$zamhb_ids = $account->customer->get_user_booking_ids( wp_get_current_user() );
?>
<div class="zamhb-account-panel">
    <div class="zamhb-account-section-head">
        <h2><?php esc_html_e( 'My Bookings', 'zamzam-hotel-booking' ); ?></h2>
    </div>

    <?php // Success notice shown after a booking is cancelled (filled by account.js). ?>
    <div class="zamhb-account-notice zamhb-account-notice--info" data-zamhb-notice hidden></div>

    <?php if ( empty( $zamhb_ids ) ) : ?>
        <p class="zamhb-account-empty"><?php esc_html_e( 'You have no bookings yet.', 'zamzam-hotel-booking' ); ?></p>
    <?php else : ?>
        <div class="zamhb-account-table-wrap">
            <table class="zamhb-account-table zamhb-account-bookings-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Booking ID', 'zamzam-hotel-booking' ); ?></th>
                        <th><?php esc_html_e( 'Accomodation', 'zamzam-hotel-booking' ); ?></th>
                        <th><?php esc_html_e( 'Check-in / Check-out', 'zamzam-hotel-booking' ); ?></th>
                        <th><?php esc_html_e( 'Total', 'zamzam-hotel-booking' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'zamzam-hotel-booking' ); ?></th>
                        <th><?php esc_html_e( 'Actions', 'zamzam-hotel-booking' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $zamhb_ids as $zamhb_id ) :
                        $zamhb_row = $bookings->get_row_view( $zamhb_id );
                        if ( empty( $zamhb_row ) ) continue;
                        ?>
                        <tr data-booking-id="<?php echo esc_attr( $zamhb_row['id'] ); ?>">
                            <td data-label="<?php esc_attr_e( 'Booking ID', 'zamzam-hotel-booking' ); ?>">#<?php echo esc_html( $zamhb_row['id'] ); ?></td>
                            <td data-label="<?php esc_attr_e( 'Accomodation', 'zamzam-hotel-booking' ); ?>"><?php echo esc_html( $zamhb_row['accomodation'] ); ?></td>
                            <td data-label="<?php esc_attr_e( 'Check-in / Check-out', 'zamzam-hotel-booking' ); ?>">
                                <?php echo esc_html( $zamhb_row['check_in_label'] ); ?>
                                <span class="zamhb-account-date-sep">→</span>
                                <?php echo esc_html( $zamhb_row['check_out_label'] ); ?>
                            </td>
                            <td data-label="<?php esc_attr_e( 'Total', 'zamzam-hotel-booking' ); ?>"><?php echo wp_kses_post( $zamhb_row['total_html'] ); ?></td>
                            <td data-label="<?php esc_attr_e( 'Status', 'zamzam-hotel-booking' ); ?>">
                                <span class="zamhb-badge zamhb-badge--<?php echo esc_attr( $zamhb_row['status'] ); ?>" data-zamhb-status>
                                    <?php echo esc_html( $zamhb_row['status_label'] ); ?>
                                </span>
                            </td>
                            <td data-label="<?php esc_attr_e( 'Actions', 'zamzam-hotel-booking' ); ?>" class="zamhb-account-actions">
                                <button type="button" class="zamhb-btn-link" data-zamhb-view="<?php echo esc_attr( $zamhb_row['id'] ); ?>">
                                    <?php esc_html_e( 'View', 'zamzam-hotel-booking' ); ?>
                                </button>
                                <?php if ( $zamhb_row['can_cancel'] ) : ?>
                                    <button type="button" class="zamhb-btn-link zamhb-btn-danger" data-zamhb-cancel="<?php echo esc_attr( $zamhb_row['id'] ); ?>">
                                        <?php esc_html_e( 'Cancel', 'zamzam-hotel-booking' ); ?>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php // Cancellation form markup, cloned into the modal by account.js. ?>
<script type="text/template" id="zamhbCancelTemplate">
    <div class="zamhb-account-cancel">
        <h3><?php esc_html_e( 'Cancel booking', 'zamzam-hotel-booking' ); ?></h3>
        <p><?php esc_html_e( 'Are you sure you want to cancel this booking? This cannot be undone.', 'zamzam-hotel-booking' ); ?></p>

        <label class="zamhb-account-field-label" for="zamhbCancelReason"><?php esc_html_e( 'Reason (optional)', 'zamzam-hotel-booking' ); ?></label>
        <select id="zamhbCancelReason" class="zamhb-account-select" data-zamhb-cancel-reason>
            <option value=""><?php esc_html_e( 'Select a reason…', 'zamzam-hotel-booking' ); ?></option>
            <option value="<?php esc_attr_e( 'Change of plans', 'zamzam-hotel-booking' ); ?>"><?php esc_html_e( 'Change of plans', 'zamzam-hotel-booking' ); ?></option>
            <option value="<?php esc_attr_e( 'Found another hotel', 'zamzam-hotel-booking' ); ?>"><?php esc_html_e( 'Found another hotel', 'zamzam-hotel-booking' ); ?></option>
            <option value="<?php esc_attr_e( 'Price issue', 'zamzam-hotel-booking' ); ?>"><?php esc_html_e( 'Price issue', 'zamzam-hotel-booking' ); ?></option>
            <option value="other"><?php esc_html_e( 'Other', 'zamzam-hotel-booking' ); ?></option>
        </select>

        <textarea class="zamhb-account-textarea" data-zamhb-cancel-custom rows="3"
            placeholder="<?php esc_attr_e( 'Tell us more (optional)', 'zamzam-hotel-booking' ); ?>" hidden></textarea>

        <p class="zamhb-account-modal-msg" data-zamhb-cancel-msg></p>

        <div class="zamhb-account-modal-actions">
            <button type="button" class="zamhb-btn-secondary" data-zamhb-modal-close><?php esc_html_e( 'Keep booking', 'zamzam-hotel-booking' ); ?></button>
            <button type="button" class="zamhb-btn-submit zamhb-btn-danger" data-zamhb-cancel-confirm><?php esc_html_e( 'Confirm cancellation', 'zamzam-hotel-booking' ); ?></button>
        </div>
    </div>
</script>
