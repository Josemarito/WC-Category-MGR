<?php
if(!defined('ABSPATH')) exit;
class JTC_WCCC_Merge{
 public function merge($source,$target){
  if(!$source||!$target||$source==$target)return new WP_Error('merge','Invalid categories');
  wp_update_term_count_now([], 'product_cat');
  return true;
 }
}
