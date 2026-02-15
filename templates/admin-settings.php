<?php
/**
 * Admin settings page template
 */

defined('ABSPATH') || exit;
?>
<div class="wrap stm-admin">
    <h1><?php esc_html_e('Thanks Mail for Stripe Settings', 'thanks-mail-for-stripe'); ?></h1>

    <!-- Setup Guide -->
    <div class="stm-card stm-help-card">
        <h2><?php esc_html_e('Quick Setup Guide', 'thanks-mail-for-stripe'); ?></h2>
        <ol>
            <li><?php esc_html_e('Copy the Webhook URL below and register it in Stripe Dashboard → Developers → Webhooks → Add endpoint', 'thanks-mail-for-stripe'); ?></li>
            <li><?php esc_html_e('Select events: checkout.session.completed and checkout.session.async_payment_succeeded', 'thanks-mail-for-stripe'); ?></li>
            <li><?php esc_html_e('Copy the Webhook Signing Secret (whsec_...) and paste it below', 'thanks-mail-for-stripe'); ?></li>
            <li><?php esc_html_e('Enter your Payment Link ID (plink_...) - found in the Payment Link URL in Stripe Dashboard', 'thanks-mail-for-stripe'); ?></li>
            <li><?php esc_html_e('Customize your email templates and save', 'thanks-mail-for-stripe'); ?></li>
            <li><?php esc_html_e('Send a test email to verify your settings', 'thanks-mail-for-stripe'); ?></li>
        </ol>
        <p class="description">
            <strong><?php esc_html_e('Important:', 'thanks-mail-for-stripe'); ?></strong>
            <?php esc_html_e('If you\'re using a security plugin (Wordfence, etc.) or server WAF, you may need to whitelist the Webhook URL to allow Stripe\'s requests.', 'thanks-mail-for-stripe'); ?>
        </p>
    </div>

    <form method="post" action="options.php">
        <?php settings_fields('tmfs_settings_group'); ?>

        <!-- Status -->
        <div class="stm-card stm-status-card">
            <h2><?php esc_html_e('Status', 'thanks-mail-for-stripe'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable', 'thanks-mail-for-stripe'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[enabled]" value="1" <?php checked($settings['enabled']); ?>>
                            <?php esc_html_e('Enable thank-you email sending', 'thanks-mail-for-stripe'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Webhook URL', 'thanks-mail-for-stripe'); ?></th>
                    <td>
                        <code class="stm-webhook-url"><?php echo esc_url($webhook_url); ?></code>
                        <button type="button" class="button button-small stm-copy-btn" data-copy="<?php echo esc_attr($webhook_url); ?>">
                            <?php esc_html_e('Copy', 'thanks-mail-for-stripe'); ?>
                        </button>
                        <p class="description">
                            <?php esc_html_e('Register this URL in Stripe Dashboard → Developers → Webhooks', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Emails Sent', 'thanks-mail-for-stripe'); ?></th>
                    <td>
                        <strong><?php echo esc_html(TMFS_Thanks_Mail::get_instance()->get_sent_emails_count()); ?></strong>
                        <?php esc_html_e('emails', 'thanks-mail-for-stripe'); ?>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Stripe Settings -->
        <div class="stm-card">
            <h2><?php esc_html_e('Stripe Settings', 'thanks-mail-for-stripe'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="stm_webhook_secret"><?php esc_html_e('Webhook Signing Secret', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="password" id="stm_webhook_secret" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[webhook_secret]"
                               value="<?php echo esc_attr($settings['webhook_secret']); ?>"
                               class="regular-text" placeholder="whsec_...">
                        <button type="button" class="button button-small stm-toggle-password" data-target="stm_webhook_secret">
                            <?php esc_html_e('Show', 'thanks-mail-for-stripe'); ?>
                        </button>
                        <p class="description">
                            <?php esc_html_e('Found in Stripe Dashboard → Developers → Webhooks → Your endpoint → Signing secret', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <?php if ( strpos( get_locale(), 'ja' ) === 0 ) : ?>
                <tr>
                    <th scope="row">
                        <label for="stm_payment_link_ja"><?php esc_html_e('Payment Link ID #1', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_payment_link_ja" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[payment_link_ja]"
                               value="<?php echo esc_attr($settings['payment_link_ja']); ?>"
                               class="regular-text" placeholder="plink_...">
                        <p class="description">
                            <?php esc_html_e('Payment Link ID for Japanese customers (e.g., plink_1234567890)', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_payment_link_en"><?php esc_html_e('Payment Link ID #2', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_payment_link_en" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[payment_link_en]"
                               value="<?php echo esc_attr($settings['payment_link_en']); ?>"
                               class="regular-text" placeholder="plink_...">
                        <p class="description">
                            <?php esc_html_e('Payment Link ID for English customers (optional)', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <?php else : ?>
                <tr>
                    <th scope="row">
                        <label for="stm_payment_link_en"><?php esc_html_e('Payment Link ID #1', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_payment_link_en" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[payment_link_en]"
                               value="<?php echo esc_attr($settings['payment_link_en']); ?>"
                               class="regular-text" placeholder="plink_...">
                        <p class="description">
                            <?php esc_html_e('Payment Link ID for English customers (e.g., plink_1234567890)', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_payment_link_ja"><?php esc_html_e('Payment Link ID #2', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_payment_link_ja" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[payment_link_ja]"
                               value="<?php echo esc_attr($settings['payment_link_ja']); ?>"
                               class="regular-text" placeholder="plink_...">
                        <p class="description">
                            <?php esc_html_e('Payment Link ID for Japanese customers (optional)', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

        <!-- General Settings -->
        <div class="stm-card">
            <h2><?php esc_html_e('General Settings', 'thanks-mail-for-stripe'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="stm_brand_name"><?php esc_html_e('Brand Name', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_brand_name" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[brand_name]"
                               value="<?php echo esc_attr($settings['brand_name']); ?>"
                               class="regular-text">
                        <p class="description">
                            <?php esc_html_e('Used in email subject and body ({brand} placeholder)', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_from_email"><?php esc_html_e('From Email', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="email" id="stm_from_email" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[from_email]"
                               value="<?php echo esc_attr($settings['from_email']); ?>"
                               class="regular-text" placeholder="info@example.com">
                        <p class="description">
                            <?php esc_html_e('Sender email address (e.g., info@yoursite.com)', 'thanks-mail-for-stripe'); ?>
                        </p>
                        <p class="description" style="color: #d63638;">
                            <strong><?php esc_html_e('Important:', 'thanks-mail-for-stripe'); ?></strong>
                            <?php esc_html_e('Use your own domain email (e.g., info@yoursite.com). Gmail or other free email addresses may cause delivery failures due to SPF/DKIM authentication.', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_from_name"><?php esc_html_e('From Name', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_from_name" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[from_name]"
                               value="<?php echo esc_attr($settings['from_name']); ?>"
                               class="regular-text" placeholder="Your Company Name">
                        <p class="description">
                            <?php esc_html_e('Sender name displayed in email client', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_support_email"><?php esc_html_e('Reply-To Email', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="email" id="stm_support_email" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[support_email]"
                               value="<?php echo esc_attr($settings['support_email']); ?>"
                               class="regular-text">
                        <p class="description">
                            <?php esc_html_e('Replies to thank-you emails will go to this address', 'thanks-mail-for-stripe'); ?>
                        </p>
                    </td>
                </tr>
            </table>
        </div>

        <?php if ( strpos( get_locale(), 'ja' ) === 0 ) : ?>
        <!-- Email Template #1 - Japanese -->
        <div class="stm-card">
            <h2><?php esc_html_e('Email Template #1', 'thanks-mail-for-stripe'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="stm_subject_ja"><?php esc_html_e('Subject', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_subject_ja" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[subject_ja]"
                               value="<?php echo esc_attr($settings['subject_ja']); ?>"
                               class="large-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_body_ja"><?php esc_html_e('Body', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <textarea id="stm_body_ja" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[body_ja]"
                                  rows="12" class="large-text code"><?php echo esc_textarea($settings['body_ja']); ?></textarea>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Email Template #2 - English -->
        <div class="stm-card">
            <h2><?php esc_html_e('Email Template #2', 'thanks-mail-for-stripe'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="stm_subject_en"><?php esc_html_e('Subject', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_subject_en" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[subject_en]"
                               value="<?php echo esc_attr($settings['subject_en']); ?>"
                               class="large-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_body_en"><?php esc_html_e('Body', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <textarea id="stm_body_en" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[body_en]"
                                  rows="12" class="large-text code"><?php echo esc_textarea($settings['body_en']); ?></textarea>
                    </td>
                </tr>
            </table>
        </div>
        <?php else : ?>
        <!-- Email Template #1 - English -->
        <div class="stm-card">
            <h2><?php esc_html_e('Email Template #1', 'thanks-mail-for-stripe'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="stm_subject_en"><?php esc_html_e('Subject', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_subject_en" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[subject_en]"
                               value="<?php echo esc_attr($settings['subject_en']); ?>"
                               class="large-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_body_en"><?php esc_html_e('Body', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <textarea id="stm_body_en" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[body_en]"
                                  rows="12" class="large-text code"><?php echo esc_textarea($settings['body_en']); ?></textarea>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Email Template #2 - Japanese -->
        <div class="stm-card">
            <h2><?php esc_html_e('Email Template #2', 'thanks-mail-for-stripe'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="stm_subject_ja"><?php esc_html_e('Subject', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="stm_subject_ja" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[subject_ja]"
                               value="<?php echo esc_attr($settings['subject_ja']); ?>"
                               class="large-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_body_ja"><?php esc_html_e('Body', 'thanks-mail-for-stripe'); ?></label>
                    </th>
                    <td>
                        <textarea id="stm_body_ja" name="<?php echo esc_attr(TMFS_Thanks_Mail::OPTION_NAME); ?>[body_ja]"
                                  rows="12" class="large-text code"><?php echo esc_textarea($settings['body_ja']); ?></textarea>
                    </td>
                </tr>
            </table>
        </div>
        <?php endif; ?>

        <!-- Placeholders Help -->
        <div class="stm-card stm-help-card">
            <h2><?php esc_html_e('Available Placeholders', 'thanks-mail-for-stripe'); ?></h2>
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Placeholder', 'thanks-mail-for-stripe'); ?></th>
                        <th><?php esc_html_e('Description', 'thanks-mail-for-stripe'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>{brand}</code></td>
                        <td><?php esc_html_e('Brand name', 'thanks-mail-for-stripe'); ?></td>
                    </tr>
                    <tr>
                        <td><code>{session_id}</code></td>
                        <td><?php esc_html_e('Stripe Checkout Session ID (for reference)', 'thanks-mail-for-stripe'); ?></td>
                    </tr>
                    <tr>
                        <td><code>{email}</code></td>
                        <td><?php esc_html_e('Customer email address', 'thanks-mail-for-stripe'); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <?php submit_button(__('Save Settings', 'thanks-mail-for-stripe')); ?>
    </form>

    <!-- Test Email -->
    <div class="stm-card stm-test-card">
        <h2><?php esc_html_e('Send Test Email', 'thanks-mail-for-stripe'); ?></h2>
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="stm_test_email"><?php esc_html_e('Email Address', 'thanks-mail-for-stripe'); ?></label>
                </th>
                <td>
                    <input type="email" id="stm_test_email" value="<?php echo esc_attr(get_option('admin_email')); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="stm_test_lang"><?php esc_html_e('Template', 'thanks-mail-for-stripe'); ?></label>
                </th>
                <td>
                    <?php if ( strpos( get_locale(), 'ja' ) === 0 ) : ?>
                    <select id="stm_test_lang">
                        <option value="ja"><?php esc_html_e('Template #1', 'thanks-mail-for-stripe'); ?></option>
                        <option value="en"><?php esc_html_e('Template #2', 'thanks-mail-for-stripe'); ?></option>
                    </select>
                    <?php else : ?>
                    <select id="stm_test_lang">
                        <option value="en"><?php esc_html_e('Template #1', 'thanks-mail-for-stripe'); ?></option>
                        <option value="ja"><?php esc_html_e('Template #2', 'thanks-mail-for-stripe'); ?></option>
                    </select>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th></th>
                <td>
                    <button type="button" id="stm_send_test" class="button button-secondary">
                        <?php esc_html_e('Send Test Email', 'thanks-mail-for-stripe'); ?>
                    </button>
                    <span id="stm_test_status"></span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Reset Settings -->
    <div class="stm-card">
        <h2><?php esc_html_e('Reset Settings', 'thanks-mail-for-stripe'); ?></h2>
        <p class="description">
            <?php esc_html_e('Reset all settings to their default values.', 'thanks-mail-for-stripe'); ?>
        </p>
        <p>
            <button type="button" id="stm_reset_settings" class="button button-secondary" style="color: #d63638; border-color: #d63638;">
                <?php esc_html_e('Reset Settings', 'thanks-mail-for-stripe'); ?>
            </button>
            <span id="stm_reset_status"></span>
        </p>
    </div>

    <!-- Recent Emails -->
    <div class="stm-card">
        <h2><?php esc_html_e('Recent Sent Emails', 'thanks-mail-for-stripe'); ?></h2>
        <?php
        $tmfs_recent_emails = TMFS_Thanks_Mail::get_instance()->get_sent_emails(20);
        if (empty($tmfs_recent_emails)):
        ?>
            <p class="description"><?php esc_html_e('No emails sent yet.', 'thanks-mail-for-stripe'); ?></p>
        <?php else: ?>
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Date', 'thanks-mail-for-stripe'); ?></th>
                        <th><?php esc_html_e('Email', 'thanks-mail-for-stripe'); ?></th>
                        <th><?php esc_html_e('Language', 'thanks-mail-for-stripe'); ?></th>
                        <th><?php esc_html_e('Session ID', 'thanks-mail-for-stripe'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tmfs_recent_emails as $tmfs_email): ?>
                    <tr>
                        <td><?php echo esc_html($tmfs_email['sent_at']); ?></td>
                        <td><?php echo esc_html($tmfs_email['email']); ?></td>
                        <td><?php echo esc_html(strtoupper($tmfs_email['lang'])); ?></td>
                        <td><code style="font-size: 11px;"><?php echo esc_html(substr($tmfs_email['session_id'], 0, 30) . '...'); ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Support -->
    <div class="stm-card stm-support-card">
        <h2><?php esc_html_e( 'Support This Plugin', 'thanks-mail-for-stripe' ); ?></h2>
        <p><?php esc_html_e( 'If you find this plugin useful, please consider supporting its development.', 'thanks-mail-for-stripe' ); ?></p>
        <a href="https://www.buymeacoffee.com/rapls" target="_blank" rel="noopener noreferrer" class="button button-primary">
            &#9749; Buy Me A Coffee
        </a>
    </div>
</div>
