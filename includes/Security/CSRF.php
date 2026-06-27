<?php
namespace ASP\Security;

use ASP\Logger;

class CSRF
{

    public function run()
    {
        // Generic Referer Check on POST
        add_action('init', [$this, 'check_referer']);

        // Login CSRF
        add_action('login_form', [$this, 'add_login_csrf_field']);
        add_filter('authenticate', [$this, 'check_login_csrf'], 20, 3);

        // Logout CSRF (WordPress handles this with nonces usually, but we can enforce)
        // add_action( 'check_admin_referer', ... ); // WP already checks nonces for logout
    }

    public function check_referer()
    {
        // Only check POST requests and generic CSRF setting enabled
        // Also skip if it's a payment gateway callback or known external hook if needed
        if (defined('DOING_CRON') && DOING_CRON) {
            return;
        }
        if (defined('XMLRPC_REQUEST') && XMLRPC_REQUEST) {
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !is_admin()) {
            $settings = get_option('asp_settings', []);
            if (isset($settings['csrf_protection']) && $settings['csrf_protection']) {
                if (!isset($_SERVER['HTTP_REFERER']) || strpos($_SERVER['HTTP_REFERER'], home_url()) === false) {
                    // Check Origin header as fallback
                    if (!isset($_SERVER['HTTP_ORIGIN']) || strpos($_SERVER['HTTP_ORIGIN'], home_url()) === false) {
                        Logger::log('CSRF Attempt', 'Missing or invalid Referer/Origin');
                        wp_die('CSRF Verification Failed. Origin mis-match.', 'Security Error', ['response' => 403]);
                    }
                }
            }
        }
    }

    public function add_login_csrf_field()
    {
        // Add a nonce field to login form
        wp_nonce_field('asp_login_csrf', 'asp_login_nonce');
    }

    public function check_login_csrf($user, $username, $password)
    {
        // Ignore administrators to prevent background admin actions from being blocked
        if ($username) {
            $user_obj = get_user_by('login', $username);
            if ($user_obj && $user_obj instanceof \WP_User && $user_obj->has_cap('manage_options')) {
                return $user;
            }
        }

        if (isset($_POST['asp_login_nonce'])) {
            if (!wp_verify_nonce($_POST['asp_login_nonce'], 'asp_login_csrf')) {
                Logger::log('Login CSRF', ['user' => $username]);
                wp_die('Login CSRF check failed.');
            }
        } else {
            // If field is missing, it might be a direct POST login attempt (brute force or CSRF)
            // However, some plugins or XML-RPC might bypass formatting. 
            // We should check setting.
            $settings = get_option('asp_settings', []);
            if (isset($settings['login_csrf_protection']) && $settings['login_csrf_protection']) {
                // Only enforce if we are sure it came from our form? 
                // If it's a standard WP login post, we define it should have the nonce.
                if (isset($_POST['log']) && isset($_POST['pwd'])) {
                    Logger::log('Login CSRF', 'Missing Nonce');
                    wp_die('Login CSRF check failed. Missing token.');
                }
            }
        }
        return $user;
    }
}
