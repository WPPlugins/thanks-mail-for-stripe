/**
 * Thanks Mail for Stripe - Admin Settings JavaScript
 *
 * @package Thanks_Mail_For_Stripe
 */

/* global jQuery, tmfsAdmin */
jQuery(document).ready(function($) {
    // Copy button
    $('.stm-copy-btn').on('click', function() {
        var text = $(this).data('copy');
        navigator.clipboard.writeText(text).then(function() {
            alert(tmfsAdmin.i18n.copied);
        });
    });

    // Toggle password visibility
    $('.stm-toggle-password').on('click', function() {
        var target = $('#' + $(this).data('target'));
        var type = target.attr('type') === 'password' ? 'text' : 'password';
        target.attr('type', type);
        $(this).text(type === 'password' ? tmfsAdmin.i18n.show : tmfsAdmin.i18n.hide);
    });

    // Reset settings
    $('#stm_reset_settings').on('click', function() {
        if (!confirm(tmfsAdmin.i18n.confirmReset)) {
            return;
        }

        var $btn = $(this);
        var $status = $('#stm_reset_status');

        $btn.prop('disabled', true);

        $.ajax({
            url: tmfsAdmin.resetUrl,
            method: 'POST',
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-WP-Nonce', tmfsAdmin.nonce);
            },
            success: function() {
                alert(tmfsAdmin.i18n.resetDone);
                location.reload();
            },
            error: function() {
                $status.html('<span style="color: red;">' + tmfsAdmin.i18n.error + '</span>');
                $btn.prop('disabled', false);
            }
        });
    });

    // Send test email
    $('#stm_send_test').on('click', function() {
        var $btn = $(this);
        var $status = $('#stm_test_status');
        var email = $('#stm_test_email').val();
        var lang = $('#stm_test_lang').val();

        if (!email) {
            alert(tmfsAdmin.i18n.enterEmail);
            return;
        }

        $btn.prop('disabled', true);
        $status.text(tmfsAdmin.i18n.sending);

        $.ajax({
            url: tmfsAdmin.testUrl,
            method: 'POST',
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-WP-Nonce', tmfsAdmin.nonce);
            },
            data: {
                email: email,
                lang: lang
            },
            success: function(response) {
                if (response.sent) {
                    $status.html('<span style="color: green;">' + tmfsAdmin.i18n.testSent + '</span>');
                } else {
                    $status.html('<span style="color: red;">' + tmfsAdmin.i18n.sendFailed + '</span>');
                }
            },
            error: function() {
                $status.html('<span style="color: red;">' + tmfsAdmin.i18n.error + '</span>');
            },
            complete: function() {
                $btn.prop('disabled', false);
            }
        });
    });
});
