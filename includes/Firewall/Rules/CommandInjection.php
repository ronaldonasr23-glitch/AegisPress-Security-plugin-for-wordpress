<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class CommandInjection extends Rule
{

    public function get_name()
    {
        return 'Command Injection';
    }

    public function check()
    {
        $patterns = [
            'system(',
            'exec(',
            'passthru(',
            'shell_exec(',
            'popen(',
            'proc_open(',
            'pcntl_exec(',
        ];

        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                foreach ($patterns as $pattern) {
                    if (stripos($value, $pattern) !== false) {
                        return true;
                    }
                }
            }
        }
        return false;
    }
}
