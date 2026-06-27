<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class Authentication extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'brute_force_protection',
            'user_enum_protection',
            'disable_xmlrpc',
        ];
    }

    protected function render_content()
    {
        ?>
        <div class="wrap">
            <h1>Authentication Security</h1>
            <p>Harden your login and authentication processes.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>
                <table class="form-table">
                    <?php $this->render_checkbox('brute_force_protection', 'Brute Force Protection (Limit Login Attempts)'); ?>
                    <?php $this->render_checkbox('user_enum_protection', 'Block User Enumeration (?author=N)'); ?>
                    <?php $this->render_checkbox('disable_xmlrpc', 'Disable XML-RPC (Recommended)'); ?>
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
