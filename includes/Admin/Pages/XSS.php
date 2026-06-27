<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class XSS extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'html_injection', // Internal key for XSS
        ];
    }

    protected function render_content()
    {
        ?>
        <div class="wrap">
            <h1>Cross-Site Scripting (XSS)</h1>
            <p>Protect your site from Stored, Reflected, DOM-based, and Blind XSS attacks.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>
                <table class="form-table">
                    <?php $this->render_checkbox('html_injection', 'Enable Comprehensive XSS Protection'); ?>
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
