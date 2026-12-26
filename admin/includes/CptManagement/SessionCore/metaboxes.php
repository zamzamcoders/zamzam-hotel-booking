<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'add_meta_boxes', 'zamhb_session_register_metaboxes' );
function zamhb_session_register_metaboxes() {
    add_meta_box( 'zamhb_session_options', 'Season Options', 'zamhb_session_options_render', 'zamhb_session', 'normal', 'high' );
}

function zamhb_session_options_render( $post ) {
    wp_nonce_field( 'zamhb_session_save', 'zamhb_session_nonce' );
    $meta = get_post_meta( $post->ID, 'zamhb_session_metaboxes', true );
    $meta = is_array( $meta ) ? $meta : array();

    $price      = $meta['session_price']    ?? '';
    $start_date = $meta['start_date']       ?? '';
    $end_date   = $meta['end_date']         ?? '';
    $accom_ids  = isset( $meta['accomodation_ids'] ) && is_array( $meta['accomodation_ids'] )
                    ? array_map( 'intval', $meta['accomodation_ids'] ) : array();

    $accommodations = get_posts( array(
        'post_type'      => 'zamhb_accomodation',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ) );
    ?>
    <table class="form-table"><tbody>

    <tr>
        <th style="width:200px;padding:10px 0;vertical-align:top"><label for="ses_price">Price</label></th>
        <td style="padding:8px 0">
            <input type="number" id="ses_price" name="zamhb_ses[session_price]" value="<?php echo esc_attr( $price ); ?>" class="regular-text" min="0" step="0.01">
        </td>
    </tr>

    <tr>
        <th style="padding:10px 0;vertical-align:top"><label for="ses_start">Start Date</label></th>
        <td style="padding:8px 0">
            <input type="date" id="ses_start" name="zamhb_ses[start_date]" value="<?php echo esc_attr( $start_date ); ?>" class="regular-text">
        </td>
    </tr>

    <tr>
        <th style="padding:10px 0;vertical-align:top"><label for="ses_end">End Date</label></th>
        <td style="padding:8px 0">
            <input type="date" id="ses_end" name="zamhb_ses[end_date]" value="<?php echo esc_attr( $end_date ); ?>" class="regular-text">
        </td>
    </tr>

    <tr>
        <th style="padding:10px 0;vertical-align:top"><label>Accommodations</label></th>
        <td style="padding:8px 0">
            <?php if ( empty( $accommodations ) ) : ?>
                <p class="description">No accommodations found.</p>
            <?php else : ?>
                <select name="zamhb_ses[accomodation_ids][]" multiple style="min-height:120px;width:100%;max-width:400px">
                    <?php foreach ( $accommodations as $accom ) : ?>
                        <option value="<?php echo esc_attr( $accom->ID ); ?>"<?php echo in_array( $accom->ID, $accom_ids, true ) ? ' selected' : ''; ?>>
                            <?php echo esc_html( $accom->post_title ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="description">Hold Ctrl / Cmd to select multiple. Leave empty to apply to all.</p>
            <?php endif; ?>
        </td>
    </tr>

    </tbody></table>
    <?php
}

add_action( 'save_post_zamhb_session', 'zamhb_session_save_meta' );
function zamhb_session_save_meta( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( ! isset( $_POST['zamhb_session_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zamhb_session_nonce'] ) ), 'zamhb_session_save' ) ) return;
    if ( ! isset( $_POST['zamhb_ses'] ) ) return;

    $p = map_deep( wp_unslash( (array) $_POST['zamhb_ses'] ), 'sanitize_text_field' );

    $ids = isset( $p['accomodation_ids'] ) && is_array( $p['accomodation_ids'] )
            ? array_map( 'absint', $p['accomodation_ids'] ) : array();

    $meta = array(
        'session_price'    => sanitize_text_field( $p['session_price'] ?? '' ),
        'start_date'       => sanitize_text_field( $p['start_date']    ?? '' ),
        'end_date'         => sanitize_text_field( $p['end_date']      ?? '' ),
        'accomodation_ids' => $ids,
    );

    update_post_meta( $post_id, 'zamhb_session_metaboxes', $meta );
    ZAMHB_Core::flush_zamhb_sessions_cache();
}

function zamhb_add_custom_columns_session_post( $columns ) {
    $columns['session_price'] = __( 'Price',      'zamzam-hotel-booking' );
    $columns['start_date']    = __( 'Start Date', 'zamzam-hotel-booking' );
    $columns['end_date']      = __( 'End Date',   'zamzam-hotel-booking' );
    return $columns;
}
add_filter( 'manage_zamhb_session_posts_columns', 'zamhb_add_custom_columns_session_post' );

function zamhb_custom_column_content_session_post( $column, $post_id ) {
    $meta = get_post_meta( $post_id, 'zamhb_session_metaboxes', true );
    $meta = is_array( $meta ) ? $meta : array();
    $hotel_core = new ZAMHB_Core();
    $currency   = $hotel_core->get_zamhb_currency_symbol();
    switch ( $column ) {
        case 'session_price': echo esc_html( ! empty( $meta['session_price'] ) ? $currency . $meta['session_price'] : '' ); break;
        case 'start_date':    echo esc_html( $meta['start_date'] ?? '' ); break;
        case 'end_date':      echo esc_html( $meta['end_date']   ?? '' ); break;
    }
}
add_action( 'manage_zamhb_session_posts_custom_column', 'zamhb_custom_column_content_session_post', 10, 2 );

function zamhb_reorder_columns__session_post( $columns ) {
    $date = $columns['date'] ?? '';
    unset( $columns['date'] );
    $columns['session_price'] = esc_html__( 'Price',      'zamzam-hotel-booking' );
    $columns['start_date']    = esc_html__( 'Start Date', 'zamzam-hotel-booking' );
    $columns['end_date']      = esc_html__( 'End Date',   'zamzam-hotel-booking' );
    if ( $date ) $columns['date'] = $date;
    return $columns;
}
add_filter( 'manage_zamhb_session_posts_columns', 'zamhb_reorder_columns__session_post' );

add_action( 'add_meta_boxes', 'zamhb_remove_session_third_party_metaboxes', 99 );
function zamhb_remove_session_third_party_metaboxes() {
    remove_meta_box( 'slider_revolution_metabox', 'zamhb_session', 'side' );
}
