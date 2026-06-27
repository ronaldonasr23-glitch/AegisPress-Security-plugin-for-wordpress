<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class DDoSProtection extends Rule
{

    public function get_name()
    {
        return 'DDoS Protection';
    }

    public function check()
    {
        // Ignore administrators
        if (function_exists('current_user_can') && current_user_can('manage_options')) {
            return false;
        }

        $ip = $this->get_visitor_ip();
        
        // 1. Check if IP is already locked out (30-minute ban)
        $lockout_transient = 'asp_ddos_lock_' . md5($ip);
        if (get_transient($lockout_transient)) {
            return true;
        }

        // 2. Track requests per minute
        $transient_name = 'asp_ddos_' . md5($ip);
        $requests = get_transient($transient_name);
        
        if ($requests === false) {
            $requests = 1;
            // Set transient for 1 minute (60 seconds)
            set_transient($transient_name, $requests, 60);
        } else {
            $requests++;
            set_transient($transient_name, $requests, 60);
        }

        // 3. Apply limit: 400 requests per minute
        if ($requests > 400) {
            // Ban the IP for 30 minutes (1800 seconds)
            set_transient($lockout_transient, true, 1800);
            return true;
        }

        return false;
    }

    private function get_visitor_ip()
    {
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            return sanitize_text_field(wp_unslash($_SERVER['HTTP_CF_CONNECTING_IP']));
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', sanitize_text_field(wp_unslash($_SERVER['HTTP_X_FORWARDED_FOR'])));
            return trim($ips[0]);
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return sanitize_text_field(wp_unslash($_SERVER['HTTP_CLIENT_IP']));
        } else {
            return isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '127.0.0.1';
        }
    }
}
