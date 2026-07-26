<?php
if(!defined('ABSPATH')) exit;

require_once __DIR__.'/class-repository.php';
require_once __DIR__.'/class-cleaner.php';
require_once __DIR__.'/class-utils.php';

class WCCM{
 private $cleaner;
 function __construct(){
   add_action('plugins_loaded',[$this,'boot']);
   // Encolar assets del admin
   add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
 }
 public function enqueue_assets(){
   // Registrar y encolar scripts/estilos del admin
   wp_register_script(
     'wccm-admin',
     plugins_url( '../assets/js/admin.js', __FILE__ ),
     array('jquery'),
     '1.0',
     true
   );
   wp_localize_script('wccm-admin','WCCM', array(
     'admin' => array(
       'ajax_url' => admin_url('admin-ajax.php'),
       'nonce'    => wp_create_nonce('jtc_wccc'),
     ),
   ));
   wp_enqueue_script('wccm-admin');

   wp_register_style(
     'wccm-admin',
     plugins_url( '../assets/css/admin.css', __FILE__ ),
     array(),
     '1.0'
   );
   wp_enqueue_style('wccm-admin');
 }
 function boot(){
   $this->cleaner=new JTC_WCCC_Cleaner(new JTC_WCCC_Repository());
   if(!class_exists('WooCommerce')){
      add_action('admin_notices',function(){echo '<div class="notice notice-error"><p>WC Category Manager requiere WooCommerce activo.</p></div>';});
      return;
   }
   add_action('admin_menu',[$this,'menu']);
 }
 function menu(){
   if(!taxonomy_exists('product_cat')) return;
   add_submenu_page('edit.php?post_type=product','Gestor de Categorías','Gestor de Categorías','manage_product_terms','wccm',[$this,'page']);
 }
 private function rows(){ return $this->cleaner->rows(); }
 function page(){
   if(!current_user_can('manage_product_terms')) wp_die();
   if(isset($_POST['delete'])){
      check_admin_referer('wccm');
      $this->cleaner->delete((array)($_POST['cats']??[]));
      echo '<div class="notice notice-success"><p>Categorías eliminadas.</p></div>';
   }

   // Cabecera + árbol + form correctamente estructurado
   echo '<div class="wrap">';
   echo '<h1>Gestor de Categorías</h1>';
   echo '<div id="wccm-tree">';
   echo '<p><strong>Árbol jerárquico (Beta 4)</strong></p>';
   echo '<p><button type="button" id="wccm-expand">Expandir todo</button> <button type="button" id="wccm-collapse">Colapsar todo</button></p>';
   echo '</div>'; // #wccm-tree

   echo '<form method="post">';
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
   echo '</tbody></table>';
   echo '<p><input class="button button-primary" type="submit" name="delete" value="Eliminar seleccionadas"></p>';
   echo '</form>';

   echo '</div>'; // .wrap
 }
}
