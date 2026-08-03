<?php
if(!defined('ABSPATH')) exit;
require_once __DIR__.'/class-repository.php'; require_once __DIR__.'/class-tree.php'; require_once __DIR__.'/class-matcher.php';
class JTC_WCCC_Ajax{
    static function init(){
        add_action('wp_ajax_jtc_wccc_tree',[__CLASS__,'tree']);
        add_action('wp_ajax_jtc_wccc_preview_matches',[__CLASS__,'preview_matches']);
    }

    static function tree(){
        check_ajax_referer('jtc_wccc');
        $t=new JTC_WCCC_Tree(new JTC_WCCC_Repository());
        wp_send_json_success($t->getTree());
    }

    // Preview matching suggestions (non-destructive)
    static function preview_matches(){
        check_ajax_referer('jtc_wccc');
        if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'insufficient_permissions', 403 );
        }

        $threshold = isset($_POST['threshold']) ? floatval($_POST['threshold']) : 0.85;
        $repo = new JTC_WCCC_Repository();
        $suggestions = JTC_WCCC_Matcher::suggest( $repo, $threshold );
        wp_send_json_success( array( 'threshold' => $threshold, 'count' => count($suggestions), 'suggestions' => $suggestions ) );
    }
}
JTC_WCCC_Ajax::init();
