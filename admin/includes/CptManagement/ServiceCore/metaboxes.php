<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'add_meta_boxes', 'zamhb_service_register_metaboxes' );
function zamhb_service_register_metaboxes() {
    add_meta_box( 'zamhb_service_options', 'Service Options', 'zamhb_service_options_render', 'zamhb_service', 'normal', 'high' );
}

function zamhb_service_options_render( $post ) {
    wp_nonce_field( 'zamhb_service_save', 'zamhb_service_nonce' );
    $meta = get_post_meta( $post->ID, 'zamhb_service_metaboxes', true );
    $meta = is_array( $meta ) ? $meta : array();

    $price        = $meta['service_price']        ?? '';
    $periodicity  = $meta['service_periodicity']  ?? 'once';
    $charge_type  = $meta['service_charge_type']  ?? 'room';
    $max_qty      = $meta['service_max_quantity']  ?? '';
    $is_checked   = ! empty( $meta['is_checked'] );
    $is_mandatory = ! empty( $meta['is_mandatory'] );
    ?>
    <table class="form-table"><tbody>

    <tr>
        <th style="width:200px;padding:10px 0;vertical-align:top"><label for="svc_price">Price</label></th>
        <td style="padding:8px 0">
            <input type="number" id="svc_price" name="zamhb_svc[service_price]" value="<?php echo esc_attr( $price ); ?>" class="regular-text" min="0" step="0.01">
        </td>
    </tr>

    <tr>
        <th style="padding:10px 0;vertical-align:top"><label for="svc_periodicity">Periodicity</label></th>
        <td style="padding:8px 0">
            <select id="svc_periodicity" name="zamhb_svc[service_periodicity]" class="regular-text">
                <option value="once"    <?php selected( $periodicity, 'once' ); ?>>Once</option>
                <option value="per_day" <?php selected( $periodicity, 'per_day' ); ?>>Per Day</option>
            </select>
        </td>
    </tr>

    <tr>
        <th style="padding:10px 0;vertical-align:top"><label for="svc_charge">Charge Types</label></th>
        <td style="padding:8px 0">
            <select id="svc_charge" name="zamhb_svc[service_charge_type]" class="regular-text" id="zamhb_charge_type">
                <option value="room"  <?php selected( $charge_type, 'room' ); ?>>Per Room</option>
                <option value="guest" <?php selected( $charge_type, 'guest' ); ?>>Per Guest</option>
            </select>
        </td>
    </tr>

    <tr id="zamhb_max_qty_row" style="<?php echo $charge_type !== 'guest' ? 'display:none' : ''; ?>">
        <th style="padding:10px 0;vertical-align:top"><label for="svc_max_qty">Max Quantity</label></th>
        <td style="padding:8px 0">
            <input type="number" id="svc_max_qty" name="zamhb_svc[service_max_quantity]" value="<?php echo esc_attr( $max_qty ); ?>" class="regular-text" min="0">
            <p class="description">Highest quantity a customer may select. Leave empty for no limit.</p>
        </td>
    </tr>

    <tr>
        <th style="padding:10px 0;vertical-align:top"><label>Checked by Default</label></th>
        <td style="padding:8px 0">
            <label><input type="checkbox" name="zamhb_svc[is_checked]" value="1" <?php checked( $is_checked ); ?>> Yes</label>
        </td>
    </tr>

    <tr>
        <th style="padding:10px 0;vertical-align:top"><label>Mandatory</label></th>
        <td style="padding:8px 0">
            <label><input type="checkbox" name="zamhb_svc[is_mandatory]" value="1" <?php checked( $is_mandatory ); ?>> Yes</label>
        </td>
    </tr>

    </tbody></table>
    <script>
    document.getElementById('zamhb_charge_type').addEventListener('change', function(){
        document.getElementById('zamhb_max_qty_row').style.display = this.value === 'guest' ? '' : 'none';
    });
    </script>
    <?php
}

add_action( 'save_post_zamhb_service', 'zamhb_service_save_meta' );
function zamhb_service_save_meta( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( ! isset( $_POST['zamhb_service_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zamhb_service_nonce'] ) ), 'zamhb_service_save' ) ) return;
    if ( ! isset( $_POST['zamhb_svc'] ) ) return;

    $p = map_deep( wp_unslash( (array) $_POST['zamhb_svc'] ), 'sanitize_text_field' );

    $meta = array(
        'service_price'        => sanitize_text_field( $p['service_price']        ?? '' ),
        'service_periodicity'  => in_array( $p['service_periodicity'] ?? '', array( 'once', 'per_day' ), true ) ? $p['service_periodicity'] : 'once',
        'service_charge_type'  => in_array( $p['service_charge_type'] ?? '', array( 'room', 'guest' ), true )   ? $p['service_charge_type']  : 'room',
        'service_max_quantity' => absint( $p['service_max_quantity'] ?? 0 ),
        'is_checked'           => ! empty( $p['is_checked'] ),
        'is_mandatory'         => ! empty( $p['is_mandatory'] ),
    );

    update_post_meta( $post_id, 'zamhb_service_metaboxes', $meta );
}
