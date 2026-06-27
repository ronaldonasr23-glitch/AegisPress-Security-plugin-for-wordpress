<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class AIBots extends Rule
{

    public function get_name()
    {
        return 'AI Bots';
    }

    public function check()
    {
        // Ignore administrators
        if (function_exists('current_user_can') && current_user_can('manage_options')) {
            return false;
        }

        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? strtolower($_SERVER['HTTP_USER_AGENT']) : '';

        // Known AI crawlers
        $ai_bots = [
            'gptbot',
            'chatgpt-user',
            'anthropic-ai',
            'claude-web',
            'claudebot',
            'google-extended',
            'ccbot',
            'omgilibot',
            'diffbot',
            'bytespider',
            'amazonbot',
            'cohere-ai',
            'perplexitybot'
        ];

        foreach ($ai_bots as $bot) {
            if (strpos($user_agent, $bot) !== false) {
                return true;
            }
        }

        return false;
    }
}
