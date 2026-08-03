<?php
if(!defined('ABSPATH')) exit;
require_once __DIR__.'/class-repository.php'; require_once __DIR__.'/class-tree.php'; require_once __DIR__.'/class-matcher.php';
class JTC_WCCC_Ajax{
    static function init(){
        add_action('wp_ajax_jtc_wccc_tree',[__CLASS__,'tree']);
        add_action('wp_ajax_jtc_wccc_preview_matches',[__CLASS__,'preview_matches']);
        add_action('wp_ajax_jtc_wccc_ping',[__CLASS__,'ping']); // debug connectivity
    }

    static function ping(){
        // simple connectivity check for debugging
        $nonce = isset( $_REQUEST['_ajax_nonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['_ajax_nonce'] ) ) : '';
        $nonce_ok = wp_verify_nonce( $nonce, 'jtc_wccc' );
        $user = wp_get_current_user();
        $can = array(
            'manage_woocommerce' => current_user_can('manage_woocommerce'),
            'manage_product_terms' => current_user_can('manage_product_terms'),
            'manage_options' => current_user_can('manage_options'),
        );
        $resp = array(
            'nonce' => $nonce,
            'nonce_ok' => $nonce_ok,
            'user' => array('ID' => $user->ID, 'login' => $user->user_login),
            'caps' => $can,
            'REQUEST' => $_REQUEST,
            'SERVER' => array(
                'REQUEST_METHOD' => $_SERVER['REQUEST_METHOD'] ?? '',
                'HTTP_USER_AGENT' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? '',
            ),
        );
        wp_send_json_success( $resp );
    }

    static function tree(){
            // Validate nonce manually and return JSON errors for easier debugging
            $nonce = isset( $_REQUEST['_ajax_nonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['_ajax_nonce'] ) ) : '';
            if ( ! wp_verify_nonce( $nonce, 'jtc_wccc' ) ) {
                wp_send_json_error( array( 'error' => 'invalid_nonce', 'received_nonce' => $nonce ), 400 );
            }

            if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'manage_options' ) && ! current_user_can( 'manage_product_terms' ) ) {
                wp_send_json_error( array( 'error' => 'insufficient_permissions' ), 403 );
            }

            $t=new JTC_WCCC_Tree(new JTC_WCCC_Repository());
            wp_send_json_success($t->getTree());
        }

        // Preview matching suggestions (non-destructive)
        static function preview_matches(){
            $nonce = isset( $_REQUEST['_ajax_nonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['_ajax_nonce'] ) ) : '';
            if ( ! wp_verify_nonce( $nonce, 'jtc_wccc' ) ) {
                wp_send_json_error( array( 'error' => 'invalid_nonce', 'received_nonce' => $nonce ), 400 );
            }

            if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'manage_options' ) && ! current_user_can( 'manage_product_terms' ) ) {
                wp_send_json_error( array( 'error' => 'insufficient_permissions' ), 403 );
            }

            $threshold = isset($_POST['threshold']) ? floatval($_POST['threshold']) : 0.85;
            $repo = new JTC_WCCC_Repository();
            $suggestions = JTC_WCCC_Matcher::suggest( $repo, $threshold );
            wp_send_json_success( array( 'threshold' => $threshold, 'count' => count($suggestions), 'suggestions' => $suggestions ) );
        }
}
JTC_WCCC_Ajax::init();
