<?php
namespace ASP\Admin;

class Menu
{

    public function run()
    {
        add_action('admin_menu', [$this, 'add_menu_pages']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_styles']);
    }

    public function add_menu_pages()
    {
        // Main Menu
        add_menu_page(
            'Security Dashboard',
            'Security',
            'manage_options',
            'asp-dashboard',
            [new Pages\Dashboard(), 'render'],
            'dashicons-shield',
            2
        );

        // Submenus
        add_submenu_page(
            'asp-dashboard',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'asp-dashboard',
            [new Pages\Dashboard(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'Injection Protection',
            'Injection',
            'manage_options',
            'asp-injection',
            [new Pages\Injection(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'XSS Protection',
            'XSS',
            'manage_options',
            'asp-xss',
            [new Pages\XSS(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'CSRF Protection',
            'CSRF',
            'manage_options',
            'asp-csrf',
            [new Pages\CSRF(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'Authentication',
            'Authentication',
            'manage_options',
            'asp-auth',
            [new Pages\Authentication(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'Access Control',
            'Access Control',
            'manage_options',
            'asp-access',
            [new Pages\AccessControl(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'Session Security',
            'Session Security',
            'manage_options',
            'asp-session',
            [new Pages\Session(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'File Uploads',
            'File Uploads',
            'manage_options',
            'asp-upload',
            [new Pages\FileUpload(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'SSRF Protection',
            'SSRF Protection',
            'manage_options',
            'asp-ssrf',
            [new Pages\SSRF(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'Security Scanner',
            'Scanner',
            'manage_options',
            'asp-scanner',
            [new Pages\Scanner(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'Auto Scanner',
            'Auto Scanner',
            'manage_options',
            'asp-auto-scanner',
            [new Pages\AutoScanner(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'Tracker & Logs',
            'Tracker',
            'manage_options',
            'asp-tracker',
            [new Pages\Tracker(), 'render']
        );

        add_submenu_page(
            'asp-dashboard',
            'Bot Protection',
            'Bot & DDoS',
            'manage_options',
            'asp-bot-protection',
            [new Pages\BotProtection(), 'render']
        );
    }

    public function enqueue_styles()
    {
        wp_enqueue_style('asp-admin-css', ASP_PLUGIN_URL . 'assets/css/admin.css');
    }
}
