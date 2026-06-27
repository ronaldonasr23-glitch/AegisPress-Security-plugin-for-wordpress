<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class SSTI extends Rule
{

    public function get_name()
    {
        return 'Template Injection (SSTI)';
    }

    public function check()
    {
        // Patterns for common template engines like Twig, Smarty, Jinja2 (often used in PHP or Python envs, relevant if plugin exposes them)
        // WordPress doesn't natively use these, but plugins might.
        $patterns = [
            '{{',
            '}}',
            '{%',
            '%}',
            '${', // EL
        ];

        // A bit aggressive, might need refinement
        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                // Check for double curly braces combined with specific keywords if needed, or just presence
                // For safety, let's look for expressions
                if (preg_match('/\{\{.*\}\}/', $value)) {
                    return true;
                }
                if (preg_match('/\$\{.+\}/', $value)) {
                    return true;
                }
            }
        }
        return false;
    }
}
