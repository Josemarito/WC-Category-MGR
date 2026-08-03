<?php
/*
Plugin Name: WC Category Manager
Description: Professional WooCommerce Category Manager.
Version: 2.3.0-beta2
Author: Juicetic
*/
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Resolve autoloader path using WordPress helper to avoid path issues across environments
$autoloader = plugin_dir_path( __FILE__ ) . 'includes/Core/Autoloader.php';

if ( file_exists( $autoloader ) ) {
    require_once $autoloader;
    \WCCM\Core\Autoloader::register();
    $plugin = new \WCCM\Core\Plugin();
    $plugin->boot();
} else {
    // Fail gracefully with an admin notice and stop plugin bootstrap to avoid fatal errors
    add_action( 'admin_notices', function() use ( $autoloader ) {
        echo '<div class="notice notice-error"><p><strong>WC Category Manager:</strong> archivo de autoloader no encontrado en el plugin. Se buscó: '.esc_html( $autoloader ).'</p></div>';
    } );
    return;
}
