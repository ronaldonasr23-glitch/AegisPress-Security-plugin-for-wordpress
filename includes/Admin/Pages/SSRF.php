<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class SSRF extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'ssrf_protection'
        ];
    }

    protected function render_content()
    {
        $settings = get_option('asp_settings', []);
        ?>
        <div class="wrap">
            <h1>SSRF Protection</h1>
            <p>Server-Side Request Forgery (SSRF) protection.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row">Block Private IPs</th>
                        <td>
                            <label>
                                <input type="checkbox" name="asp_settings[ssrf_protection]" value="1" <?php checked(1, isset($settings['ssrf_protection']) ? $settings['ssrf_protection'] : 0); ?>>
                                Enable SSRF Protection
                            </label>
                            <p class="description">Prevents the server from making requests to private or local IP addresses
                                (e.g., localhost, 192.168.x.x, 10.x.x.x). This stops attackers from scanning your internal
                                network.</p>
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
