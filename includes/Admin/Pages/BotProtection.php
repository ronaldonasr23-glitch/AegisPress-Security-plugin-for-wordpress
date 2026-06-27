<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;

class BotProtection extends BasePage
{

    protected function get_settings_keys()
    {
        return [
            'bot_fight_mode',
            'ai_bots_block',
            'ddos_protection'
            // Exclude 'blocked_countries' from here because parent::save_settings forces it to '1'
        ];
    }

    protected function save_settings()
    {
        // Save the standard checkbox settings
        parent::save_settings();

        // Handle the array-based blocked_countries setting
        $current_settings = get_option('asp_settings', []);
        
        if (isset($_POST['asp_settings']['blocked_countries']) && is_array($_POST['asp_settings']['blocked_countries'])) {
            $current_settings['blocked_countries'] = array_map('sanitize_text_field', wp_unslash($_POST['asp_settings']['blocked_countries']));
        } else {
            $current_settings['blocked_countries'] = [];
        }
        
        update_option('asp_settings', $current_settings);
    }

    protected function render_content()
    {
        $settings = get_option('asp_settings', []);
        $blocked_countries = isset($settings['blocked_countries']) && is_array($settings['blocked_countries']) ? $settings['blocked_countries'] : [];
        
        $countries = [
            'US' => 'United States',
            'CN' => 'China',
            'RU' => 'Russia',
            'IN' => 'India',
            'BR' => 'Brazil',
            'IR' => 'Iran',
            'KP' => 'North Korea',
            'TR' => 'Turkey',
            'VN' => 'Vietnam',
            'DE' => 'Germany',
            'FR' => 'France',
            'GB' => 'United Kingdom'
        ];
        ?>
        <div class="wrap">
            <h1>Bot & DDoS Protection</h1>
            <p>Configure protection against automated threats, AI crawlers, and DDoS attacks.</p>
            <form method="post" action="">
                <?php wp_nonce_field('asp_save_settings_nonce'); ?>
                <table class="form-table">
                    <?php 
                    $this->render_checkbox('bot_fight_mode', 'Bot Fight Mode (Block harmful automated traffic)'); 
                    $this->render_checkbox('ai_bots_block', 'Block AI Bots (Stops AI crawlers from fetching data)'); 
                    $this->render_checkbox('ddos_protection', 'DDoS Protection (Rate limit IPs to mitigate spikes)'); 
                    ?>
                    <tr valign="top">
                        <th scope="row">Blocked Countries (Geo-Blocking)</th>
                        <td>
                            <select name="asp_settings[blocked_countries][]" multiple="multiple" style="min-width: 250px; height: 200px;">
                                <?php foreach ($countries as $code => $name): ?>
                                    <option value="<?php echo esc_attr($code); ?>" <?php selected(in_array($code, $blocked_countries), true); ?>>
                                        <?php echo esc_html($name); ?> (<?php echo esc_html($code); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">Select countries to block completely. Hold CTRL (Windows) or CMD (Mac) to select multiple.</p>
                        </td>
                    </tr>
                </table>
                <p class="submit">
                    <input type="submit" name="asp_save_settings" id="submit" class="button button-primary" value="Save Changes">
                </p>
            </form>
        </div>
        <?php
    }
}
