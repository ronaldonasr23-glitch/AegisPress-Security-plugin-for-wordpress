<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class CSRF extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'csrf_protection',
            'login_csrf_protection',
        ];
    }

    protected function render_content()
    {
        ?>
        <div class="wrap">
            <h1>CSRF Protection</h1>
            <p>Cross-Site Request Forgery (CSRF) protection settings.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>
                <table class="form-table">
                    <?php $this->render_checkbox('csrf_protection', 'Generic CSRF Protection (Referer/Origin Check)'); ?>
                    <?php $this->render_checkbox('login_csrf_protection', 'Login CSRF Protection (Nonce on Login Form)'); ?>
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
