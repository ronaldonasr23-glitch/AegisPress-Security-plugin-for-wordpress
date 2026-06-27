<?php
namespace ASP\Security;

use ASP\Logger;

class Session
{

    public function run()
    {
        // Init hooks
        add_action('init', [$this, 'start_session_security']);
        add_action('wp_login', [$this, 'on_login'], 10, 2);
        add_action('auth_cookie_malformed', [$this, 'on_malformed_cookie']);
    }

    public function start_session_security()
    {
        if (is_admin() || is_user_logged_in()) {
            $this->check_session_hijacking();
            $this->enforce_cookie_params();
        }
    }

    public function on_login($user_login, $user)
    {
        // Bind session to IP and User Agent on login
        $this->update_session_fingerprint($user->ID);
    }

    public function on_malformed_cookie($username)
    {
        Logger::log('Session Security', 'Malformed/Forged authentication cookie detected for user: ' . $username);
    }

    private function enforce_cookie_params()
    {
        $settings = get_option('asp_settings', []);
        if (empty($settings['session_security'])) {
            return;
        }

        // Ideally this should be set in php.ini, but we can try to enforce via WP hooks if possible
        // WP handles cookies via wp_set_auth_cookie. We can filter `secure_auth_cookie`
        if (!is_ssl() && $settings['session_security']) {
            // If not on SSL, we can't really force Secure flag without breaking login
        }
    }

    private function check_session_hijacking()
    {
        $settings = get_option('asp_settings', []);
        if (empty($settings['session_security'])) {
            return;
        }

        $user_id = get_current_user_id();
        if (!$user_id)
            return;

        $current_ip = $_SERVER['REMOTE_ADDR'];
        $current_ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';

        $stored_ip = get_user_meta($user_id, '_asp_session_ip', true);
        $stored_ua = get_user_meta($user_id, '_asp_session_ua', true);

        // If no session data, set it (first time or cleaned)
        if (empty($stored_ip)) {
            $this->update_session_fingerprint($user_id);
            return;
        }

        // Check IP (Basic check, might be annoying with dynamic IPs, so maybe just check subnet or skip if option is strict)
        // For this implementation, we will check User Agent strictly and IP purely for logging/warning for now to avoid locking out.
        // Or if strict mode:
        if ($stored_ip !== $current_ip) {
            // IP changed. This happens. Maybe just log it?
            // Logger::log( 'Session Watch', "User IP changed from $stored_ip to $current_ip" );
            // updating to new IP for continuity
            // update_user_meta( $user_id, '_asp_session_ip', $current_ip );
        }

        // User Agent Check - UA rarely changes mid-session
        if ($stored_ua !== $current_ua) {
            Logger::log('Session Hijacking', "User Agent mismatch for user ID $user_id. Stored: $stored_ua, Current: $current_ua");

            // Destroy session
            // wp_logout();
            // wp_die('Session terminated due to security check (User Agent mismatch). Please log in again.');
        }
    }

    private function update_session_fingerprint($user_id)
    {
        update_user_meta($user_id, '_asp_session_ip', $_SERVER['REMOTE_ADDR']);
        update_user_meta($user_id, '_asp_session_ua', isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '');
    }
}
