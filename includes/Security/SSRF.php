<?php
namespace ASP\Security;

use ASP\Logger;

class SSRF
{

    public function run()
    {
        // Hook into WP HTTP API
        add_filter('pre_http_request', [$this, 'check_ssrf'], 10, 3);
    }

    public function check_ssrf($preempt, $args, $url)
    {
        $settings = get_option('asp_settings', []);
        if (empty($settings['ssrf_protection'])) {
            return $preempt;
        }

        // Allow whitelist 
        // if ( strpos( $url, 'api.wordpress.org' ) !== false ) return $preempt;

        $parsed = parse_url($url);
        if (!isset($parsed['host'])) {
            return $preempt;
        }

        $host = $parsed['host'];

        // Resolve hostname to IP
        // Use gethostbynamel to get all IPs
        $ips = gethostbynamel($host);

        if (!$ips) {
            // Could not resolve, might be local or invalid. 
            // If we can't resolve, maybe unsafe? Or maybe just let it fail naturally.
            return $preempt;
        }

        foreach ($ips as $ip) {
            if ($this->is_private_ip($ip)) {
                Logger::log('SSRF Block', "Blocked request to private IP $ip ($host)");
                return new \WP_Error('ssrf_block', 'Security: Request blocked due to SSRF protection (Private IP access).');
            }
        }

        return $preempt;
    }

    private function is_private_ip($ip)
    {
        // FILTER_VALIDATE_IP with FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            // It is private or reserved
            return true;
        }

        // Additional checks for specific loopbacks or 0.0.0.0 if not covered
        if ($ip === '127.0.0.1' || $ip === '0.0.0.0' || strpos($ip, '127.') === 0 || $ip === '::1') {
            return true;
        }

        return false;
    }
}
