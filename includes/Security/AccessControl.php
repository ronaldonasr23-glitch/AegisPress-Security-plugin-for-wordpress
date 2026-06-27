<?php
namespace ASP\Security;

use ASP\Logger;

class AccessControl
{

    public function run()
    {
        // IDOR / Access Control Hardening
        // Disable file editor
        add_action('init', [$this, 'disable_file_editor']);

        // Forced Browsing Protection (Protect readme.html, license.txt, etc.)
        // This is usually done via .htaccess, but we can try to intercept specific requests if they pass through WP index.php
        // Note: Direct file access to .txt/.html often bypasses PHP if not configured in server.
        // But for things that DO hit WP, we can block.
        add_action('init', [$this, 'block_sensitive_files']);

        // Privilege Escalation Checks
        // Prevent users from editing others' posts if they shouldn't (basic WP check, but we can enforce strictness)
        // Ensure 'administrator' role is not added to other users easily? 
        // Monitor role changes.
        add_action('set_user_role', [$this, 'log_role_change'], 10, 3);
    }

    public function disable_file_editor()
    {
        $settings = get_option('asp_settings', []);
        if (isset($settings['disable_file_editor']) && $settings['disable_file_editor']) {
            if (!defined('DISALLOW_FILE_EDIT')) {
                define('DISALLOW_FILE_EDIT', true);
            }
        }
    }

    public function block_sensitive_files()
    {
        // If someone tries to access a file that shouldn't be public via WP (unlikely if server config is standard, but good for "soft" protection)
        $request_uri = $_SERVER['REQUEST_URI'];
        $blocked_files = ['readme.html', 'license.txt', 'wp-config-sample.php'];

        foreach ($blocked_files as $file) {
            if (stripos($request_uri, $file) !== false) {
                // Double check if it's hitting WP
                Logger::log('Forced Browsing Blocked', $file);
                wp_die('Access Denied.', 'Security Error', ['response' => 403]);
            }
        }
    }

    public function log_role_change($user_id, $role, $old_roles)
    {
        // Log privilege escalation attempts or changes
        $user = get_userdata($user_id);
        Logger::log('User Role Changed', ['user' => $user->user_login, 'new_role' => $role, 'old_roles' => $old_roles]);
    }
}
