<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class FileUpload extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'upload_security'
        ];
    }

    protected function render_content()
    {
        $settings = get_option('asp_settings', []);
        ?>
        <div class="wrap">
            <h1>File Upload Security</h1>
            <p>Prevent malicious files from being uploaded to your site.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row">Secure File Uploads</th>
                        <td>
                            <label>
                                <input type="checkbox" name="asp_settings[upload_security]" value="1" <?php checked(1, isset($settings['upload_security']) ? $settings['upload_security'] : 0); ?>>
                                Enable Upload Protection
                            </label>
                            <p class="description">
                            <ul>
                                <li>Blocks dangerous extensions (php, exe, sh, etc.)</li>
                                <li>Blocks double extensions (e.g., <code>image.php.png</code>)</li>
                                <li>Validates MIME types to ensure file integrity</li>
                            </ul>
                            </p>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <input type="submit" name="asp_save_settings" id="submit" class="button button-primary"
                        value="Save Changes">
                </p>
            </form>
        </div>
        <?php
    }
}
