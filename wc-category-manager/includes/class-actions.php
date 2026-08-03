<?php
if(!defined('ABSPATH')) exit;
require_once __DIR__.'/class-repository.php'; 
require_once __DIR__.'/class-matcher.php';

class JTC_WCCC_Actions{
    static function init(){
        add_action('admin_post_jtc_wccc_preview_matches', [__CLASS__,'preview_matches']);
        add_action('admin_post_nopriv_jtc_wccc_preview_matches', [__CLASS__,'preview_matches']);
        add_action('admin_post_jtc_wccc_ping', [__CLASS__,'ping']);
        add_action('admin_post_nopriv_jtc_wccc_ping', [__CLASS__,'ping']);
    }

    static function preview_matches(){
        // Verify user has permission
        if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'manage_options' ) && ! current_user_can( 'manage_product_terms' ) ) {
            wp_send_json_error( array( 'error' => 'insufficient_permissions' ), 403 );
        }

        $threshold = isset($_POST['threshold']) ? floatval($_POST['threshold']) : 0.85;
        $repo = new JTC_WCCC_Repository();
        $suggestions = JTC_WCCC_Matcher::suggest( $repo, $threshold );
        wp_send_json_success( array( 'threshold' => $threshold, 'count' => count($suggestions), 'suggestions' => $suggestions ) );
    }

    static function ping(){
        wp_send_json_success( array( 'status' => 'pong', 'time' => current_time('mysql'), 'user' => get_current_user_id() ) );
    }
}
JTC_WCCC_Actions::init();

