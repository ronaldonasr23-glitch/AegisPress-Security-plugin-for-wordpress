<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class XSS extends Rule
{

    public function get_name()
    {
        return 'XSS Protection';
    }

    public function check()
    {
        // Comprehensive XSS patterns
        $patterns = [
            // Basic Script Tags
            '<script',
            'javascript:',
            'vbscript:',
            'data:text/html',

            // Event Handlers
            'onload=',
            'onerror=',
            'onclick=',
            'onmouseover=',
            'onfocus=',
            'onblur=',
            'onchange=',
            'onsubmit=',
            'onreset=',
            'onselect=',
            'onkeydown=',
            'onkeypress=',
            'onkeyup=',

            // HTML Tags often used for XSS
            '<iframe>',
            '<object>',
            '<embed>',
            '<applet>',
            '<meta>',
            '<link>',
            '<style>',
            '<form>',
            '<input>',
            '<body>',

            // DOM-Based / Blind XSS specific
            'document.cookie',
            'document.write',
            'window.location',
            'eval(',
            'setTimeout(',
            'setInterval(',

            // XSS Polyglots (simplified)
            'javascript://%250A',
            'alert(',
            'prompt(',
            'confirm(',
        ];

        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                // Decode potentially obfuscated payloads
                $decoded = urldecode($value);

                foreach ($patterns as $pattern) {
                    if (stripos($value, $pattern) !== false || stripos($decoded, $pattern) !== false) {
                        // Check for specific false positive scenarios here if needed
                        return true;
                    }
                }

                // Regex for more complex patterns (e.g., <img src=x onerror=...> )
                if (preg_match('/<[a-z][\s\S]*>/i', $value)) {
                    // This is very aggressive for a general firewall as it blocks HTML. 
                    // For a security plugin, we might want to be strict or only block specific dangerous attributes (captured above).
                    // Let's rely on specific tags/attributes above to avoid locking out legitimate HTML editors too much,
                    // unless we know the context. For now, sticking to the list above is safer for compatibility.
                }
            }
        }
        return false;
    }
}
