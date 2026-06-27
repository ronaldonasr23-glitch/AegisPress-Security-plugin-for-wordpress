<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;
use ASP\Core;

class AutoScanner extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'auto_scan_enabled',
        ];
    }

    protected function render_content()
    {
        $settings = get_option('asp_settings', []);
        $next_run = wp_next_scheduled('asp_daily_auto_scan');
        ?>
        <div class="wrap">
            <h1>Automatic Scanner & Fixer</h1>
            <p>Configure the plugin to automatically scan your site every 24 hours and fix detected issues.</p>

            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Automatic Scan</th>
                        <td>
                            <label>
                                <input type="checkbox" name="asp_settings[auto_scan_enabled]" value="1" <?php checked(1, isset($settings['auto_scan_enabled']) ? $settings['auto_scan_enabled'] : 0); ?>>
                                Enable 24-Hour Auto Scan & Fix
                            </label>
                            <p class="description">If enabled, the scanner will run once daily in the background. It will
                                automatically attempt to fix any repairable issues (e.g., .htaccess rules, disabled modules,
                                sensitive files).</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Next Run</th>
                        <td>
                            <?php
                            if ($next_run) {
                                echo '<strong>' . get_date_from_gmt(date('Y-m-d H:i:s', $next_run), 'F j, Y g:i a') . '</strong>';
                                echo ' (Time until run: ' . human_time_diff(time(), $next_run) . ')';
                            } else {
                                echo '<span style="color:red;">Not Scheduled</span> (Save settings to schedule)';
                            }
                            ?>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <input type="submit" name="asp_save_settings" id="submit" class="button button-primary"
                        value="Save Changes">
                </p>
            </form>

            <hr style="margin: 20px 0;">

            <h2>Manual Trigger</h2>
            <p>You can force the auto-scan to run immediately for testing purposes.</p>
            <button id="asp-run-auto-scan" class="button button-secondary">Run Auto Scan Now</button>
            <span id="asp-auto-scan-status" style="margin-left: 10px;"></span>

            <script type="text/javascript">
                jQuery(document).ready(function ($) {
                    $('#asp-run-auto-scan').on('click', function (e) {
                        e.preventDefault();
                        var $btn = $(this);
                        var $status = $('#asp-auto-scan-status');

                        $btn.prop('disabled', true).text('Running...');
                        $status.text('');

                        $.ajax({
                            url: ajaxurl,
                            type: 'POST',
                            data: {
                                action: 'asp_run_auto_scan',
                                _nonce: '<?php echo wp_create_nonce("asp_scanner_nonce"); ?>'
                            },
                            success: function (response) {
                                if (response.success) {
                                    $status.css('color', 'green').text(response.data.message);
                                } else {
                                    $status.css('color', 'red').text('Error: ' + response.data);
                                }
                                $btn.prop('disabled', false).text('Run Auto Scan Now');
                            },
                            error: function () {
                                $status.css('color', 'red').text('Network Error');
                                $btn.prop('disabled', false).text('Run Auto Scan Now');
                            }
                        });
                    });
                });
            </script>
        </div>
        <?php
    }
}
