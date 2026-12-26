<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'add_meta_boxes', 'zamhb_accom_register_metaboxes' );
function zamhb_accom_register_metaboxes() {
    add_meta_box( 'zamhb_accom_capacity',   'Capacity',        'zamhb_accom_capacity_render',   'zamhb_accomodation', 'normal', 'high' );
    add_meta_box( 'zamhb_accom_pricing',    'Pricing',         'zamhb_accom_pricing_render',    'zamhb_accomodation', 'normal', 'high' );
    add_meta_box( 'zamhb_accom_basic_info', 'Basic Info',      'zamhb_accom_basic_info_render', 'zamhb_accomodation', 'normal', 'default' );
    add_meta_box( 'zamhb_accom_services',   'Services',        'zamhb_accom_services_render',   'zamhb_accomodation', 'normal', 'default' );
    add_meta_box( 'zamhb_accom_sessions',   'Seasonal Pricing', 'zamhb_accom_sessions_render',   'zamhb_accomodation', 'normal', 'default' );
    add_meta_box( 'zamhb_accom_gallery',    'Gallery & Video', 'zamhb_accom_gallery_render',    'zamhb_accomodation', 'normal', 'low' );
}
function zamhb_accom_get_meta( $p ) { $m = get_post_meta( $p, 'zamhb_accomodation_metaboxes', true ); return is_array( $m ) ? $m : array(); }
function zamhb_accom_get_side_meta( $p ) { $m = get_post_meta( $p, 'zamhb_accomodation_metaboxes_side', true ); return is_array( $m ) ? $m : array(); }
function zamhb_accom_field( $l, $h, $d = '' ) { echo '<tr><th class="zamhb-accom-field-th">' . esc_html( $l ) . '</th><td class="zamhb-accom-field-td">' . wp_kses_post( $h ); if ( $d ) echo '<p class="description">' . wp_kses_post( $d ) . '</p>'; echo '</td></tr>'; }
function zamhb_accom_input( $n, $v, $t = 'number', $a = '' ) { return '<input type="' . esc_attr( $t ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '" class="regular-text" ' . $a . '>'; }
function zamhb_accom_nonce( $a ) { wp_nonce_field( $a, $a . '_nonce' ); }

function zamhb_accom_capacity_render( $post ) {
    zamhb_accom_nonce( 'zamhb_accom_capacity' );
    $m = zamhb_accom_get_meta( $post->ID );
    $fields = array(
        array( 'key' => 'total_rooms',       'label' => 'Total Rooms',     'icon' => '&#127968;', 'default' => 1,  'min' => 1, 'desc' => 'Bookable units.' ),
        array( 'key' => 'total_extra_beds',  'label' => 'Extra Beds',      'icon' => '&#128716;', 'default' => 1,  'min' => 0, 'desc' => 'Per room.' ),
        array( 'key' => 'adult_capacity',    'label' => 'Adults / Room',   'icon' => '&#128100;', 'default' => '', 'min' => 0, 'desc' => 'Empty = use Total.' ),
        array( 'key' => 'children_capacity', 'label' => 'Children / Room', 'icon' => '&#128102;', 'default' => '', 'min' => 0, 'desc' => 'Empty = use Total.' ),
        array( 'key' => 'total_capacity',    'label' => 'Total / Room',    'icon' => '&#128101;', 'default' => '', 'min' => 0, 'desc' => 'Auto if empty.' ),
    );
    ?>
    <div class="zamhb-cap-grid">
        <?php foreach ( $fields as $fld ) :
            $val = $m[ $fld['key'] ] ?? $fld['default']; ?>
        <div class="zamhb-cap-card">
            <div class="zamhb-cap-card__top">
                <span class="zamhb-cap-card__icon"><?php echo wp_kses_post( $fld['icon'] ); ?></span>
                <span class="zamhb-cap-card__label"><?php echo esc_html( $fld['label'] ); ?></span>
            </div>
            <input type="number" name="zamhb_cap[<?php echo esc_attr( $fld['key'] ); ?>]"
                value="<?php echo esc_attr( $val ); ?>"
                min="<?php echo esc_attr( $fld['min'] ); ?>"
                placeholder="<?php echo $fld['default'] === '' ? '&mdash;' : esc_attr( $fld['default'] ); ?>">
            <span class="zamhb-cap-card__desc"><?php echo esc_html( $fld['desc'] ); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <?php
}

function zamhb_accom_pricing_render( $post ) {
    zamhb_accom_nonce( 'zamhb_accom_pricing' );
    $m   = zamhb_accom_get_meta( $post->ID );
    $ptv = $m['pricing_type'] ?? 'room_wise';
    $pmv = $m['pricing_mode'] ?? 'per_night';
    $days = array( 'monday','tuesday','wednesday','thursday','friday','saturday','sunday' );
    $dw   = $m['day_wise_price'][0] ?? array();
    $rp   = $m['regular_price']   ?? '';
    $sp   = $m['sale_price']      ?? '';
    $ebp  = $m['extra_bed_price'] ?? '';
    $bs   = ! empty( $m['is_best_seller'] );
    ?>
    <div class="zamhb-pricing-wrap">
        <div>
            <p class="zamhb-section-label">Pricing Configuration</p>
            <div class="zamhb-pricing-row">
                <div>
                    <div class="zamhb-pricing-subhead">Pricing Type</div>
                    <div class="zamhb-pricing-type-cards">
                        <?php foreach ( array( 'room_wise' => array('Room Wise','Charged per room unit'), 'person_wise' => array('Person Wise','Charged per guest') ) as $v => $t ) : ?>
                        <label class="zamhb-pt-card">
                            <input type="radio" name="zamhb_pricing[pricing_type]" value="<?php echo esc_attr($v); ?>"<?php checked($ptv,$v); ?>>
                            <span class="zamhb-pt-card__label"><?php echo esc_html($t[0]); ?></span>
                            <div class="zamhb-pt-card__sub"><?php echo esc_html($t[1]); ?></div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div>
                    <div class="zamhb-pricing-subhead">Charge Mode</div>
                    <div class="zamhb-pricing-type-cards">
                        <?php foreach ( array( 'per_night' => array('Per Night','Rate x nights booked'), 'per_stay' => array('Per Stay','Fixed once per booking') ) as $v => $t ) : ?>
                        <label class="zamhb-pt-card">
                            <input type="radio" name="zamhb_pricing[pricing_mode]" value="<?php echo esc_attr($v); ?>"<?php checked($pmv,$v); ?>>
                            <span class="zamhb-pt-card__label"><?php echo esc_html($t[0]); ?></span>
                            <div class="zamhb-pt-card__sub"><?php echo esc_html($t[1]); ?></div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <p class="zamhb-section-label">Base Prices</p>
            <div class="zamhb-price-cards">
                <div class="zamhb-price-card">
                    <span class="zamhb-price-card__label">Regular Price</span>
                    <input type="number" class="zp-price-input" name="zamhb_pricing[regular_price]" value="<?php echo esc_attr($rp); ?>" min="0" step="0.01" placeholder="0.00">
                    <span class="zamhb-price-card__sub"><a href="<?php echo esc_url( admin_url('edit.php?post_type=zamhb_session') ); ?>" target="_blank">+ Seasonal Override</a></span>
                </div>
                <div class="zamhb-price-card">
                    <span class="zamhb-price-card__label">Sale Price</span>
                    <input type="number" class="zp-price-input" name="zamhb_pricing[sale_price]" value="<?php echo esc_attr($sp); ?>" min="0" step="0.01" placeholder="&mdash;">
                    <span class="zamhb-price-card__sub">Empty = no sale badge</span>
                </div>
                <div class="zamhb-price-card">
                    <span class="zamhb-price-card__label">Extra Bed</span>
                    <input type="number" class="zp-price-input" name="zamhb_pricing[extra_bed_price]" value="<?php echo esc_attr($ebp); ?>" min="0" step="0.01" placeholder="&mdash;">
                    <span class="zamhb-price-card__sub">Per bed</span>
                </div>
            </div>
        </div>
        <div>
            <p class="zamhb-section-label">Day-wise Override</p>
            <div class="zamhb-day-grid">
                <?php foreach ( $days as $day ) : ?>
                <div class="zamhb-day-cell">
                    <span class="zamhb-day-cell__name"><?php echo esc_html( substr($day,0,3) ); ?></span>
                    <input type="number" name="zamhb_pricing[day_wise_price][<?php echo esc_attr($day); ?>]" value="<?php echo esc_attr( $dw[$day] ?? '' ); ?>" min="0" step="0.01" placeholder="&mdash;">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <label class="zamhb-bestseller-toggle">
            <input type="checkbox" name="zamhb_pricing[is_best_seller]" value="1"<?php checked($bs); ?>>
            <span>
                <span class="zamhb-bestseller-toggle__label">&#9733; Mark as Best Seller</span>
                <div class="zamhb-bestseller-toggle__sub">Displays a Best Seller badge on the room card</div>
            </span>
        </label>
    </div>
    <?php
}

function zamhb_accom_basic_info_render( $post ) {
    zamhb_accom_nonce( 'zamhb_accom_basic_info' ); $m = zamhb_accom_get_meta( $post->ID );
    $gs = $m['accomodation_info_group'] ?? array(
        array( 'info_icon' => 'fas fa-users',             'info_title' => '2 Guests' ),
        array( 'info_icon' => 'fas fa-expand-arrows-alt', 'info_title' => '35 Feets Size' ),
        array( 'info_icon' => 'fas fa-door-open',         'info_title' => 'Connecting Rooms' ),
        array( 'info_icon' => 'fas fa-bed',               'info_title' => '1 King Bed' ),
    );
    echo '<p class="description zamhb-info-desc">Icon + label pairs shown on the accommodation page.</p><div id="zamhb-info-groups">';
    foreach ( $gs as $i => $g ) {
        echo '<div class="zamhb-info-group">';
        echo '<input type="text" name="zamhb_basic_info[' . esc_attr( $i ) . '][info_icon]" value="' . esc_attr( $g['info_icon'] ?? '' ) . '" placeholder="e.g. fas fa-users" class="zamhb-icon-input">';
        echo '<input type="text" name="zamhb_basic_info[' . esc_attr( $i ) . '][info_title]" value="' . esc_attr( $g['info_title'] ?? '' ) . '" placeholder="e.g. 2 Guests" class="zamhb-title-input">';
        echo '<button type="button" class="button zamhb-remove-info-row">Remove</button></div>';
    }
    $cnt = count( $gs );
    echo '</div><button type="button" class="button zamhb-add-info-btn" id="zamhb-add-info-row">+ Add Row</button>';
    echo "<script>(function(){var idx=" . (int) $cnt . ";document.getElementById('zamhb-add-info-row').addEventListener('click',function(){var d=document.createElement('div');d.className='zamhb-info-group';d.style='display:flex;gap:10px;margin-bottom:8px;align-items:center';d.innerHTML='<input type=\"text\" name=\"zamhb_basic_info['+idx+'][info_icon]\" placeholder=\"fas fa-bed\" style=\"width:200px\"> <input type=\"text\" name=\"zamhb_basic_info['+idx+'][info_title]\" placeholder=\"Label\" style=\"width:220px\"> <button type=\"button\" class=\"button zamhb-remove-info-row\">Remove</button>';document.getElementById('zamhb-info-groups').appendChild(d);idx++;});document.getElementById('zamhb-info-groups').addEventListener('click',function(e){if(e.target.classList.contains('zamhb-remove-info-row'))e.target.closest('.zamhb-info-group').remove();});})()</script>";
}

function zamhb_accom_services_render( $post ) {
    zamhb_accom_nonce( 'zamhb_accom_services' );
    $m    = zamhb_accom_get_meta( $post->ID );
    $sel  = isset( $m['accomodation_services'] ) && is_array( $m['accomodation_services'] ) ? array_map( 'intval', $m['accomodation_services'] ) : array();
    $svcs = get_posts( array(
        'post_type'      => 'zamhb_service',
        'post_status'    => array( 'publish', 'draft' ),
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ) );
    $on_count = 0;
    foreach ( $svcs as $s ) if ( in_array( $s->ID, $sel, true ) ) $on_count++;
    ?>
    <div class="zamhb-svcs">
        <div class="zamhb-svcs-summary">
            <span class="zamhb-svcs-count">&#9881; <?php echo (int) $on_count; ?> / <?php echo (int) count( $svcs ); ?> attached</span>
            <span class="zamhb-svcs-note">Tick a service to attach it to this room. Fields are editable inline and saved with the room.</span>
        </div>
        <?php if ( ! empty( $svcs ) ) : ?>
        <div class="zamhb-svcs-head">
            <span class="zamhb-svcs-head-label">On</span><span>Service</span><span>Price</span><span>Period</span><span>Charge</span><span>Max Qty</span><span class="zamhb-svcs-head-label">Auto</span><span class="zamhb-svcs-head-label">Fixed</span>
        </div>
        <?php foreach ( $svcs as $svc ) :
            $sid = $svc->ID;
            $sm  = get_post_meta( $sid, 'zamhb_service_metaboxes', true );
            $sm  = is_array( $sm ) ? $sm : array();
            $prc = $sm['service_price']        ?? '';
            $per = $sm['service_periodicity']  ?? 'once';
            $chr = $sm['service_charge_type']  ?? 'room';
            $mq  = $sm['service_max_quantity'] ?? '';
            $isc = ! empty( $sm['is_checked'] );
            $ism = ! empty( $sm['is_mandatory'] );
            $att = in_array( $sid, $sel, true );
            $nm  = 'zamhb_services_data[' . esc_attr( $sid ) . ']';
        ?>
        <div class="zamhb-svc-card">
            <input type="checkbox" class="zamhb-svc-attach" name="zamhb_services_attach[]" value="<?php echo esc_attr( $sid ); ?>"<?php checked( $att ); ?>>
            <div class="zamhb-svc-name">
                <b><?php echo esc_html( $svc->post_title ); ?></b>
                <span><?php echo 'draft' === $svc->post_status ? 'draft' : 'ID #' . (int) $sid; ?></span>
            </div>
            <input type="number" name="<?php echo esc_attr( $nm ); ?>[service_price]" value="<?php echo esc_attr( $prc ); ?>" min="0" step="0.01" placeholder="0.00">
            <select name="<?php echo esc_attr( $nm ); ?>[service_periodicity]">
                <option value="once"<?php selected( $per, 'once' ); ?>>Once</option>
                <option value="per_day"<?php selected( $per, 'per_day' ); ?>>Per Day</option>
            </select>
            <select name="<?php echo esc_attr( $nm ); ?>[service_charge_type]" class="zamhb-svc-charge-type">
                <option value="room"<?php selected( $chr, 'room' ); ?>>Per Room</option>
                <option value="guest"<?php selected( $chr, 'guest' ); ?>>Per Guest</option>
            </select>
            <input type="number" name="<?php echo esc_attr( $nm ); ?>[service_max_quantity]" value="<?php echo esc_attr( $mq ); ?>" min="0" placeholder="&mdash;"<?php echo $chr !== 'guest' ? ' disabled' : ''; ?>>
            <label class="zamhb-mini-toggle" title="Selected by default at checkout"><input type="checkbox" name="<?php echo esc_attr( $nm ); ?>[is_checked]" value="1"<?php checked( $isc ); ?>> Auto</label>
            <label class="zamhb-mini-toggle" title="Guest cannot remove it"><input type="checkbox" name="<?php echo esc_attr( $nm ); ?>[is_mandatory]" value="1"<?php checked( $ism ); ?>> Fixed</label>
        </div>
        <?php endforeach; ?>
        <?php else : ?>
        <div class="zamhb-svcs-empty">No services exist yet &mdash; create the first one below.</div>
        <?php endif; ?>
        <div class="zamhb-add-svc">
            <h4>&#43; Add New Service</h4>
            <div class="zamhb-add-grid">
                <div class="zamhb-add-field">
                    <label>Name</label>
                    <input type="text" name="zamhb_new_service[title]" placeholder="e.g. Airport Pickup">
                </div>
                <div class="zamhb-add-field">
                    <label>Price</label>
                    <input type="number" name="zamhb_new_service[service_price]" min="0" step="0.01" placeholder="0.00">
                </div>
                <div class="zamhb-add-field">
                    <label>Periodicity</label>
                    <select name="zamhb_new_service[service_periodicity]">
                        <option value="once">Once</option>
                        <option value="per_day">Per Day</option>
                    </select>
                </div>
                <div class="zamhb-add-field">
                    <label>Charge Type</label>
                    <select name="zamhb_new_service[service_charge_type]" id="zamhb-new-svc-charge">
                        <option value="room">Per Room</option>
                        <option value="guest">Per Guest</option>
                    </select>
                </div>
                <div class="zamhb-add-field" id="zamhb-new-svc-maxqty-row">
                    <label>Max Quantity</label>
                    <input type="number" name="zamhb_new_service[service_max_quantity]" min="0" placeholder="No limit">
                </div>
            </div>
            <div class="zamhb-svc-toggle-row">
                <label class="zamhb-mini-toggle zamhb-mini-toggle--start"><input type="checkbox" name="zamhb_new_service[is_checked]" value="1"> Selected by default at checkout</label>
                <label class="zamhb-mini-toggle zamhb-mini-toggle--start"><input type="checkbox" name="zamhb_new_service[is_mandatory]" value="1"> Mandatory &mdash; guest cannot remove</label>
            </div>
            <p class="description zamhb-add-note">Enter a name to create the service and attach it to this room automatically.</p>
        </div>
    </div>
    <?php
    $zamhb_svc_js  = '(function(){';
    $zamhb_svc_js .= 'document.querySelectorAll(".zamhb-svc-charge-type").forEach(function(sel){';
    $zamhb_svc_js .= 'sel.addEventListener("change",function(){';
    $zamhb_svc_js .= 'var card=this.closest(".zamhb-svc-card");';
    $zamhb_svc_js .= 'var qty=card?card.querySelector("input[name*=\'service_max_quantity\']"):null;';
    $zamhb_svc_js .= 'if(qty)qty.disabled=this.value!=="guest";';
    $zamhb_svc_js .= '});});';
    $zamhb_svc_js .= 'var nc=document.getElementById("zamhb-new-svc-charge");';
    $zamhb_svc_js .= 'if(nc)nc.addEventListener("change",function(){';
    $zamhb_svc_js .= 'var row=document.getElementById("zamhb-new-svc-maxqty-row");';
    $zamhb_svc_js .= 'if(row)row.style.opacity=this.value==="guest"?"1":".45";';
    $zamhb_svc_js .= '});})();';
    wp_add_inline_script( 'zamhb-admin-script', $zamhb_svc_js );
    ?>
    <?php
}

function zamhb_accom_sessions_render( $post ) {
    zamhb_accom_nonce( 'zamhb_accom_sessions' );
    $sessions = get_posts( array(
        'post_type'      => 'zamhb_session',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ) );
    $today  = gmdate( 'Y-m-d' );
    $on_cnt = 0;
    ?>
    <div class="zamhb-ses-list" id="zamhb-sessions-wrap">
        <?php foreach ( $sessions as $ses ) :
            $sm = get_post_meta( $ses->ID, 'zamhb_session_metaboxes', true );
            $sm = is_array( $sm ) ? $sm : array();
            $ids = isset( $sm['accomodation_ids'] ) && is_array( $sm['accomodation_ids'] ) ? array_map( 'intval', $sm['accomodation_ids'] ) : array();
            $on  = in_array( $post->ID, $ids, true );
            if ( $on ) $on_cnt++;
            $sd  = $sm['start_date'] ?? '';
            $ed  = $sm['end_date']   ?? '';
            if ( $sd && $ed && $ed < $today ) { $pill = array( 'past', 'Expired' ); }
            elseif ( $sd && $sd > $today ) { $pill = array( 'soon', 'Upcoming' ); }
            else { $pill = array( 'live', 'Active' ); }
            $nm = 'zamhb_sessions_data[' . esc_attr( $ses->ID ) . ']';
        ?>
        <div class="zamhb-ses-card">
            <input type="checkbox" class="zamhb-ses-attach" name="zamhb_sessions_attach[]" value="<?php echo esc_attr( $ses->ID ); ?>"<?php checked( $on ); ?>>
            <div class="zamhb-ses-name">
                <b><?php echo esc_html( $ses->post_title ); ?></b>
                <span class="zamhb-ses-pill zamhb-ses-pill--<?php echo esc_attr( $pill[0] ); ?>"><?php echo esc_html( $pill[1] ); ?></span>
            </div>
            <div class="zamhb-ses-field">
                <span>Price</span>
                <input type="number" name="<?php echo esc_attr( $nm ); ?>[session_price]" value="<?php echo esc_attr( $sm['session_price'] ?? '' ); ?>" min="0" step="0.01" placeholder="0.00">
            </div>
            <div class="zamhb-ses-field">
                <span>Start</span>
                <input type="date" name="<?php echo esc_attr( $nm ); ?>[start_date]" value="<?php echo esc_attr( $sd ); ?>">
            </div>
            <div class="zamhb-ses-field">
                <span>End</span>
                <input type="date" name="<?php echo esc_attr( $nm ); ?>[end_date]" value="<?php echo esc_attr( $ed ); ?>">
            </div>
        </div>
        <?php endforeach; ?>
        <?php if ( empty( $sessions ) ) : ?>
        <div class="zamhb-ses-empty">No seasons yet &mdash; create the first one below. A seasonal price overrides the regular price inside its date range.</div>
        <?php else : ?>
        <p class="zamhb-ses-note"><span class="zamhb-ses-count">&#128193; <?php echo (int) $on_cnt; ?> / <?php echo (int) count( $sessions ); ?> attached</span>Tick a season to apply its price to this room during the date range.</p>
        <?php endif; ?>
        <div class="zamhb-add-ses">
            <h4>&#43; Add New Season</h4>
            <div class="zamhb-add-ses-grid">
                <div><label>Name</label><input type="text" name="zamhb_new_session[title]" placeholder="e.g. Ramadan"></div>
                <div><label>Season Price</label><input type="number" name="zamhb_new_session[session_price]" min="0" step="0.01" placeholder="0.00"></div>
                <div><label>Start Date</label><input type="date" name="zamhb_new_session[start_date]"></div>
                <div><label>End Date</label><input type="date" name="zamhb_new_session[end_date]"></div>
            </div>
            <p class="description zamhb-add-note">Enter a name to create the season and attach it to this room automatically.</p>
        </div>
    </div>
    <?php
}
function zamhb_accom_gallery_render( $post ) {
    zamhb_accom_nonce( 'zamhb_accom_gallery' );
    $m  = zamhb_accom_get_side_meta( $post->ID );
    $ht = $m['accomodation_hero_type']    ?? 'gallery';
    $gal = $m['accomodation_gallery']     ?? '';
    $sl  = $m['slides_per_view']          ?? '';
    $vs  = $m['accomodation_video_source'] ?? 'self_hosted';
    $vu  = $m['accomodation_video']        ?? '';
    $vh  = $m['accomodation_video_height'] ?? '';

    // Build preview thumbnails from saved IDs.
    $preview_ids  = array_values( array_filter( array_map( 'trim', explode( ',', $gal ) ) ) );
    $preview_html = '';
    foreach ( $preview_ids as $aid ) {
        $thumb = wp_get_attachment_image_url( (int) $aid, 'thumbnail' );
        if ( $thumb ) {
            $preview_html .= '<div class="zamhb-gv-thumb" data-id="' . esc_attr( $aid ) . '">'
                . '<img src="' . esc_url( $thumb ) . '" alt="">'
                . '<button type="button" class="zamhb-gv-remove" title="Remove">&times;</button>'
                . '</div>';
        }
    }

    wp_enqueue_media();
    ?>
    <style>
    #zamhb_accom_gallery .inside{padding:0}
    .zamhb-gv-wrap{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
    .zamhb-gv-tabs{display:flex;border-bottom:1px solid #ddd;background:#f9f9f9}
    .zamhb-gv-tab{flex:1;padding:10px 0;text-align:center;font-size:13px;font-weight:600;cursor:pointer;color:#555;border:none;background:none;border-bottom:3px solid transparent;transition:all .15s}
    .zamhb-gv-tab:hover{color:#2271b1}
    .zamhb-gv-tab.active{color:#2271b1;border-bottom-color:#2271b1;background:#fff}
    .zamhb-gv-panel{padding:16px;display:none}
    .zamhb-gv-panel.active{display:block}
    .zamhb-gv-label{display:block;font-size:12px;font-weight:600;color:#1d2327;margin-bottom:6px}
    .zamhb-gv-thumbs{display:flex;flex-wrap:wrap;gap:8px;min-height:48px;padding:8px;background:#f6f7f7;border:1px dashed #c3c4c7;border-radius:4px;margin-bottom:10px}
    .zamhb-gv-thumb{position:relative;width:72px;height:72px;border-radius:4px;overflow:hidden;border:1px solid #ddd}
    .zamhb-gv-thumb img{width:100%;height:100%;object-fit:cover;display:block}
    .zamhb-gv-remove{position:absolute;top:2px;right:2px;width:18px;height:18px;border-radius:50%;background:rgba(0,0,0,.65);color:#fff;border:none;cursor:pointer;font-size:13px;line-height:1;display:flex;align-items:center;justify-content:center;padding:0}
    .zamhb-gv-remove:hover{background:#d63638}
    .zamhb-gv-add-btn{display:inline-flex;align-items:center;gap:5px;padding:6px 12px;background:#2271b1;color:#fff;border:none;border-radius:3px;font-size:12px;cursor:pointer}
    .zamhb-gv-add-btn:hover{background:#135e96}
    .zamhb-gv-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px}
    .zamhb-gv-field{width:100%;padding:6px 8px;border:1px solid #c3c4c7;border-radius:3px;font-size:13px}
    .zamhb-gv-field:focus{border-color:#2271b1;outline:2px solid transparent;box-shadow:0 0 0 1px #2271b1}
    .zamhb-gv-hint{font-size:11px;color:#646970;margin-top:4px}
    </style>

    <div class="zamhb-gv-wrap">
        <input type="hidden" name="zamhb_gallery[accomodation_hero_type]" id="zamhb_hero_type_val" value="<?php echo esc_attr( $ht ); ?>">

        <div class="zamhb-gv-tabs">
            <button type="button" class="zamhb-gv-tab <?php echo $ht !== 'video' ? 'active' : ''; ?>" data-tab="gallery">
                &#128247; Gallery
            </button>
            <button type="button" class="zamhb-gv-tab <?php echo $ht === 'video' ? 'active' : ''; ?>" data-tab="video">
                &#127909; Video
            </button>
        </div>

        <!-- Gallery panel -->
        <div class="zamhb-gv-panel <?php echo $ht !== 'video' ? 'active' : ''; ?>" data-panel="gallery">
            <span class="zamhb-gv-label">Images</span>
            <div class="zamhb-gv-thumbs" id="zamhb_thumb_list"><?php echo wp_kses_post( $preview_html ); ?></div>
            <input type="hidden" name="zamhb_gallery[accomodation_gallery]" id="zamhb_gallery_ids" value="<?php echo esc_attr( $gal ); ?>">
            <button type="button" class="zamhb-gv-add-btn" id="zamhb_add_images">
                <span>+</span> Add Images
            </button>
            <div style="margin-top:14px">
                <span class="zamhb-gv-label">Slides per View</span>
                <input type="number" name="zamhb_gallery[slides_per_view]" value="<?php echo esc_attr( $sl ); ?>" min="1" max="6" step="0.1" class="zamhb-gv-field" style="width:100px">
                <p class="zamhb-gv-hint">How many slides visible at once (e.g. 2.1)</p>
            </div>
        </div>

        <!-- Video panel -->
        <div class="zamhb-gv-panel <?php echo $ht === 'video' ? 'active' : ''; ?>" data-panel="video">
            <div class="zamhb-gv-row">
                <div>
                    <span class="zamhb-gv-label">Source</span>
                    <select name="zamhb_gallery[accomodation_video_source]" class="zamhb-gv-field">
                        <option value="self_hosted" <?php selected( $vs, 'self_hosted' ); ?>>Self Hosted</option>
                        <option value="external"    <?php selected( $vs, 'external' );    ?>>External (YouTube)</option>
                    </select>
                </div>
                <div>
                    <span class="zamhb-gv-label">Height (px)</span>
                    <input type="number" name="zamhb_gallery[accomodation_video_height]" value="<?php echo esc_attr( $vh ); ?>" class="zamhb-gv-field" placeholder="e.g. 720">
                </div>
            </div>
            <span class="zamhb-gv-label">Video URL</span>
            <input type="url" name="zamhb_gallery[accomodation_video]" value="<?php echo esc_attr( $vu ); ?>" class="zamhb-gv-field" placeholder="https://">
            <p class="zamhb-gv-hint">YouTube URL or direct .mp4 link for self-hosted.</p>
        </div>
    </div>
    <?php
    wp_add_inline_script( 'zamhb-admin-script', '(function(){
        // Tab switching
        document.querySelectorAll(".zamhb-gv-tab").forEach(function(tab){
            tab.addEventListener("click",function(){
                var t=this.dataset.tab;
                document.querySelectorAll(".zamhb-gv-tab").forEach(function(b){b.classList.remove("active")});
                document.querySelectorAll(".zamhb-gv-panel").forEach(function(p){p.classList.remove("active")});
                this.classList.add("active");
                var panel=document.querySelector(".zamhb-gv-panel[data-panel="+t+"]");
                if(panel)panel.classList.add("active");
                var hv=document.getElementById("zamhb_hero_type_val");
                if(hv)hv.value=t;
            });
        });

        // Remove thumbnail
        document.getElementById("zamhb_thumb_list").addEventListener("click",function(e){
            var btn=e.target.closest(".zamhb-gv-remove");
            if(!btn)return;
            var card=btn.closest(".zamhb-gv-thumb");
            var rid=card.dataset.id;
            card.remove();
            var inp=document.getElementById("zamhb_gallery_ids");
            var ids=inp.value.split(",").map(function(s){return s.trim()}).filter(function(s){return s&&s!==rid});
            inp.value=ids.join(",");
        });

        // Open media library
        document.getElementById("zamhb_add_images").addEventListener("click",function(){
            if(typeof wp==="undefined"||!wp.media)return;
            var frame=wp.media({title:"Select Gallery Images",button:{text:"Add to Gallery"},multiple:true,library:{type:"image"}});
            frame.on("select",function(){
                var inp=document.getElementById("zamhb_gallery_ids");
                var list=document.getElementById("zamhb_thumb_list");
                var existing=inp.value.split(",").map(function(s){return s.trim()}).filter(Boolean);
                frame.state().get("selection").each(function(att){
                    var id=String(att.id);
                    if(existing.indexOf(id)!==-1)return;
                    existing.push(id);
                    var thumb=att.attributes.sizes&&att.attributes.sizes.thumbnail?att.attributes.sizes.thumbnail.url:att.attributes.url;
                    var div=document.createElement("div");
                    div.className="zamhb-gv-thumb";div.dataset.id=id;
                    div.innerHTML=\'<img src="\'+thumb+\'" alt=""><button type="button" class="zamhb-gv-remove" title="Remove">&times;</button>\';
                    list.appendChild(div);
                });
                inp.value=existing.join(",");
            });
            frame.open();
        });
    })();' );
}

add_action( 'save_post_zamhb_accomodation', 'zamhb_accom_save_meta' );
function zamhb_accom_save_meta( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    $meta = get_post_meta( $post_id, 'zamhb_accomodation_metaboxes', true );
    $meta = is_array( $meta ) ? $meta : array();
    if ( isset( $_POST['zamhb_accom_capacity_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zamhb_accom_capacity_nonce'] ) ), 'zamhb_accom_capacity' ) && isset( $_POST['zamhb_cap'] ) ) {
        $cap = array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['zamhb_cap'] ) );
        $meta['total_rooms']       = absint( $cap['total_rooms']       ?? 1 );
        $meta['total_extra_beds']  = absint( $cap['total_extra_beds']  ?? 1 );
        $meta['adult_capacity']    = $cap['adult_capacity']    !== '' ? absint( $cap['adult_capacity'] )    : '';
        $meta['children_capacity'] = $cap['children_capacity'] !== '' ? absint( $cap['children_capacity'] ) : '';
        $meta['total_capacity']    = $cap['total_capacity']    !== '' ? absint( $cap['total_capacity'] )    : '';
    }
    if ( isset( $_POST['zamhb_accom_pricing_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zamhb_accom_pricing_nonce'] ) ), 'zamhb_accom_pricing' ) && isset( $_POST['zamhb_pricing'] ) ) {
        $p = map_deep( wp_unslash( (array) $_POST['zamhb_pricing'] ), 'sanitize_text_field' );
        $meta['pricing_type']    = in_array( $p['pricing_type'] ?? '', array( 'room_wise', 'person_wise' ), true ) ? $p['pricing_type'] : 'room_wise';
        $meta['pricing_mode']    = in_array( $p['pricing_mode'] ?? '', array( 'per_night', 'per_stay' ), true )    ? $p['pricing_mode'] : 'per_night';
        $meta['regular_price']   = sanitize_text_field( $p['regular_price']   ?? '' );
        $meta['sale_price']      = sanitize_text_field( $p['sale_price']      ?? '' );
        $meta['extra_bed_price'] = sanitize_text_field( $p['extra_bed_price'] ?? '' );
        $meta['is_best_seller']  = ! empty( $p['is_best_seller'] );
        $days = array( 'monday','tuesday','wednesday','thursday','friday','saturday','sunday' );
        $dw   = isset( $p['day_wise_price'] ) && is_array( $p['day_wise_price'] ) ? $p['day_wise_price'] : array();
        $row  = array();
        foreach ( $days as $day ) $row[ $day ] = sanitize_text_field( $dw[ $day ] ?? '' );
        $meta['day_wise_price'] = array( $row );
    }
    if ( isset( $_POST['zamhb_accom_basic_info_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zamhb_accom_basic_info_nonce'] ) ), 'zamhb_accom_basic_info' ) && isset( $_POST['zamhb_basic_info'] ) ) {
        $rows = map_deep( wp_unslash( (array) $_POST['zamhb_basic_info'] ), 'sanitize_text_field' ); $clean = array();
        foreach ( $rows as $row ) {
            $t = sanitize_text_field( $row['info_title'] ?? '' ); $i = sanitize_text_field( $row['info_icon'] ?? '' );
            if ( $t !== '' || $i !== '' ) $clean[] = array( 'info_title' => $t, 'info_icon' => $i );
        }
        $meta['accomodation_info_group'] = $clean;
    }
    if ( isset( $_POST['zamhb_accom_services_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zamhb_accom_services_nonce'] ) ), 'zamhb_accom_services' ) ) {

        // Update meta for each existing service row that was submitted.
        if ( isset( $_POST['zamhb_services_data'] ) && is_array( $_POST['zamhb_services_data'] ) ) {
            $rows = map_deep( wp_unslash( (array) $_POST['zamhb_services_data'] ), 'sanitize_text_field' );
            foreach ( $rows as $sid => $sd ) {
                $sid = absint( $sid );
                if ( ! $sid || get_post_type( $sid ) !== 'zamhb_service' ) continue;
                $svc_meta = array(
                    'service_price'        => sanitize_text_field( $sd['service_price']        ?? '' ),
                    'service_periodicity'  => in_array( $sd['service_periodicity']  ?? '', array( 'once', 'per_day' ), true ) ? $sd['service_periodicity']  : 'once',
                    'service_charge_type'  => in_array( $sd['service_charge_type']  ?? '', array( 'room', 'guest' ),   true ) ? $sd['service_charge_type']  : 'room',
                    'service_max_quantity' => absint( $sd['service_max_quantity'] ?? 0 ),
                    'is_checked'           => ! empty( $sd['is_checked'] ),
                    'is_mandatory'         => ! empty( $sd['is_mandatory'] ),
                );
                update_post_meta( $sid, 'zamhb_service_metaboxes', $svc_meta );
            }
        }

        // Build the attached-services list from the checkboxes.
        $attached = isset( $_POST['zamhb_services_attach'] )
                ? map_deep( wp_unslash( (array) $_POST['zamhb_services_attach'] ), 'absint' ) : array();

        // Create a new service if a title was supplied.
        if ( isset( $_POST['zamhb_new_service'] ) && is_array( $_POST['zamhb_new_service'] ) ) {
            $ns = map_deep( wp_unslash( (array) $_POST['zamhb_new_service'] ), 'sanitize_text_field' );
            $ns_title = sanitize_text_field( $ns['title'] ?? '' );
            if ( $ns_title !== '' ) {
                $new_id = wp_insert_post( array(
                    'post_title'  => $ns_title,
                    'post_type'   => 'zamhb_service',
                    'post_status' => 'publish',
                ) );
                if ( $new_id && ! is_wp_error( $new_id ) ) {
                    $ns_meta = array(
                        'service_price'        => sanitize_text_field( $ns['service_price']        ?? '' ),
                        'service_periodicity'  => in_array( $ns['service_periodicity']  ?? '', array( 'once', 'per_day' ), true ) ? $ns['service_periodicity']  : 'once',
                        'service_charge_type'  => in_array( $ns['service_charge_type']  ?? '', array( 'room', 'guest' ),   true ) ? $ns['service_charge_type']  : 'room',
                        'service_max_quantity' => absint( $ns['service_max_quantity'] ?? 0 ),
                        'is_checked'           => ! empty( $ns['is_checked'] ),
                        'is_mandatory'         => ! empty( $ns['is_mandatory'] ),
                    );
                    update_post_meta( $new_id, 'zamhb_service_metaboxes', $ns_meta );
                    $attached[] = $new_id;
                }
            }
        }

        $meta['accomodation_services'] = array_values( array_unique( $attached ) );
    }

    if ( isset( $_POST['zamhb_accom_sessions_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zamhb_accom_sessions_nonce'] ) ), 'zamhb_accom_sessions' ) ) {
        $this_id = (int) $post_id;
        if ( isset( $_POST['zamhb_sessions_data'] ) && is_array( $_POST['zamhb_sessions_data'] ) ) {
            foreach ( map_deep( wp_unslash( (array) $_POST['zamhb_sessions_data'] ), 'sanitize_text_field' ) as $sid => $sd ) {
                $sid = absint( $sid );
                if ( ! $sid || get_post_type( $sid ) !== 'zamhb_session' ) continue;
                $sm = get_post_meta( $sid, 'zamhb_session_metaboxes', true );
                $sm = is_array( $sm ) ? $sm : array();
                $sm['session_price'] = sanitize_text_field( $sd['session_price'] ?? '' );
                $sm['start_date']    = sanitize_text_field( $sd['start_date']    ?? '' );
                $sm['end_date']      = sanitize_text_field( $sd['end_date']      ?? '' );
                update_post_meta( $sid, 'zamhb_session_metaboxes', $sm );
            }
        }
        $attached = isset( $_POST['zamhb_sessions_attach'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['zamhb_sessions_attach'] ) ) : array();
        $all_sessions = get_posts( array( 'post_type' => 'zamhb_session', 'post_status' => 'any', 'posts_per_page' => -1 ) );
        foreach ( $all_sessions as $ses ) {
            $sm = get_post_meta( $ses->ID, 'zamhb_session_metaboxes', true );
            $sm = is_array( $sm ) ? $sm : array();
            $ids = isset( $sm['accomodation_ids'] ) && is_array( $sm['accomodation_ids'] ) ? array_map( 'intval', $sm['accomodation_ids'] ) : array();
            if ( in_array( $ses->ID, $attached, true ) ) {
                if ( ! in_array( $this_id, $ids, true ) ) $ids[] = $this_id;
            } else {
                $ids = array_values( array_diff( $ids, array( $this_id ) ) );
            }
            $sm['accomodation_ids'] = $ids;
            update_post_meta( $ses->ID, 'zamhb_session_metaboxes', $sm );
        }
        if ( isset( $_POST['zamhb_new_session'] ) && is_array( $_POST['zamhb_new_session'] ) ) {
            $ns = map_deep( wp_unslash( (array) $_POST['zamhb_new_session'] ), 'sanitize_text_field' );
            $ns_title = sanitize_text_field( $ns['title'] ?? '' );
            if ( $ns_title !== '' ) {
                $new_id = wp_insert_post( array( 'post_title' => $ns_title, 'post_type' => 'zamhb_session', 'post_status' => 'publish' ) );
                if ( $new_id && ! is_wp_error( $new_id ) ) {
                    update_post_meta( $new_id, 'zamhb_session_metaboxes', array(
                        'session_price'    => sanitize_text_field( $ns['session_price'] ?? '' ),
                        'start_date'       => sanitize_text_field( $ns['start_date']    ?? '' ),
                        'end_date'         => sanitize_text_field( $ns['end_date']      ?? '' ),
                        'accomodation_ids' => array( $this_id ),
                    ) );
                }
            }
        }
        ZAMHB_Core::flush_zamhb_sessions_cache();
    }
    update_post_meta( $post_id, 'zamhb_accomodation_metaboxes', $meta );
    if ( isset( $_POST['zamhb_accom_gallery_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zamhb_accom_gallery_nonce'] ) ), 'zamhb_accom_gallery' ) && isset( $_POST['zamhb_gallery'] ) ) {
        $g = array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['zamhb_gallery'] ) );
        update_post_meta( $post_id, 'zamhb_accomodation_metaboxes_side', array(
            'accomodation_hero_type'    => in_array( $g['accomodation_hero_type'] ?? '', array( 'gallery', 'video' ), true ) ? $g['accomodation_hero_type'] : 'gallery',
            'accomodation_gallery'      => $g['accomodation_gallery']      ?? '',
            'slides_per_view'           => $g['slides_per_view']            ?? '',
            'accomodation_video_source' => in_array( $g['accomodation_video_source'] ?? '', array( 'self_hosted', 'external' ), true ) ? $g['accomodation_video_source'] : 'self_hosted',
            'accomodation_video'        => $g['accomodation_video']         ?? '',
            'accomodation_video_height' => $g['accomodation_video_height']  ?? '',
        ) );
    }
}
