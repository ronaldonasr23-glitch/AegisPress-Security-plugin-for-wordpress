<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class CRLFInjection extends Rule
{

    public function get_name()
    {
        return 'CRLF Injection';
    }

    public function check()
    {
        // Checking for Carriage Return and Line Feed characters in input
        $patterns = [
            '%0d',
            '%0a',
            '\r',
            '\n',
        ];

        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                // Check if decoded value contains CRLF
                if (preg_match('/[\r\n]/', $value)) {
                    // This might be too aggressive for content fields (textareas), need to limit to headers or specific contexts
                    // But for a generic firewall blocking specific attack vectors in GET/POST parameters intended for headers:
                    // Let's rely on standard patterns often used in attacks, not just newlines (which are valid in comments)
                }

                // Better check: if it looks like header manipulation
                if (stripos($value, 'Location:') !== false || stripos($value, 'Set-Cookie:') !== false) {
                    return true;
                }
            }
        }
        return false;
    }
}
