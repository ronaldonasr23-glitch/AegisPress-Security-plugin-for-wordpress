<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class NoSQLInjection extends Rule
{

    public function get_name()
    {
        return 'NoSQL Injection';
    }

    public function check()
    {
        // NoSQL often uses operators like $ne, $gt, $where in JSON or query strings
        $patterns = [
            '$ne',
            '$gt',
            '$lt',
            '$where',
            '$exists',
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
