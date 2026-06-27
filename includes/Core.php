<?php
namespace ASP;

class Core
{

    public function run()
    {
        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_ajax_hooks();
        $this->define_cron_hooks();
        $this->init_firewall();
    }

    private function define_cron_hooks()
    {
        add_action('asp_daily_auto_scan', [$this, 'run_daily_auto_scan']);

        // Check schedule on init
        add_action('init', [$this, 'check_cron_schedule']);
    }

    public function check_cron_schedule()
    {
        $settings = get_option('asp_settings', []);
        $enabled = !empty($settings['auto_scan_enabled']);
        $timestamp = wp_next_scheduled('asp_daily_auto_scan');

        if ($enabled && !$timestamp) {
            wp_schedule_event(time(), 'daily', 'asp_daily_auto_scan');
        } elseif (!$enabled && $timestamp) {
            wp_unschedule_event($timestamp, 'asp_daily_auto_scan');
        }
    }

    public function run_daily_auto_scan()
    {
        $pilot = new Scanner\AutoPilot();
        $pilot->run_daily_scan();
    }

    private function define_ajax_hooks()
    {
        add_action('wp_ajax_asp_run_scan_check', [$this, 'ajax_run_scan_check']);
        add_action('wp_ajax_asp_scanner_repair', [$this, 'ajax_scanner_repair']);
        add_action('wp_ajax_asp_run_auto_scan', [$this, 'ajax_run_auto_scan']);
    }

    public function ajax_run_auto_scan()
    {
        check_ajax_referer('asp_scanner_nonce', '_nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $pilot = new Scanner\AutoPilot();
        $pilot->run_daily_scan();

        wp_send_json_success(['message' => 'Auto Scan Completed. Check logs.']);
    }

    public function ajax_run_scan_check()
    {
        check_ajax_referer('asp_scanner_nonce', '_nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $check = sanitize_text_field($_POST['check']);
        $scanner = new Scanner\Scanner();
        $result = $scanner->run_check($check);

        wp_send_json_success($result);
    }

    public function ajax_scanner_repair()
    {
        check_ajax_referer('asp_scanner_nonce', '_nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $check = sanitize_text_field($_POST['check']);
        $scanner = new Scanner\Scanner();
        $result = $scanner->repair($check);

        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }

    private function load_dependencies()
    {
        // Dependencies are autoloaded via spl_autoload_register in main file
    }

    private function define_admin_hooks()
    {
        if (is_admin()) {
            $admin = new Admin\Menu();
            $admin->run();
        }
    }

    private function init_firewall()
    {
        // Initialize Firewall only if not in admin or if needed for specific checks
        // For now, we run it always on frontend, but maybe skip some admin pages
        if (!is_admin() || (defined('DOING_AJAX') && DOING_AJAX)) {
            $firewall = new Firewall\Firewall();
            $firewall->run();
        }

        // Initialize other security modules (run always or based on their specific hooks)
        $csrf = new Security\CSRF();
        $csrf->run();

        $auth = new Security\Authentication();
        $auth->run();

        $access = new Security\AccessControl();
        $access->run();

        // New Modules
        $session = new Security\Session();
        $session->run();

        $upload = new Security\FileUpload();
        $upload->run();

        $ssrf = new Security\SSRF();
        $ssrf->run();
    }
}
