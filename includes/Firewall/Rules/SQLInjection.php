<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class SQLInjection extends Rule
{

    public function get_name()
    {
        return 'SQL Injection';
    }

    public function check()
    {
        $patterns = [
            'union select',
            'union all select',
            'information_schema',
            'load_file',
            'into outfile',
            '/**/',
            // Basic heuristic patterns, to be expanded
            '/(\%27)|(\')|(\-\-)|(\%23)|(#)/ix',
            '/(\%22)|(\")|(\%3D)|(=)/ix',
            '/(\%3B)|(;)/ix',
        ];

        // Simplified check: iterating over $_REQUEST
        // In a real scenario, this needs to be more robust and specific to avoid false positives
        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                foreach ($patterns as $pattern) {
                    if (stripos($value, $pattern) !== false) {
                        // Very basic check, needs refinement for production
                        // return true; 
                        // For now, let's just check for 'UNION SELECT' explicitly to avoid false positives on normal text
                        if (stripos($value, 'UNION SELECT') !== false)
                            return true;
                    }
                }
            }
        }
        return false;
    }
}
