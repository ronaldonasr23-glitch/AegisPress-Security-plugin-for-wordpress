<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class LDAPInjection extends Rule
{

    public function get_name()
    {
        return 'LDAP Injection';
    }

    public function check()
    {
        // LDAP filters use parentheses and logical operators
        $patterns = [
            '^*',
            ')(&',
            ')(|',
            ')(',
        ];

        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                foreach ($patterns as $pattern) {
                    // Check specifically for these destructive patterns
                    if (strpos($value, $pattern) !== false) {
                        return true;
                    }
                }
            }
        }
        return false;
    }
}
