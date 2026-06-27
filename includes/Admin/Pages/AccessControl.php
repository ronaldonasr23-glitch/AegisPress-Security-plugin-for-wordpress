<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class AccessControl extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'disable_file_editor',
        ];
    }

    protected function render_content()
    {
        ?>
        <div class="wrap">
            <h1>Access Control</h1>
            <p>Manage file access and system hardening.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>
                <table class="form-table">
                    <?php $this->render_checkbox('disable_file_editor', 'Disable File Editor (Hardening)'); ?>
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
