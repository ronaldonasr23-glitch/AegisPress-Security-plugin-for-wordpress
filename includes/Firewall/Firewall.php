<?php
namespace ASP\Firewall;

use ASP\Logger;

class Firewall
{

    private $rules = [];

    public function __construct()
    {
        // Load enabled rules from settings (later)
        // For now, load all
        $this->rules = [
            new Rules\SQLInjection(),
            new Rules\NoSQLInjection(),
            new Rules\CommandInjection(),
            new Rules\LDAPInjection(),
            new Rules\XSS(), // Replaces HTMLInjection
            new Rules\SSTI(),
            new Rules\XMLInjection(),
            new Rules\XPathInjection(),
            new Rules\CRLFInjection(),
            new Rules\BotFightMode(),
            new Rules\AIBots(),
            new Rules\DDoSProtection(),
            new Rules\GeoBlocking(),
        ];
    }

    public function run()
    {
        $settings = get_option('asp_settings', []);
        
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? strtolower($_SERVER['HTTP_USER_AGENT']) : '';
        $social_bots = [
            'facebookexternalhit',
            'whatsapp',
            'twitterbot',
            'linkedinbot',
            'telegrambot',
            'pinterest',
            'slackbot',
            'discordbot',
            'viber'
        ];
        
        $is_social_bot = false;
        foreach ($social_bots as $bot) {
            if (strpos($user_agent, $bot) !== false) {
                $is_social_bot = true;
                break;
            }
        }

        foreach ($this->rules as $rule) {
            $rule_key = $this->get_rule_key($rule);
            
            // Allow social media bots to fetch link previews by bypassing specific traffic rules
            if ($is_social_bot && in_array($rule_key, ['bot_fight_mode', 'ai_bots_block', 'ddos_protection', 'blocked_countries'])) {
                continue;
            }

            // Default to enabled if settings are empty (fresh install) or if key is set
            // For GeoBlocking, we specifically run it if blocked_countries is an array with items
            if ($rule_key === 'blocked_countries') {
                if (!empty($settings['blocked_countries']) && is_array($settings['blocked_countries'])) {
                    if ($rule->check()) {
                        $this->block_request($rule->get_name());
                    }
                }
            } else if (empty($settings) || isset($settings[$rule_key])) {
                if ($rule->check()) {
                    $this->block_request($rule->get_name());
                }
            }
        }
    }

    private function get_rule_key($rule)
    {
        $class = (new \ReflectionClass($rule))->getShortName();
        switch ($class) {
            case 'SQLInjection':
                return 'sql_injection';
            case 'NoSQLInjection':
                return 'nosql_injection';
            case 'CommandInjection':
                return 'command_injection';
            case 'LDAPInjection':
                return 'ldap_injection';
            case 'XSS':
            case 'HTMLInjection': // Backward compatibility
                return 'html_injection'; // Use same setting key for simplicity, or migrate to 'xss_protection'
            case 'SSTI':
                return 'ssti';
            case 'XMLInjection':
                return 'xml_injection';
            case 'XPathInjection':
                return 'xpath_injection';
            case 'CRLFInjection':
                return 'crlf_injection';
            case 'BotFightMode':
                return 'bot_fight_mode';
            case 'AIBots':
                return 'ai_bots_block';
            case 'DDoSProtection':
                return 'ddos_protection';
            case 'GeoBlocking':
                return 'blocked_countries';
            default:
                return strtolower($class);
        }
    }

    private function block_request($attack_type)
    {
        Logger::log($attack_type, $_REQUEST);
        wp_die('Security Check Failed: ' . esc_html($attack_type), 'Security Violation', array('response' => 403));
        exit;
    }
}
