<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class BotFightMode extends Rule
{

    public function get_name()
    {
        return 'Bot Fight Mode';
    }

    public function check()
    {
        // Ignore administrators
        if (function_exists('current_user_can') && current_user_can('manage_options')) {
            return false;
        }

        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? strtolower($_SERVER['HTTP_USER_AGENT']) : '';
        
        // Empty User Agent is suspicious for regular browser traffic
        if (empty($user_agent)) {
            return true;
        }

        // List of known bad bots, scrapers, headless browsers, automated tools
        $bad_bots = [
            'curl',
            'wget',
            'python-urllib',
            'python-requests',
            'libwww-perl',
            'java',
            'postmanruntime',
            'scrapy',
            'headlesschrome',
            'puppeteer',
            'selenium',
            'phantomjs',
        ];

        foreach ($bad_bots as $bot) {
            if (strpos($user_agent, $bot) !== false) {
                return true;
            }
        }

        return false;
    }
}
