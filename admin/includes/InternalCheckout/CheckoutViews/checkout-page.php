<?php
/**
 * Native Checkout page template (multi-accommodation cart).
 *
 * Rendered by ZAMHB_Native_Checkout::render_shortcode(). Expects:
 *   - $items_view        (list of per-item view-models; each has item_key,
 *                         pricing, services, selected_services, labels…)
 *   - $pricing           (cart pricing from ZAMHB_Native_Pricing::calculate_cart())
 *   - $gateways          (enabled gateway instances)
 *
 * On the thank-you screen the caller instead provides:
 *   - $group_booking_ids (all booking ids in the completed checkout)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! isset( $pricing, $gateways ) ) {
    return;
}


// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$zamhb_booking_id_param = isset( $_GET['booking'] ) ? absint( $_GET['booking'] ) : 0;
if ( $zamhb_booking_id_param && get_post_type( $zamhb_booking_id_param ) === 'zamhb_booking' ) {

    $zamhb_core = new ZAMHB_Core();

    $zamhb_thankyou_ids = ( isset( $group_booking_ids ) && is_array( $group_booking_ids ) && ! empty( $group_booking_ids ) )
        ? array_map( 'absint', $group_booking_ids )
        : [ $zamhb_booking_id_param ];

    $zamhb_grand_total = 0.0;
    $zamhb_grand_paid  = 0.0;
    ?>
    <div class="zamhb-native-checkout zamhb-native-checkout--thankyou">
        <div class="zamhb-container">
            <div class="zamhb-card zamhb-card--success">
                <h2><?php esc_html_e( 'Thank you! Your booking is confirmed.', 'zamzam-hotel-booking' ); ?></h2>
                <p><?php esc_html_e( 'A confirmation email has been sent with your booking details.', 'zamzam-hotel-booking' ); ?></p>

                <?php
                // Gateway instructions (Direct Bank Transfer details, …) sit
                // above the booking summary — the same slot WooCommerce uses
                // for 'woocommerce_thankyou_bacs'. Resolved from the gateway
                // stored on the first booking of the group.
                $zamhb_ty_meta    = get_post_meta( (int) reset( $zamhb_thankyou_ids ), 'zamhb_booking_metaboxes', true );
                $zamhb_ty_gw_id   = is_array( $zamhb_ty_meta ) ? ( $zamhb_ty_meta['payment_gateway'] ?? '' ) : '';
                $zamhb_ty_gateway = $zamhb_ty_gw_id && class_exists( 'ZAMHB_Native_Gateway_Manager' )
                    ? ZAMHB_Native_Gateway_Manager::instance()->get_gateway( $zamhb_ty_gw_id )
                    : null;
                if ( $zamhb_ty_gateway ) {
                    echo wp_kses_post( $zamhb_ty_gateway->get_instructions_html( $zamhb_thankyou_ids ) );
                }
                ?>

                <?php foreach ( $zamhb_thankyou_ids as $zamhb_tid ) :
                    $zamhb_booking_meta = get_post_meta( $zamhb_tid, 'zamhb_booking_metaboxes', true );
                    if ( ! is_array( $zamhb_booking_meta ) ) continue;

                    $zamhb_ty_total = (float) ( $zamhb_booking_meta['total_price'] ?? 0 );
                    $zamhb_ty_paid  = isset( $zamhb_booking_meta['total_paid'] ) ? (float) $zamhb_booking_meta['total_paid'] : $zamhb_ty_total;
                    $zamhb_ty_due   = max( 0, round( $zamhb_ty_total - $zamhb_ty_paid, 2 ) );
                    $zamhb_grand_total += $zamhb_ty_total;
                    $zamhb_grand_paid  += $zamhb_ty_paid;
                    ?>
                    <ul class="zamhb-thankyou-meta">
                        <li><strong><?php esc_html_e( 'Booking reference:', 'zamzam-hotel-booking' ); ?></strong> #<?php echo esc_html( $zamhb_tid ); ?></li>
                        <li><strong><?php esc_html_e( 'Accommodation:', 'zamzam-hotel-booking' ); ?></strong> <?php echo esc_html( get_the_title( (int) ( $zamhb_booking_meta['booking_accomodation_id'] ?? 0 ) ) ); ?></li>
                        <li><strong><?php esc_html_e( 'Check-in:', 'zamzam-hotel-booking' ); ?></strong> <?php echo esc_html( $zamhb_booking_meta['booking_start_date'] ?? '' ); ?></li>
                        <li><strong><?php esc_html_e( 'Check-out:', 'zamzam-hotel-booking' ); ?></strong> <?php echo esc_html( $zamhb_booking_meta['booking_end_date'] ?? '' ); ?></li>
                        <?php if ( $zamhb_ty_due > 0 ) : ?>
                            <li><strong><?php esc_html_e( 'Booking total:', 'zamzam-hotel-booking' ); ?></strong> <?php echo wp_kses_post( $zamhb_core->zamhb_price( $zamhb_ty_total ) ); ?></li>
                        <?php endif; ?>
                        <li><strong><?php esc_html_e( 'Amount paid:', 'zamzam-hotel-booking' ); ?></strong> <?php echo wp_kses_post( $zamhb_core->zamhb_price( $zamhb_ty_paid ) ); ?></li>
                        <?php if ( $zamhb_ty_due > 0 ) : ?>
                            <li><strong><?php esc_html_e( 'Due balance:', 'zamzam-hotel-booking' ); ?></strong> <?php echo wp_kses_post( $zamhb_core->zamhb_price( $zamhb_ty_due ) ); ?></li>
                        <?php endif; ?>
                    </ul>
                <?php endforeach; ?>

                <?php if ( count( $zamhb_thankyou_ids ) > 1 ) : ?>
                    <p class="zamhb-thankyou-grand">
                        <strong><?php esc_html_e( 'Grand total paid:', 'zamzam-hotel-booking' ); ?></strong>
                        <?php echo wp_kses_post( $zamhb_core->zamhb_price( $zamhb_grand_paid ) ); ?>
                    </p>
                <?php endif; ?>

                <?php
                if ( class_exists( 'ZAMHB_Native_Account' ) ) :
                    $zamhb_account_url = ZAMHB_Native_Account::instance()->get_account_url();
                    if ( $zamhb_account_url ) :
                        ?>
                        <p class="zamhb-thankyou-actions">
                            <a href="<?php echo esc_url( $zamhb_account_url ); ?>" class="zamhb-btn-submit">
                                <?php esc_html_e( 'View your bookings', 'zamzam-hotel-booking' ); ?>
                            </a>
                        </p>
                        <?php
                    endif;
                endif;
                ?>
            </div>
        </div>
    </div>
    <?php
    return;
}

// $items_view is supplied by the caller (ZAMHB_Native_Checkout::render_shortcode).
$zamhb_items_view = ( isset( $items_view ) && is_array( $items_view ) ) ? $items_view : [];

$zamhb_settings          = get_option( 'zamhb_settings', [] );
$zamhb_core              = new ZAMHB_Core();
$zamhb_currency_symbol   = $zamhb_core->get_zamhb_currency_symbol();
$zamhb_currency_position = $zamhb_core->get_zamhb_currency_position();
$zamhb_terms_pid         = $zamhb_settings['terms-and-conditions-page'] ?? '';
$zamhb_terms_url         = $zamhb_terms_pid ? get_permalink( \Zamhb\Admin\InternalCheckout\ProcessingEngine\Helpers::translated_page_id( $zamhb_terms_pid ) ) : '#';
$zamhb_archive_url       = get_post_type_archive_link( 'zamhb_accomodation' );
// First item view for the add-on hooks that still expect a single reservation.
$zamhb_reservation_view  = ! empty( $zamhb_items_view ) ? $zamhb_items_view[0] : [];
$zamhb_multi             = count( $zamhb_items_view ) > 1;
?>
<div class="zamhb-native-checkout alignwide" id="zamhbNativeCheckoutRoot">
    <div class="zamhb-container zamhb-co-container">
        <?php
        if ( ! empty( $zamhb_settings['cart-blocking-switcher'] ) && class_exists( 'ZAMHB_Booking' ) ) {
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the method.
            echo ZAMHB_Booking::instance()->zamhb_cart_block_notice_html( 'inline' );
        }
        ?>
        <form class="zamhb-native-checkout-form zamhb-co-layout" id="zamhbNativeCheckoutForm" novalidate>

            <!-- LEFT COLUMN: Guest Information & Payment -->
            <div class="zamhb-co-main">
                <div class="zamhb-card zamhb-co-card">
                    <div class="zamhb-co-card-head">
                        <span class="zamhb-co-step">01</span>
                        <div>
                            <h2>
                                <?php
                                echo esc_html( apply_filters( 'zamhb_native_checkout_customer_section_title', __( 'Guest Information', 'zamzam-hotel-booking' ) ) );
                                ?>
                            </h2>
                            <p class="zamhb-co-sub"><?php esc_html_e( 'We will send your booking confirmation to this email address.', 'zamzam-hotel-booking' ); ?></p>
                        </div>
                    </div>
                    <?php
                    if ( has_action( 'zamhb_native_checkout_customer_fields' ) ) :
                        do_action( 'zamhb_native_checkout_customer_fields' );
                    else :
                        ?>
                    <div class="zamhb-grid-2">
                        <div class="zamhb-form-group">
                            <label><?php esc_html_e( 'First Name', 'zamzam-hotel-booking' ); ?> <span class="zamhb-req">*</span></label>
                            <input type="text" name="firstName" placeholder="<?php esc_attr_e( 'Enter first name', 'zamzam-hotel-booking' ); ?>" required>
                        </div>
                        <div class="zamhb-form-group">
                            <label><?php esc_html_e( 'Last Name', 'zamzam-hotel-booking' ); ?> <span class="zamhb-req">*</span></label>
                            <input type="text" name="lastName" placeholder="<?php esc_attr_e( 'Enter last name', 'zamzam-hotel-booking' ); ?>" required>
                        </div>
                    </div>
                    <div class="zamhb-grid-2">
                        <div class="zamhb-form-group">
                            <label><?php esc_html_e( 'Email Address', 'zamzam-hotel-booking' ); ?> <span class="zamhb-req">*</span></label>
                            <input type="email" name="email" placeholder="<?php esc_attr_e( 'you@example.com', 'zamzam-hotel-booking' ); ?>" required>
                        </div>
                        <div class="zamhb-form-group">
                            <label><?php esc_html_e( 'Phone Number', 'zamzam-hotel-booking' ); ?> <span class="zamhb-req">*</span></label>
                            <input type="text" name="phone" placeholder="<?php esc_attr_e( '+1 (555) 000-0000', 'zamzam-hotel-booking' ); ?>" required>
                        </div>
                    </div>
                    <div class="zamhb-grid-2">
                        <div class="zamhb-form-group">
                            <label><?php esc_html_e( 'Country / Region', 'zamzam-hotel-booking' ); ?> <span class="zamhb-req">*</span></label>
                            <select name="country" id="zamhbCountrySelect" required>
                                <option value=""><?php esc_html_e( 'Select a country…', 'zamzam-hotel-booking' ); ?></option>
                            </select>
                        </div>
                        <div class="zamhb-form-group" id="zamhbStateGroup">
                            <label><?php esc_html_e( 'State / Province', 'zamzam-hotel-booking' ); ?> <span class="zamhb-req">*</span></label>
                            <select name="state" id="zamhbStateSelect" required disabled>
                                <option value=""><?php esc_html_e( 'Select a state…', 'zamzam-hotel-booking' ); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="zamhb-grid-2">
                        <div class="zamhb-form-group">
                            <label><?php esc_html_e( 'City', 'zamzam-hotel-booking' ); ?> <span class="zamhb-req">*</span></label>
                            <input type="text" name="city" placeholder="<?php esc_attr_e( 'Enter city', 'zamzam-hotel-booking' ); ?>" required>
                        </div>
                        <div class="zamhb-form-group">
                            <label><?php esc_html_e( 'Postal Code / ZIP', 'zamzam-hotel-booking' ); ?></label>
                            <input type="text" name="postcode" placeholder="<?php esc_attr_e( 'Optional', 'zamzam-hotel-booking' ); ?>">
                        </div>
                    </div>
                    <div class="zamhb-form-group zamhb-co-notes">
                        <label><?php esc_html_e( 'Special Requests', 'zamzam-hotel-booking' ); ?></label>
                        <textarea rows="3" name="notes" placeholder="<?php esc_attr_e( 'Arrival time, dietary needs, extra pillows…', 'zamzam-hotel-booking' ); ?>"></textarea>
                    </div>
                    <?php endif; ?>
                </div>

                <?php do_action( 'zamhb_native_checkout_payment_option', $pricing, $zamhb_reservation_view ); ?>

                <div class="zamhb-card zamhb-co-card">
                    <div class="zamhb-co-card-head">
                        <span class="zamhb-co-step">02</span>
                        <div>
                            <h2><?php esc_html_e( 'Payment Method', 'zamzam-hotel-booking' ); ?></h2>
                            <p class="zamhb-co-sub"><?php esc_html_e( 'Choose how you would like to complete your reservation.', 'zamzam-hotel-booking' ); ?></p>
                        </div>
                    </div>

                    <?php if ( empty( $gateways ) ) : ?>
                        <p class="zamhb-no-gateways"><?php esc_html_e( 'No payment gateways are configured. Please contact the administrator.', 'zamzam-hotel-booking' ); ?></p>
                    <?php
                    else :
                        $zamhb_gateway_ids = array_values( array_map( function ( $gw ) { return $gw->get_id(); }, $gateways ) );
                        if ( count( $zamhb_gateway_ids ) === 1 ) {
                            $zamhb_default_gateway = $zamhb_gateway_ids[0];
                        } elseif ( in_array( 'cod', $zamhb_gateway_ids, true ) ) {
                            $zamhb_default_gateway = 'cod';
                        } else {
                            $zamhb_default_gateway = $zamhb_gateway_ids[0] ?? '';
                        }
                        ?>
                        <div class="zamhb-co-gateways">
                            <?php foreach ( $gateways as $zamhb_gateway ) : ?>
                                <label class="zamhb-choice-option zamhb-payment-option zamhb-co-gw-tile" for="zamhb-pay-<?php echo esc_attr( $zamhb_gateway->get_id() ); ?>">
                                    <input type="radio" id="zamhb-pay-<?php echo esc_attr( $zamhb_gateway->get_id() ); ?>" name="zamhbPaymentMethod" value="<?php echo esc_attr( $zamhb_gateway->get_id() ); ?>" <?php checked( $zamhb_default_gateway, $zamhb_gateway->get_id() ); ?>>
                                    <span class="zamhb-co-gw-body">
                                        <span class="zamhb-choice-title"><?php echo esc_html( $zamhb_gateway->get_title() ); ?></span>
                                        <?php if ( $zamhb_gateway->get_description() ) : ?>
                                            <span class="zamhb-choice-desc"><?php echo esc_html( $zamhb_gateway->get_description() ); ?></span>
                                        <?php endif; ?>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="zamhb-gateway-mount" id="zamhbGatewayMount">
                            <div data-gateway="paypal" id="zamhbPayPalButtons" style="display:none;"></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- RIGHT COLUMN: Sticky Reservation Summary -->
            <aside class="zamhb-co-sidebar">
                <div class="zamhb-co-summary">
                    <div class="zamhb-co-summary-head">
                        <div>
                            <span class="zamhb-co-summary-kicker"><?php esc_html_e( 'Your Stay', 'zamzam-hotel-booking' ); ?></span>
                            <h2><?php echo $zamhb_multi
                                ? esc_html__( 'Booking Summary', 'zamzam-hotel-booking' )
                                : esc_html__( 'Reservation Summary', 'zamzam-hotel-booking' ); ?></h2>
                        </div>
                        <div class="zamhb-co-summary-badge" data-zamhb-price="grandTotalHtml"><?php echo wp_kses_post( $pricing['grandTotalHtml'] ?? '' ); ?></div>
                    </div>

                    <div class="zamhb-co-summary-body">
                        <div class="zamhb-co-items">
                            <?php foreach ( $zamhb_items_view as $zamhb_item ) :
                                $zamhb_item_key   = $zamhb_item['item_key'] ?? '';
                                $zamhb_item_price = isset( $zamhb_item['pricing'] ) && is_array( $zamhb_item['pricing'] ) ? $zamhb_item['pricing'] : [];
                                $zamhb_i_nights   = (int) ( $zamhb_item_price['daysCount'] ?? 0 );
                                ?>
                                <div class="zamhb-cart-item zamhb-co-item" data-item-key="<?php echo esc_attr( $zamhb_item_key ); ?>">
                                    <div class="zamhb-cart-item-head zamhb-co-item-head">
                                        <h3 class="zamhb-cart-item-title"><?php echo esc_html( $zamhb_item['accomodation_title'] ); ?></h3>
                                        <div class="zamhb-cart-item-aside zamhb-co-item-aside">
                                            <span class="zamhb-cart-item-total" data-zamhb-item-total="<?php echo esc_attr( $zamhb_item_key ); ?>"><?php echo wp_kses_post( $zamhb_item_price['totalPriceHtml'] ?? '' ); ?></span>
                                            <button type="button" class="zamhb-remove-item zamhb-co-remove" data-item-key="<?php echo esc_attr( $zamhb_item_key ); ?>" aria-label="<?php esc_attr_e( 'Remove', 'zamzam-hotel-booking' ); ?>" title="<?php esc_attr_e( 'Remove item', 'zamzam-hotel-booking' ); ?>">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="zamhb-co-dates">
                                        <div class="zamhb-co-date-box">
                                            <span class="zamhb-meta-label"><?php esc_html_e( 'Check-in', 'zamzam-hotel-booking' ); ?></span>
                                            <span class="zamhb-meta-value">
                                                <?php echo esc_html( $zamhb_item['start_date_label'] ); ?>
                                                <?php if ( ! empty( $zamhb_item['start_time'] ) ) : ?>
                                                    <small>(<?php echo esc_html( $zamhb_item['start_time'] ); ?>)</small>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        <span class="zamhb-co-date-arrow" aria-hidden="true">&rarr;</span>
                                        <div class="zamhb-co-date-box">
                                            <span class="zamhb-meta-label"><?php esc_html_e( 'Check-out', 'zamzam-hotel-booking' ); ?></span>
                                            <span class="zamhb-meta-value">
                                                <?php echo esc_html( $zamhb_item['end_date_label'] ); ?>
                                                <?php if ( ! empty( $zamhb_item['end_time'] ) ) : ?>
                                                    <small>(<?php echo esc_html( $zamhb_item['end_time'] ); ?>)</small>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="zamhb-co-pills">
                                        <span class="zamhb-co-pill"><?php echo esc_html( sprintf( /* translators: %d: rooms */ _n( '%d Room', '%d Rooms', (int) $zamhb_item['room_quantity'], 'zamzam-hotel-booking' ), (int) $zamhb_item['room_quantity'] ) ); ?></span>
                                        <span class="zamhb-co-pill"><?php echo esc_html( sprintf( /* translators: %d: adults */ _n( '%d Adult', '%d Adults', (int) $zamhb_item['adult_quantity'], 'zamzam-hotel-booking' ), (int) $zamhb_item['adult_quantity'] ) ); ?></span>
                                        <?php if ( ! empty( $zamhb_item['children_quantity'] ) ) : ?>
                                            <span class="zamhb-co-pill"><?php echo esc_html( sprintf( /* translators: %d: children */ _n( '%d Child', '%d Children', (int) $zamhb_item['children_quantity'], 'zamzam-hotel-booking' ), (int) $zamhb_item['children_quantity'] ) ); ?></span>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $zamhb_item['extra_bed_quantity'] ) ) : ?>
                                            <span class="zamhb-co-pill"><?php echo esc_html( sprintf( /* translators: %d: extra beds */ _n( '%d Extra Bed', '%d Extra Beds', (int) $zamhb_item['extra_bed_quantity'], 'zamzam-hotel-booking' ), (int) $zamhb_item['extra_bed_quantity'] ) ); ?></span>
                                        <?php endif; ?>
                                        <span class="zamhb-co-pill zamhb-co-pill--accent"><?php echo esc_html( sprintf( /* translators: %d: nights */ _n( '%d Night', '%d Nights', $zamhb_i_nights, 'zamzam-hotel-booking' ), $zamhb_i_nights ) ); ?></span>
                                    </div>

                                    <?php if ( ! empty( $zamhb_item['services'] ) ) :
                                        $zamhb_initial_summary = [];
                                        foreach ( $zamhb_item['services'] as $zamhb_svc ) {
                                            $zamhb_sid = (int) $zamhb_svc['id'];
                                            if ( isset( $zamhb_item['selected_services'][ $zamhb_sid ] ) ) {
                                                $zamhb_qty = (int) $zamhb_item['selected_services'][ $zamhb_sid ];
                                                $zamhb_initial_summary[] = $zamhb_svc['title'] . ( $zamhb_qty > 1 ? ' × ' . $zamhb_qty : '' );
                                            }
                                        }
                                        $zamhb_initial_summary_text = ! empty( $zamhb_initial_summary )
                                            ? implode( ', ', $zamhb_initial_summary )
                                            : __( 'None selected', 'zamzam-hotel-booking' );
                                        ?>
                                        <div class="zamhb-services-summary-cell">
                                            <strong><?php esc_html_e( 'Add-ons:', 'zamzam-hotel-booking' ); ?></strong>
                                            <span class="zamhb-services-summary-list"><?php echo esc_html( $zamhb_initial_summary_text ); ?></span>
                                            <a href="#" class="zamhb-edit-link zamhb-services-edit-toggle"><?php esc_html_e( 'Edit', 'zamzam-hotel-booking' ); ?></a>
                                        </div>
                                        <div class="zamhb-services-editor" hidden>
                                            <h4><?php esc_html_e( 'Choose Additional Services', 'zamzam-hotel-booking' ); ?></h4>
                                            <?php foreach ( $zamhb_item['services'] as $zamhb_service ) :
                                                $zamhb_svc_id     = (int) $zamhb_service['id'];
                                                $zamhb_mandatory  = ! empty( $zamhb_service['is_mandatory'] );
                                                $zamhb_selected   = $zamhb_mandatory || isset( $zamhb_item['selected_services'][ $zamhb_svc_id ] );
                                                $zamhb_quantity   = isset( $zamhb_item['selected_services'][ $zamhb_svc_id ] ) ? (int) $zamhb_item['selected_services'][ $zamhb_svc_id ] : 1;
                                                $zamhb_price_html = $zamhb_core->zamhb_price( $zamhb_service['price'] );
                                                $zamhb_field_id   = 'zamhb-service-' . esc_attr( $zamhb_item_key ) . '-' . $zamhb_svc_id;
                                                $zamhb_max_qty    = (int) ( $zamhb_service['max_quantity'] ?? 0 );
                                                $zamhb_allows_qty = ! empty( $zamhb_service['allows_qty'] );
                                                ?>
                                                <div class="zamhb-choice-option zamhb-service-option<?php echo $zamhb_mandatory ? ' zamhb-service-option--mandatory' : ''; ?>" data-service-id="<?php echo esc_attr( $zamhb_svc_id ); ?>" data-service-price="<?php echo esc_attr( $zamhb_service['price'] ); ?>" data-service-periodicity="<?php echo esc_attr( $zamhb_service['periodicity'] ); ?>" data-service-charge-type="<?php echo esc_attr( $zamhb_service['charge_type'] ); ?>" data-service-max-qty="<?php echo esc_attr( $zamhb_max_qty ); ?>" data-service-mandatory="<?php echo $zamhb_mandatory ? '1' : '0'; ?>">
                                                    <input type="checkbox" id="<?php echo esc_attr( $zamhb_field_id ); ?>" value="<?php echo esc_attr( $zamhb_svc_id ); ?>" <?php checked( $zamhb_selected ); ?><?php disabled( $zamhb_mandatory ); ?>>
                                                    <label for="<?php echo esc_attr( $zamhb_field_id ); ?>">
                                                        <span class="zamhb-choice-title"><?php echo esc_html( $zamhb_service['title'] ); ?></span>
                                                        <?php if ( $zamhb_mandatory ) : ?>
                                                            <span class="zamhb-service-required-badge"><?php esc_html_e( 'Required', 'zamzam-hotel-booking' ); ?></span>
                                                        <?php endif; ?>
                                                        <span class="zamhb-choice-meta"><?php echo wp_kses_post( $zamhb_price_html ); ?><?php echo $zamhb_service['periodicity'] === 'per_day' ? ' / ' . esc_html__( 'day', 'zamzam-hotel-booking' ) : ''; ?></span>
                                                    </label>
                                                    <?php if ( $zamhb_allows_qty ) : ?>
                                                        <div class="zamhb-service-qty" style="display:<?php echo $zamhb_selected ? 'flex' : 'none'; ?>;">
                                                            <button type="button" class="zamhb-qty-btn" data-dir="-1">&minus;</button>
                                                            <input type="number" min="1"<?php echo $zamhb_max_qty > 0 ? ' max="' . esc_attr( $zamhb_max_qty ) . '"' : ''; ?> value="<?php echo esc_attr( $zamhb_max_qty > 0 ? min( $zamhb_max_qty, max( 1, $zamhb_quantity ) ) : max( 1, $zamhb_quantity ) ); ?>" data-service-qty="<?php echo esc_attr( $zamhb_svc_id ); ?>">
                                                            <button type="button" class="zamhb-qty-btn" data-dir="1">+</button>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php $zamhb_coupon_open = ! empty( $pricing['couponCode'] ); ?>
                        <div class="zamhb-coupon-section zamhb-co-coupon">
                            <p class="zamhb-coupon-prompt"<?php echo $zamhb_coupon_open ? ' hidden' : ''; ?>>
                                <?php esc_html_e( 'Have a promo code?', 'zamzam-hotel-booking' ); ?>
                                <a href="#" id="zamhbCouponToggle" aria-expanded="<?php echo $zamhb_coupon_open ? 'true' : 'false'; ?>" aria-controls="zamhbCouponPanel"><?php esc_html_e( 'Apply coupon', 'zamzam-hotel-booking' ); ?></a>
                            </p>
                            <div class="zamhb-coupon-panel" id="zamhbCouponPanel"<?php echo $zamhb_coupon_open ? '' : ' hidden'; ?>>
                                <div class="zamhb-coupon-row">
                                    <input type="text" id="zamhbCouponCode" placeholder="<?php esc_attr_e( 'Promo code', 'zamzam-hotel-booking' ); ?>" value="<?php echo esc_attr( $pricing['couponCode'] ?? '' ); ?>" <?php disabled( $zamhb_coupon_open ); ?>>
                                    <button type="button" id="zamhbApplyCoupon" class="zamhb-btn-secondary" style="display:<?php echo $zamhb_coupon_open ? 'none' : 'inline-block'; ?>;"><?php esc_html_e( 'Apply', 'zamzam-hotel-booking' ); ?></button>
                                    <button type="button" id="zamhbRemoveCoupon" class="zamhb-btn-link" style="display:<?php echo $zamhb_coupon_open ? 'inline-block' : 'none'; ?>;"><?php esc_html_e( 'Remove', 'zamzam-hotel-booking' ); ?></button>
                                </div>
                                <p class="zamhb-coupon-message" id="zamhbCouponMessage"></p>
                            </div>
                        </div>

                        <table class="zamhb-price-table zamhb-co-prices">
                            <tr>
                                <td class="zamhb-label-col"><?php esc_html_e( 'Subtotal', 'zamzam-hotel-booking' ); ?></td>
                                <td class="zamhb-value-col" data-zamhb-price="subtotalPriceHtml"><?php echo wp_kses_post( $pricing['subtotalPriceHtml'] ?? '' ); ?></td>
                            </tr>
                            <tr data-zamhb-row="coupon" <?php if ( empty( $pricing['couponDiscount'] ) ) echo 'style="display:none;"'; ?>>
                                <td class="zamhb-label-col"><?php esc_html_e( 'Coupon Discount', 'zamzam-hotel-booking' ); ?> <span data-zamhb-coupon-code><?php echo esc_html( $pricing['couponCode'] ?? '' ); ?></span></td>
                                <td class="zamhb-value-col" data-zamhb-price="couponDiscountHtml">- <?php echo wp_kses_post( $pricing['couponDiscountHtml'] ?? '' ); ?></td>
                            </tr>
                            <tr data-zamhb-row="tax" <?php if ( empty( $pricing['taxAmount'] ) ) echo 'style="display:none;"'; ?>>
                                <td class="zamhb-label-col"><?php esc_html_e( 'Tax', 'zamzam-hotel-booking' ); ?> (<span data-zamhb-tax-rate><?php echo esc_html( $pricing['taxRate'] ?? 0 ); ?></span>%)</td>
                                <td class="zamhb-value-col" data-zamhb-price="taxAmountHtml"><?php echo wp_kses_post( $pricing['taxAmountHtml'] ?? '' ); ?></td>
                            </tr>
                            <tr class="zamhb-total-row">
                                <td><?php esc_html_e( 'Total', 'zamzam-hotel-booking' ); ?></td>
                                <td class="zamhb-value-col" data-zamhb-price="grandTotalHtml"><?php echo wp_kses_post( $pricing['grandTotalHtml'] ?? '' ); ?></td>
                            </tr>
                            <?php do_action( 'zamhb_native_checkout_after_price_total', $pricing, $zamhb_reservation_view ); ?>
                        </table>

                        <div class="zamhb-terms-container zamhb-co-terms">
                            <input type="checkbox" id="zamhbTerms" name="terms" required>
                            <label for="zamhbTerms">
                                <?php
                                printf(
                                    /* translators: %s: terms link */
                                    esc_html__( 'I accept the %s.', 'zamzam-hotel-booking' ),
                                    '<a href="' . esc_url( apply_filters( 'zamhb_native_checkout_terms_url', $zamhb_terms_url ) ) . '" target="_blank">' . esc_html__( 'terms and conditions', 'zamzam-hotel-booking' ) . '</a>'
                                );
                                ?>
                            </label>
                        </div>

                        <p class="zamhb-checkout-error" id="zamhbCheckoutError" style="display:none;"></p>

                        <button type="submit" class="zamhb-btn-submit zamhb-co-submit" id="zamhbCheckoutSubmit">
                            <?php esc_html_e( 'Complete Reservation', 'zamzam-hotel-booking' ); ?>
                        </button>

                        <?php if ( $zamhb_archive_url ) : ?>
                            <a href="<?php echo esc_url( $zamhb_archive_url ); ?>" class="zamhb-add-more-btn zamhb-co-add-more">
                                + <?php esc_html_e( 'Add another room', 'zamzam-hotel-booking' ); ?>
                            </a>
                        <?php endif; ?>

                        <p class="zamhb-co-trust"><?php esc_html_e( 'Instant confirmation · Safe & secure reservation', 'zamzam-hotel-booking' ); ?></p>
                    </div>
                </div>
            </aside>

        </form>
    </div>
</div>
