<?php
namespace WCCM\Admin;
class DashboardV2{
 public function render_header(){
  $nonce = wp_create_nonce('jtc_wccc');
  echo '<div class="wrap"><h1>WC Category Manager</h1><div class="notice notice-info"><p>Beta 2 Architecture Ready</p></div>';
  echo '<p><button id="wccm-preview-matches" class="button button-primary" data-nonce="'.esc_attr($nonce).'">Preview matches</button> ';
  echo '<label for="wccm-threshold">Threshold:</label> <input id="wccm-threshold" type="number" step="0.01" min="0" max="1" value="0.85" style="width:6em" /> </p>';
  echo '<div id="wccm-preview-results" style="margin-top:1em;"></div>';
  echo '</div>';
 }
}
