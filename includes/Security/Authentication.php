<?php
namespace ASP\Security;

use ASP\Logger;

class Authentication
{

    public function run()
    {
        // Brute Force Protection
        add_filter('authenticate', [$this, 'check_login_attempts'], 30, 3);
        add_action('wp_login_failed', [$this, 'log_failed_attempt']);

        // Block User Enumeration
        add_action('init', [$this, 'block_user_enumeration']);

        // Disable XML-RPC
        add_filter('xmlrpc_enabled', [$this, 'disable_xmlrpc']);

        // Session Fixation
        add_action('wp_login', [$this, 'rotate_session_id']);
    }

    public function check_login_attempts($user, $username, $password)
    {
        $settings = get_option('asp_settings', []);
        if (isset($settings['brute_force_protection']) && $settings['brute_force_protection']) {
            $ip = $_SERVER['REMOTE_ADDR'];
            $transient_name = 'asp_login_attempts_' . md5($ip);
            $attempts = get_transient($transient_name);

            if ($attempts && $attempts >= 5) {
                Logger::log('Brute Force Blocked', ['ip' => $ip, 'user' => $username]);
                // Return error
                return new \WP_Error('too_many_attempts', 'Too many failed login attempts. Please try again later.');
            }
        }
        return $user;
    }

    public function log_failed_attempt($username)
    {
        $settings = get_option('asp_settings', []);
        if (isset($settings['brute_force_protection']) && $settings['brute_force_protection']) {
            $ip = $_SERVER['REMOTE_ADDR'];
            $transient_name = 'asp_login_attempts_' . md5($ip);
            $attempts = get_transient($transient_name) ?: 0;

            set_transient($transient_name, $attempts + 1, 15 * MINUTE_IN_SECONDS); // Lockout for 15 mins

            Logger::log('Failed Login', ['user' => $username, 'ip' => $ip]);
        }
    }

    public function block_user_enumeration()
    {
        $settings = get_option('asp_settings', []);
        if (isset($settings['user_enum_protection']) && $settings['user_enum_protection']) {
            if (!is_admin() && isset($_SERVER['QUERY_STRING']) && preg_match('/author=([0-9]*)/i', $_SERVER['QUERY_STRING'])) {
                Logger::log('User Enumeration Blocked', $_SERVER['REQUEST_URI']);
                wp_die('User enumeration is disabled.', 'Security Warning', ['response' => 403]);
            }

            // Also block REST API user endpoints if needed
            // add_filter( 'rest_endpoints', ... );
        }
    }

    public function disable_xmlrpc($enabled)
    {
        $settings = get_option('asp_settings', []);
        if (isset($settings['disable_xmlrpc']) && $settings['disable_xmlrpc']) {
            return false;
        }
        return $enabled;
    }

    public function rotate_session_id($user_login)
    {
        // WP checks this, but explicit session regeneration is good
        // wp_destroy_current_session();
        // wp_set_auth_cookie( ... );
        // Actually WP does this automatically on login.
    }
}
