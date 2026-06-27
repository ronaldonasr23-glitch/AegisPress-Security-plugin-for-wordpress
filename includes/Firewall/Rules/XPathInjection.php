<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class XPathInjection extends Rule
{

    public function get_name()
    {
        return 'XPath Injection';
    }

    public function check()
    {
        // XPath injection often involves manipulating predicates
        $patterns = [
            '\' or \'',
            '" or "',
            '\' and \'',
            '" and "',
            'count(/child::node())',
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
