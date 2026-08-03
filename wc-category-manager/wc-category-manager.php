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
$base_path = plugin_dir_path( __FILE__ );
$autoloader = $base_path . 'includes/Core/Autoloader.php';

// If the plugin was accidentally nested inside a parent folder (from ZIP extraction),
// search one level deep for the includes/Core/Autoloader.php file as a fallback.
if ( ! file_exists( $autoloader ) ) {
    $dirs = glob( $base_path . '*', GLOB_ONLYDIR );
    if ( $dirs && is_array( $dirs ) ) {
        foreach ( $dirs as $d ) {
            $candidate = trailingslashit( $d ) . 'includes' . DIRECTORY_SEPARATOR . 'Core' . DIRECTORY_SEPARATOR . 'Autoloader.php';
            if ( file_exists( $candidate ) ) {
                $autoloader = $candidate;
                break;
            }
        }
    }
}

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
