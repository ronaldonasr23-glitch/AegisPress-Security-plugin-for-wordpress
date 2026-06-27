<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class Session extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'session_security'
        ];
    }

    protected function render_content()
    {
        $settings = get_option('asp_settings', []);
        ?>
        <div class="wrap">
            <h1>Session Security</h1>
            <p>Protect user sessions from hijacking and fixation attacks.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row">Session Hijacking Protection</th>
                        <td>
                            <label>
                                <input type="checkbox" name="asp_settings[session_security]" value="1" <?php checked(1, isset($settings['session_security']) ? $settings['session_security'] : 0); ?>>
                                Enable IP/User-Agent Binding
                            </label>
                            <p class="description">Binds the session to the user's IP address and User Agent. If these change
                                mid-session, the user is logged out.</p>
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
