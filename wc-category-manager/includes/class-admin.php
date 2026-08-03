<?php
if(!defined('ABSPATH')) exit;

require_once __DIR__.'/class-repository.php';
require_once __DIR__.'/class-cleaner.php';
require_once __DIR__.'/class-utils.php';

class WCCM{
 private $cleaner;
 function __construct(){
   add_action('plugins_loaded',[$this,'boot']);
 }
 function boot(){
   $this->cleaner=new JTC_WCCC_Cleaner(new JTC_WCCC_Repository());
   if(!class_exists('WooCommerce')){
      add_action('admin_notices',function(){echo '<div class="notice notice-error"><p>WC Category Manager requiere WooCommerce activo.</p></div>';});
      return;
   }
   add_action('admin_menu',[$this,'menu']);
   add_action('admin_enqueue_scripts',[$this,'enqueue']);
 }
 function enqueue($hook){
   // Enqueue admin scripts/styles only on our plugin page
    if ( false === strpos( $hook, 'wccm' ) ) {
        return;
    }

    // Resolve plugin file and URL reliably using the main plugin file path
    $plugin_file = dirname( __DIR__ ) . '/wc-category-manager.php';
    if ( ! file_exists( $plugin_file ) ) {
        // fallback: try parent dir + main file with alternate name
        $plugin_file = dirname( __DIR__ ) . '/wc-juicetic-category-cleaner.php';
    }
    $plugin_url = plugin_dir_url( $plugin_file );

    // Register and enqueue scripts/styles using WP helpers
    $js_path = plugin_dir_path( $plugin_file ) . 'assets/js/admin.js';
    $css_path = plugin_dir_path( $plugin_file ) . 'assets/css/admin.css';

    wp_register_script( 'wccm-admin', $plugin_url . 'assets/js/admin.js', array( 'jquery' ), file_exists( $js_path ) ? filemtime( $js_path ) : false, true );
    wp_enqueue_script( 'wccm-admin' );

    wp_register_style( 'wccm-admin', $plugin_url . 'assets/css/admin.css', array(), file_exists( $css_path ) ? filemtime( $css_path ) : false );
    wp_enqueue_style( 'wccm-admin' );

    wp_localize_script( 'wccm-admin', 'wccm_vars', array( 'ajaxurl' => admin_url( 'admin-ajax.php' ), 'actionurl' => admin_url( 'admin-post.php' ), 'nonce' => wp_create_nonce( 'jtc_wccc' ) ) );
  }
 function menu(){
   if(!taxonomy_exists('product_cat')) return;
   add_submenu_page('edit.php?post_type=product','Gestor de Categorías','Gestor de Categorías','manage_woocommerce','wccm',[$this,'page']);
 }
 private function rows(){ return $this->cleaner->rows(); }
 function page(){
   if( ! current_user_can( 'manage_product_terms' ) && ! current_user_can( 'manage_woocommerce' ) ) {
        wp_die();
    }
   if(isset($_POST['delete'])){
      check_admin_referer('wccm');
$this->cleaner->delete((array)($_POST['cats']??[]));
      echo '<div class="notice notice-success"><p>Categorías eliminadas.</p></div>';
   }
   $nonce = wp_create_nonce('jtc_wccc');
   echo '<div class="wrap"><h1>Gestor de Categorías</h1>';
   $nonce = wp_create_nonce('jtc_wccc');
      echo '<div style="margin-bottom:1em;">';
      echo '<button id="wccm-preview-matches" class="button" data-nonce="'.esc_attr($nonce).'">Preview matches</button> ';
      echo '<label for="wccm-threshold">Threshold:</label> <input id="wccm-threshold" type="number" step="0.01" min="0" max="1" value="0.85" style="width:6em" /> ';
      echo '<button id="wccm-test-ajax" class="button">Test AJAX</button>';
      echo '</div>';
      echo '<div id="wccm-preview-results" style="margin-bottom:1em;"></div>';
   echo '<div id="wccm-tree"><p><strong>Árbol jerárquico (Beta 4)</strong></p><p><button type="button" id="wccm-expand">Expandir todo</button> <button type="button" id="wccm-collapse">Contraer todo</button></p><ul id="wccm-tree-root"></ul></div><hr><form method="post">';
   wp_nonce_field('wccm');
   echo '<table class="widefat striped"><thead><tr><th></th><th>ID</th><th>Nombre</th><th>Productos</th><th>Hijos</th><th>Estado</th></tr></thead><tbody>';
   foreach($this->rows() as $r){
      $ok=!$r->real_products && !$r->has_children;
      echo '<tr>';
      echo '<td>'.($ok?'<input type="checkbox" name="cats[]" value="'.intval($r->term_id).'">':'').'</td>';
      echo '<td>'.esc_html($r->term_id).'</td><td>'.esc_html($r->name).'</td>';
      echo '<td>'.intval($r->real_products).'</td><td>'.intval($r->has_children).'</td>';
      echo '<td>'.($r->real_products?'🟢 En uso':($r->has_children?'🟡 Padre':'🔴 Eliminable')).'</td></tr>';
   }
   echo '</tbody></table><p><input class="button button-primary" type="submit" name="delete" value="Eliminar seleccionadas"></p></form></div>';
 }
}
