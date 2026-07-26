<?php
if(!defined('ABSPATH')) exit;
require_once __DIR__.'/class-repository.php';
require_once __DIR__.'/class-tree.php';

class JTC_WCCC_Ajax{
 static function init(){ add_action('wp_ajax_jtc_wccc_tree',[__CLASS__,'tree']); }

 static function tree(){
    // Comprobamos el nonce pero NO hacemos wp_die por defecto (segundo parámetro 'false')
    $ok = check_ajax_referer('jtc_wccc', '_ajax_nonce', false);
    if ( false === $ok ) {
        wp_send_json_error( array( 'message' => 'invalid_nonce' ), 400 );
    }

    // Comprobación de capacidades opcional
    if ( ! current_user_can( 'manage_product_terms' ) ) {
        wp_send_json_error( array( 'message' => 'forbidden' ), 403 );
    }

    $t = new JTC_WCCC_Tree( new JTC_WCCC_Repository() );
    wp_send_json_success( $t->getTree() );
 }
}
JTC_WCCC_Ajax::init();
