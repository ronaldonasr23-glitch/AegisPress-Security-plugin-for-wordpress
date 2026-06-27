<?php
namespace ASP\Scanner;

class Scanner
{

    public function get_checks()
    {
        return [
            'modules_enabled' => 'Protection Modules Status',
            'file_editor' => 'File Editor Hardening',
            'debug_mode' => 'Debug Mode Status',
            'db_prefix' => 'Database Prefix Check',
            'admin_user' => 'Admin User Check',
            'xmlrpc_status' => 'XML-RPC Status',
            'sensitive_files' => 'Sensitive Files Exposure',
            'session_config' => 'Session Security Config',
            'upload_config' => 'Upload Security Config',
            'ssl_status' => 'SSL/TLS Status',
            'directory_listing' => 'Directory Listing Status',
            'display_errors' => 'Display Errors Status',
        ];
    }

    public function run_check($check)
    {
        switch ($check) {
            case 'modules_enabled':
                return $this->check_modules_enabled();
            case 'file_editor':
                return $this->check_file_editor();
            case 'debug_mode':
                return $this->check_debug_mode();
            case 'db_prefix':
                return $this->check_db_prefix();
            case 'admin_user':
                return $this->check_admin_user();
            case 'xmlrpc_status':
                return $this->check_xmlrpc_status();
            case 'sensitive_files':
                return $this->check_sensitive_files();
            case 'session_config':
                return $this->check_session_config();
            case 'upload_config':
                return $this->check_upload_config();
            case 'ssl_status':
                return $this->check_ssl_status();
            case 'directory_listing':
                return $this->check_directory_listing();
            case 'display_errors':
                return $this->check_display_errors();
            default:
                return ['status' => 'error', 'message' => 'Unknown check.'];
        }
    }

    public function repair($check)
    {
        switch ($check) {
            case 'modules_enabled':
                return $this->repair_modules_enabled();
            case 'xmlrpc_status':
                return $this->repair_xmlrpc_status();
            case 'sensitive_files':
                return $this->repair_sensitive_files();
            case 'session_config':
                return $this->repair_session_config();
            case 'upload_config':
                return $this->repair_upload_config();
            case 'directory_listing':
                return $this->repair_directory_listing();
            default:
                return ['success' => false, 'message' => 'Automatic repair not available for this check.'];
        }
    }

    private function check_modules_enabled()
    {
        $settings = get_option('asp_settings', []);
        $critical = ['sql_injection', 'html_injection', 'csrf_protection', 'brute_force_protection'];
        $missing = [];

        foreach ($critical as $key) {
            if (empty($settings[$key])) {
                $missing[] = $key;
            }
        }

        if (empty($missing)) {
            return ['status' => 'pass', 'message' => 'All critical protection modules are enabled.', 'can_repair' => false];
        } else {
            return [
                'status' => 'fail',
                'message' => 'Critical modules disabled: ' . implode(', ', $missing),
                'description' => 'These modules protect against common attacks like SQL Injection and XSS. They should be enabled.',
                'evidence' => 'Disabled settings: ' . implode(', ', $missing),
                'can_repair' => true
            ];
        }
    }

    private function repair_modules_enabled()
    {
        $settings = get_option('asp_settings', []);
        $critical = ['sql_injection', 'html_injection', 'csrf_protection', 'brute_force_protection'];
        foreach ($critical as $key) {
            $settings[$key] = 1;
        }
        update_option('asp_settings', $settings);
        return ['success' => true, 'message' => 'Modules enabled successfully.'];
    }

    private function check_file_editor()
    {
        if (defined('DISALLOW_FILE_EDIT') && DISALLOW_FILE_EDIT) {
            return ['status' => 'pass', 'message' => 'File Editor is disabled (Good).', 'can_repair' => false];
        }
        return [
            'status' => 'warning',
            'message' => 'File Editor is enabled.',
            'description' => 'The built-in file editor allows admins to edit PHP files. If an attacker gains admin access, they can use this to execute code. Disabling it hardens the site.',
            'evidence' => 'Constant DISALLOW_FILE_EDIT is false or undefined.',
            'can_repair' => false
        ];
    }

    private function check_debug_mode()
    {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            return [
                'status' => 'warning',
                'message' => 'WP_DEBUG is enabled.',
                'description' => 'Debug mode may display sensitive error messages to visitors. It should be disabled on production sites.',
                'evidence' => 'Constant WP_DEBUG is true.',
                'can_repair' => false
            ];
        }
        return ['status' => 'pass', 'message' => 'WP_DEBUG is disabled.', 'can_repair' => false];
    }

    private function check_db_prefix()
    {
        global $wpdb;
        if ($wpdb->prefix === 'wp_') {
            return [
                'status' => 'warning',
                'message' => 'Using default database prefix "wp_".',
                'description' => 'Using the default "wp_" prefix makes it easier for attackers to guess your table names in SQL injection attacks.',
                'evidence' => 'Current prefix: ' . $wpdb->prefix,
                'can_repair' => false
            ];
        }
        return ['status' => 'pass', 'message' => 'Using custom database prefix.', 'can_repair' => false];
    }

    private function check_admin_user()
    {
        if (username_exists('admin')) {
            return [
                'status' => 'fail',
                'message' => 'User "admin" exists.',
                'description' => 'The username "admin" is the default and is a common target for brute force attacks. Create a new admin user and delete this one.',
                'evidence' => 'Username "admin" found in users table.',
                'can_repair' => false
            ];
        }
        return ['status' => 'pass', 'message' => 'User "admin" not found.', 'can_repair' => false];
    }

    private function check_xmlrpc_status()
    {
        $settings = get_option('asp_settings', []);
        if (!empty($settings['disable_xmlrpc'])) {
            return ['status' => 'pass', 'message' => 'XML-RPC is disabled by plugin.', 'can_repair' => false];
        }
        return [
            'status' => 'warning',
            'message' => 'XML-RPC might be enabled (Module disabled).',
            'description' => 'XML-RPC is a common vector for brute force and DDoS attacks. If you do not use Jetpack or the mobile app, disable it.',
            'evidence' => 'Setting disable_xmlrpc is off.',
            'can_repair' => true
        ];
    }

    private function repair_xmlrpc_status()
    {
        $settings = get_option('asp_settings', []);
        $settings['disable_xmlrpc'] = 1;
        update_option('asp_settings', $settings);
        return ['success' => true, 'message' => 'XML-RPC disabled successfully.'];
    }

    private function check_sensitive_files()
    {
        $files = ['readme.html', 'license.txt', 'wp-config-sample.php', '.env', '.git/HEAD', '.bak'];
        $found = [];
        foreach ($files as $file) {
            if (file_exists(ABSPATH . $file)) {
                $found[] = $file;
            }
        }

        if (!empty($found)) {
            return [
                'status' => 'warning',
                'message' => 'Sensitive files found: ' . implode(', ', $found),
                'description' => 'These files reveal your WordPress version or environment config. They should be deleted.',
                'evidence' => 'Files found: ' . implode(', ', $found),
                'can_repair' => true
            ];
        }
        return ['status' => 'pass', 'message' => 'No sensitive files found.', 'can_repair' => false];
    }

    private function repair_sensitive_files()
    {
        $files = ['readme.html', 'license.txt', 'wp-config-sample.php']; // limit auto-delete to safe ones
        $deleted = [];
        foreach ($files as $file) {
            if (file_exists(ABSPATH . $file)) {
                @unlink(ABSPATH . $file);
                $deleted[] = $file;
            }
        }
        return ['success' => true, 'message' => 'Deleted: ' . implode(', ', $deleted)];
    }

    private function check_session_config()
    {
        $settings = get_option('asp_settings', []);
        if (!empty($settings['session_security'])) {
            return ['status' => 'pass', 'message' => 'Session Security is enabled.', 'can_repair' => false];
        }
        return [
            'status' => 'warning',
            'message' => 'Session Security is disabled.',
            'description' => 'Session Security binds user sessions to their IP and User Agent, preventing session hijacking.',
            'evidence' => 'Setting session_security is off.',
            'can_repair' => true
        ];
    }

    private function repair_session_config()
    {
        $settings = get_option('asp_settings', []);
        $settings['session_security'] = 1;
        update_option('asp_settings', $settings);
        return ['success' => true, 'message' => 'Session Security enabled successfully.'];
    }

    private function check_upload_config()
    {
        $settings = get_option('asp_settings', []);
        if (!empty($settings['upload_security'])) {
            return ['status' => 'pass', 'message' => 'Upload Security is enabled.', 'can_repair' => false];
        }
        return [
            'status' => 'warning',
            'message' => 'Upload Security is disabled.',
            'description' => 'Upload Security blocks malicious files (php, exe) and validates MIME types to prevent RCE via uploads.',
            'evidence' => 'Setting upload_security is off.',
            'can_repair' => true
        ];
    }

    private function repair_upload_config()
    {
        $settings = get_option('asp_settings', []);
        $settings['upload_security'] = 1;
        update_option('asp_settings', $settings);
        return ['success' => true, 'message' => 'Upload Security enabled successfully.'];
    }

    private function check_ssl_status()
    {
        if (is_ssl()) {
            return ['status' => 'pass', 'message' => 'SSL is enabled.', 'can_repair' => false];
        }
        return [
            'status' => 'fail',
            'message' => 'SSL is not enabled.',
            'description' => 'Your site is serving content over HTTP. This allows attackers to intercept passwords and cookies. Get a certificate via Let\'s Encrypt.',
            'evidence' => 'is_ssl() returned false.',
            'can_repair' => false
        ];
    }

    private function check_directory_listing()
    {
        $htaccess_path = ABSPATH . '.htaccess';
        $content = '';
        if (file_exists($htaccess_path)) {
            $content = file_get_contents($htaccess_path);
        }

        if (strpos($content, 'Options -Indexes') === false && strpos($content, 'Options All -Indexes') === false) {
            return [
                'status' => 'warning',
                'message' => 'Directory Listing might be enabled.',
                'description' => 'Directory listing allows visitors to see a list of files in your directories if no index file exists. We recommend adding "Options -Indexes" to your .htaccess file.',
                'evidence' => '.htaccess does not contain "Options -Indexes".',
                'can_repair' => true
            ];
        }

        return ['status' => 'pass', 'message' => 'Directory Listing is disabled via .htaccess.', 'can_repair' => false];
    }

    private function repair_directory_listing()
    {
        $htaccess_path = ABSPATH . '.htaccess';
        $rule = "\n# Disable Directory Listing\nOptions -Indexes\n";

        if (file_exists($htaccess_path)) {
            $content = file_get_contents($htaccess_path);
            if (strpos($content, 'Options -Indexes') === false) {
                file_put_contents($htaccess_path, $content . $rule);
                return ['success' => true, 'message' => 'Added "Options -Indexes" to .htaccess.'];
            }
        } else {
            file_put_contents($htaccess_path, $rule);
            return ['success' => true, 'message' => 'Created .htaccess with "Options -Indexes".'];
        }

        return ['success' => true, 'message' => 'Directory listing already disabled.'];
    }

    private function check_display_errors()
    {
        if (ini_get('display_errors')) {
            return [
                'status' => 'fail',
                'message' => 'PHP Display Errors is enabled.',
                'description' => 'PHP errors are being printed to the screen. This leaks full path information to attackers.',
                'evidence' => 'ini_get("display_errors") is true.',
                'can_repair' => false
            ];
        }
        return ['status' => 'pass', 'message' => 'PHP Display Errors is disabled.', 'can_repair' => false];
    }
}
