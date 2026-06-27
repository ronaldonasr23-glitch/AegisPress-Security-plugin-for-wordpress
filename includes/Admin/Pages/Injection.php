<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class Injection extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'sql_injection',
            'nosql_injection',
            'command_injection',
            'ldap_injection',
            'ssti',
            'xml_injection',
            'xpath_injection',
            'crlf_injection',
        ];
    }

    protected function render_content()
    {
        ?>
        <div class="wrap">
            <h1>Injection Protections</h1>
            <p>Configure protection against various code injection attacks.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>
                <table class="form-table">
                    <?php $this->render_checkbox('sql_injection', 'SQL Injection'); ?>
                    <?php $this->render_checkbox('nosql_injection', 'NoSQL Injection'); ?>
                    <?php $this->render_checkbox('command_injection', 'Command Injection'); ?>
                    <?php $this->render_checkbox('ldap_injection', 'LDAP Injection'); ?>
                    <?php $this->render_checkbox('ssti', 'Template Injection (SSTI)'); ?>
                    <?php $this->render_checkbox('xml_injection', 'XML Injection'); ?>
                    <?php $this->render_checkbox('xpath_injection', 'XPath Injection'); ?>
                    <?php $this->render_checkbox('crlf_injection', 'CRLF Injection'); ?>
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
