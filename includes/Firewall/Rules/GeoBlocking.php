<?php
namespace ASP\Firewall\Rules;

use ASP\Firewall\Rule;

class GeoBlocking extends Rule
{

    public function get_name()
    {
        return 'Geo-Blocking';
    }

    public function check()
    {
        // 1. Get blocked countries from settings
        $settings = get_option('asp_settings', []);
        $blocked_countries = isset($settings['blocked_countries']) && is_array($settings['blocked_countries']) ? $settings['blocked_countries'] : [];
        
        if (empty($blocked_countries)) {
            return false; // No countries are blocked
        }

        // 2. Identify visitor country code
        $country_code = $this->get_visitor_country();

        if (empty($country_code)) {
            return false; // Could not determine country
        }

        // 3. Check if the country is in the blocked list
        if (in_array(strtoupper($country_code), $blocked_countries)) {
            return true;
        }

        return false;
    }

    private function get_visitor_country()
    {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '127.0.0.1';

        // Fast path: Cloudflare header
        if (!empty($_SERVER['HTTP_CF_IPCOUNTRY']) && $_SERVER['HTTP_CF_IPCOUNTRY'] !== 'XX') {
            return strtoupper(sanitize_text_field(wp_unslash($_SERVER['HTTP_CF_IPCOUNTRY'])));
        }

        if ($ip === '127.0.0.1' || $ip === '::1') {
            return ''; // Localhost
        }

        // Slow path: ip-api.com lookup with caching
        $transient_key = 'asp_geo_' . md5($ip);
        $cached_country = get_transient($transient_key);

        if ($cached_country !== false) {
            return $cached_country; // Could be '' (empty string) if previous lookup failed
        }

        // Set a default empty to prevent repeated hammering if API fails or rate limits
        set_transient($transient_key, '', 3600); // Cache empty result for 1 hr

        // Make API request with a short timeout to prevent DDoS lockups
        $response = wp_remote_get("http://ip-api.com/json/{$ip}?fields=countryCode", [
            'timeout' => 2 // 2 seconds max
        ]);

        if (is_wp_error($response)) {
            return '';
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (!empty($data['countryCode'])) {
            $country = strtoupper($data['countryCode']);
            // Cache successful result for 30 days
            set_transient($transient_key, $country, 30 * DAY_IN_SECONDS);
            return $country;
        }

        return '';
    }
}
