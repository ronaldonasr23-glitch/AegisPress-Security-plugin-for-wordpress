<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class XMLInjection extends Rule
{

    public function get_name()
    {
        return 'XML Injection';
    }

    public function check()
    {
        $patterns = [
            '<!ENTITY',
            '<!DOCTYPE',
            'SYSTEM',
            'PUBLIC',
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
