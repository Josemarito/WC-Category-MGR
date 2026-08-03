<?php
/*
Plugin Name: WC Category Manager
Description: Professional WooCommerce Category Manager.
Version: 2.3.0-beta8
Author: Juicetic
*/
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Robust resolve autoloader: try canonical path, then search recursively for includes/Core/Autoloader.php
$base_path = plugin_dir_path( __FILE__ );
$autoloader_rel = 'includes/Core/Autoloader.php';
$autoloader = $base_path . $autoloader_rel;

if ( ! file_exists( $autoloader ) ) {
    // Recursive search up to the plugin directory to handle nested zip structures
    $found = null;
    try {
        $it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $base_path, FilesystemIterator::SKIP_DOTS ) );
        foreach ( $it as $file ) {
            if ( $file->isFile() ) {
                $path = str_replace( '\\', '/', $file->getPathname() );
                if ( substr( $path, - strlen( $autoloader_rel ) ) === str_replace( '\\', '/', $autoloader_rel ) ) {
                    $found = $file->getPathname();
                    break;
                }
            }
        }
    } catch ( Exception $e ) {
        $found = null;
    }

    if ( $found ) {
        $autoloader = $found;
    }
}

if ( file_exists( $autoloader ) ) {
    require_once $autoloader;
    \WCCM\Core\Autoloader::register();
    require_once $base_path . 'includes/class-actions.php';
    $plugin = new \WCCM\Core\Plugin();
    $plugin->boot();
} else {
    // Fail gracefully with an admin notice and detailed diagnostics to help locate files
    add_action( 'admin_notices', function() use ( $base_path, $autoloader_rel, $autoloader ) {
        $msg  = '<strong>WC Category Manager:</strong> archivo de autoloader no encontrado.';
        $msg .= '<br>Se buscó (relativo al plugin): <code>' . esc_html( $autoloader_rel ) . '</code>';
        $msg .= '<br>Rutas inspeccionadas: <code>' . esc_html( $base_path ) . '</code>';

        // List first-level directories to aid debugging
        $children = @glob( $base_path . '*' );
        if ( $children ) {
            $msg .= '<br>Contenido del directorio del plugin (primeros 20):<br><ul>';
            $count = 0;
            foreach ( $children as $c ) {
                if ( $count++ > 20 ) break;
                $msg .= '<li><code>' . esc_html( str_replace( $base_path, '', $c ) ) . '</code></li>';
            }
            $msg .= '</ul>';
        }

        echo '<div class="notice notice-error"><p>' . $msg . '</p></div>';
    } );
    return;
}
