<?php
/**
 * Plugin Name: Advanced Security Plugin
 * Description: A comprehensive security plugin with dashboard, tracker, and injection protection.
 * Version: 1.0.0
 * Author: Antigravity
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define Plugin Constants
define( 'ASP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ASP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Autoloader (Simple implementation for this scale)
spl_autoload_register( function ( $class ) {
    $prefix = 'ASP\\';
    $base_dir = ASP_PLUGIN_DIR . 'includes/';

    $len = strlen( $prefix );
    if ( strncmp( $prefix, $class, $len ) !== 0 ) {
        return;
    }

    $relative_class = substr( $class, $len );
    $file = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

    if ( file_exists( $file ) ) {
        require $file;
    }
});

// Initialize the plugin
function asp_init_plugin() {
    $core = new \ASP\Core();
    $core->run();
}
add_action( 'plugins_loaded', 'asp_init_plugin' );

// Activation Hook for Database Creation
register_activation_hook( __FILE__, [ '\ASP\Logger', 'create_table' ] );
