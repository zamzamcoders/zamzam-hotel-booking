/**
 * Zamzam Hotel Booking — admin booking refund controls.
 *
 * Lives in the "Cancellation Details" metabox on the booking edit screen.
 * Lets an admin refund the full paid amount or a custom amount; the value
 * is deducted from the booking's paid total server-side.
 */
(function ($) {
    'use strict';

    var cfg = window.zamhbNativeAccountAdmin;
    if (!cfg) return;

    function i18n(key) {
        return (cfg.i18n && cfg.i18n[key]) || '';
    }

    var $box = $('[data-zamhb-refund-box]');
    if (!$box.length) return;

    var $form = $box.find('[data-zamhb-refund-form]');
    var $amount = $box.find('[data-zamhb-refund-amount]');
    var $msg = $box.find('[data-zamhb-refund-msg]');

    // Toggle the refund form.
    $box.on('click', '[data-zamhb-refund-toggle]', function () {
        $form.prop('hidden', false);
        $(this).prop('hidden', true);
    });
    $box.on('click', '[data-zamhb-refund-cancel]', function () {
        $form.prop('hidden', true);
        $box.find('[data-zamhb-refund-toggle]').prop('hidden', false);
        $msg.text('').css('color', '');
        // Reset back to the default "Full amount" state.
        $box.find('input[name="zamhb_refund_type"][value="full"]').prop('checked', true);
        $amount.prop('hidden', true).prop('disabled', true).val('');
    });

    // Show + enable the amount input only for a custom refund; hide otherwise.
    $box.on('change', 'input[name="zamhb_refund_type"]', function () {
        var isCustom = $box.find('input[name="zamhb_refund_type"]:checked').val() === 'custom';
        $amount.prop('hidden', !isCustom).prop('disabled', !isCustom);
        if (isCustom) { $amount.trigger('focus'); } else { $amount.val(''); }
    });

    // Submit the refund.
    $box.on('click', '[data-zamhb-refund-submit]', function () {
        var $btn = $(this);
        var type = $box.find('input[name="zamhb_refund_type"]:checked').val() || 'full';
        var amount = $amount.val();

        $msg.text('').css('color', '');

        if (type === 'custom' && (!amount || parseFloat(amount) <= 0)) {
            $msg.text(i18n('enterValid')).css('color', '#b91c1c');
            return;
        }
        if (!window.confirm(i18n('confirm'))) {
            return;
        }

        var original = $btn.text();
        $btn.prop('disabled', true).text(i18n('processing'));

        $.post(cfg.ajaxUrl, {
            action: 'zamhb_native_admin_refund_booking',
            nonce: cfg.nonce,
            booking_id: $box.data('booking-id'),
            refund_type: type,
            amount: amount
        }).done(function (resp) {
            if (resp && resp.success) {
                var d = resp.data;
                // Update paid + refunded displays.
                $box.find('[data-zamhb-paid-display]').html(d.total_paid_html);
                $box.find('[data-zamhb-refunded-display]').html(d.total_refunded_html);
                $box.find('[data-zamhb-refunded-wrap]').css('display', '');
                $box.find('[data-zamhb-full-display]').html(d.total_paid_html);

                // Prepend a log entry.
                $box.find('[data-zamhb-refund-log]').append(
                    $('<li/>').html(d.refunded_html + ' — ' + d.date_label + ' (' + d.by_label + ')')
                );

                $msg.text(d.message).css('color', '#166534');
                $amount.val('');

                // Nothing left to refund → retire the controls.
                if (parseFloat(d.total_paid) <= 0) {
                    $form.prop('hidden', true);
                    $box.find('[data-zamhb-refund-toggle]').prop('hidden', true);
                } else {
                    $btn.prop('disabled', false).text(original);
                }
            } else {
                $msg.text((resp && resp.data && resp.data.message) || i18n('error')).css('color', '#b91c1c');
                $btn.prop('disabled', false).text(original);
            }
        }).fail(function () {
            $msg.text(i18n('error')).css('color', '#b91c1c');
            $btn.prop('disabled', false).text(original);
        });
    });

})(jQuery);
