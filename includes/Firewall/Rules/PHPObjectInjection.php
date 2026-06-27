<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class PHPObjectInjection extends Rule
{

    public function get_name()
    {
        return 'PHP Object Injection';
    }

    public function check($request_data)
    {
        // Look for serialized objects "O:digit:"
        // O:8:"stdClass":0:{}
        $patterns = [
            '/(O|C):[0-9]+:/i',
            '/O:[0-9]+:"/i',
        ];

        foreach ($request_data as $key => $value) {
            if (is_array($value)) {
                if ($this->check($value))
                    return true;
                continue;
            }

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $value)) {
                    // It looks like a serialized object. 
                    // To be safe, we only block if it looks suspicious or if we just block all external serialization.
                    // Blocking all "O:N:" is usually safe for GET/POST inputs as legitimate serialization rarely happens there directly.
                    // Exceptions: Some plugins might use it.
                    return true;
                }
            }
        }
        return false;
    }
}
