<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class HTMLInjection extends Rule
{

    public function get_name()
    {
        return 'HTML Injection / XSS';
    }

    public function check()
    {
        // Basic XSS patterns
        $patterns = [
            '<script',
            'javascript:',
            'vbscript:',
            'onload=',
            'onerror=',
            'onclick=',
            'onmouseover=',
            '<iframe>',
            '<object>',
            '<embed>',
        ];

        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                foreach ($patterns as $pattern) {
                    if (stripos($value, $pattern) !== false) {
                        // Check if it looks like a tag or script protocol
                        return true;
                    }
                }
            }
        }
        return false;
    }
}
